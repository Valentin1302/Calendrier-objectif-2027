<?php

use App\Models\Activity;
use App\Services\BackupService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

// A real database file in a temporary storage folder: the restore replaces files on disk.
beforeEach(function () {
    $this->temporaryStorage = sys_get_temp_dir().DIRECTORY_SEPARATOR.'my2027-'.uniqid();
    File::ensureDirectoryExists($this->temporaryStorage);
    File::put($this->temporaryStorage.'/test.sqlite', '');

    $this->app->useStoragePath($this->temporaryStorage);
    Storage::fake('local');

    config(['database.connections.sqlite.database' => $this->temporaryStorage.'/test.sqlite']);
    DB::purge('sqlite');
    Artisan::call('migrate', ['--force' => true]);
});

afterEach(function () {
    DB::purge('sqlite');
    File::deleteDirectory($this->temporaryStorage);
});

it('restores the database and private files of a backup', function () {
    Activity::factory()->create(['title' => 'Saved']);
    Storage::disk('local')->put('photos/saved.jpg', 'picture');
    $archive = app(BackupService::class)->create();

    Activity::query()->delete();
    Activity::factory()->create(['title' => 'Added later']);
    Storage::disk('local')->delete('photos/saved.jpg');
    Storage::disk('local')->put('photos/later.jpg', 'picture');

    $this->artisan('app:restore', ['archive' => $archive, '--force' => true])->assertSuccessful();

    expect(Activity::query()->pluck('title')->all())->toBe(['Saved'])
        ->and(Storage::disk('local')->allFiles())->toBe(['photos/saved.jpg']);
});

it('refuses an archive that writes outside its folders and keeps current data', function (string $entry) {
    Activity::factory()->create(['title' => 'Current']);
    $archive = $this->temporaryStorage.'/evil.zip';
    $zip = new ZipArchive;
    $zip->open($archive, ZipArchive::CREATE);
    $zip->addFromString('database.sqlite', 'x');
    $zip->addFromString($entry, 'x');
    $zip->close();

    $this->artisan('app:restore', ['archive' => $archive, '--force' => true])->assertFailed();

    expect(Activity::query()->pluck('title')->all())->toBe(['Current']);
})->with(['private/../../evil.php', '../evil.php', 'other.php']);
