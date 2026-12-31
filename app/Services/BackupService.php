<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use ZipArchive;

/**
 * Backup and restore of the SQLite database and the private files (photos).
 */
class BackupService
{
    private const DATABASE_ENTRY = 'database.sqlite';

    private const FILES_PREFIX = 'private/';

    public function create(): string
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $path = $directory.'/my2027-'.now()->format('Y-m-d-His').'-'.Str::lower(Str::random(4)).'.zip';
        $snapshot = $directory.'/'.Str::uuid().'.sqlite';

        DB::statement('VACUUM INTO ?', [$snapshot]);

        try {
            $zip = new ZipArchive;

            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Impossible de créer l\'archive de sauvegarde.');
            }

            $zip->addFile($snapshot, self::DATABASE_ENTRY);

            foreach (Storage::disk('local')->allFiles() as $file) {
                if (basename($file) !== '.gitignore') {
                    $zip->addFile(Storage::disk('local')->path($file), self::FILES_PREFIX.$file);
                }
            }

            if (! $zip->close()) {
                throw new RuntimeException('Impossible d\'écrire l\'archive de sauvegarde.');
            }
        } finally {
            File::delete($snapshot);
        }

        return $path;
    }

    /**
     * Replace the current data with the content of a backup.
     *
     * @return string Path of the safety backup taken just before restoring.
     */
    public function restore(string $archive): string
    {
        $zip = new ZipArchive;

        if (! File::isFile($archive) || $zip->open($archive, ZipArchive::RDONLY) !== true) {
            throw new InvalidArgumentException('Archive illisible.');
        }

        $temporary = storage_path('app/backups/restore-'.Str::uuid());

        try {
            $this->assertSafeEntries($zip);

            File::ensureDirectoryExists($temporary);

            if (! $zip->extractTo($temporary)) {
                throw new RuntimeException('Extraction de l\'archive impossible.');
            }

            $safetyBackup = $this->create();

            $this->replaceDatabase($temporary.'/'.self::DATABASE_ENTRY);
            $this->replacePrivateFiles($temporary.'/'.self::FILES_PREFIX);
        } finally {
            $zip->close();
            File::deleteDirectory($temporary);
        }

        return $safetyBackup;
    }

    /**
     * Refuse archives that could write outside the extraction folder.
     */
    private function assertSafeEntries(ZipArchive $zip): void
    {
        if ($zip->locateName(self::DATABASE_ENTRY) === false) {
            throw new InvalidArgumentException('Cette archive ne contient pas de base de données.');
        }

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = (string) $zip->getNameIndex($index);
            $isExpected = $name === self::DATABASE_ENTRY || str_starts_with($name, self::FILES_PREFIX);

            if (! $isExpected || Str::contains($name, ['..', '\\', ':'])) {
                throw new InvalidArgumentException("Entrée refusée dans l'archive : {$name}");
            }
        }
    }

    private function replaceDatabase(string $source): void
    {
        $connection = DB::getDefaultConnection();
        $target = config()->string("database.connections.{$connection}.database");

        DB::purge($connection);
        File::delete([$target.'-wal', $target.'-shm']);

        if (! File::copy($source, $target)) {
            throw new RuntimeException('Impossible de remplacer la base de données.');
        }

        Artisan::call('migrate', ['--force' => true]);
    }

    private function replacePrivateFiles(string $source): void
    {
        $disk = Storage::disk('local');

        foreach ($disk->allFiles() as $file) {
            if (basename($file) !== '.gitignore') {
                $disk->delete($file);
            }
        }

        if (File::isDirectory($source)) {
            File::copyDirectory($source, $disk->path(''));
        }
    }
}
