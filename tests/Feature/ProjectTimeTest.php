<?php

use App\Models\Activity;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkType;
use App\Services\TimeSummary;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('totals the time of each project and work type, apart for done and still to do', function () {
    $arkos = Project::factory()->create(['name' => 'Arkos']);
    [$development, $testing] = [WorkType::query()->create(['name' => 'Dev']), WorkType::query()->create(['name' => 'QA'])];
    $onArkos = Activity::factory()->for($arkos)->for($development);

    $onArkos->done()->create(['starts_at' => '09:00', 'ends_at' => '12:00']);
    $onArkos->done()->create(['starts_at' => null, 'ends_at' => null, 'duration_minutes' => 90]);
    $onArkos->create(['starts_at' => null, 'ends_at' => null, 'duration_minutes' => 60]);
    Activity::factory()->for($arkos)->for($testing)->done()->create(['starts_at' => '14:00', 'ends_at' => '15:00']);
    // Ignored: outside the week, postponed, personal, or without any duration.
    $onArkos->done()->create(['date' => '2027-01-18']);
    $onArkos->create(['status' => 'postponed']);
    Activity::factory()->personal()->done()->create();
    $onArkos->done()->create(['starts_at' => null, 'ends_at' => null]);

    $summary = app(TimeSummary::class)->between(CarbonImmutable::parse('2027-01-11'), CarbonImmutable::parse('2027-01-17'));

    expect($summary['untimed'])->toBe(1)
        ->and($summary['projects'])->toHaveCount(1)
        ->and($summary['projects'][0])->toMatchArray(['name' => 'Arkos', 'done' => 330, 'planned' => 60])
        ->and($summary['projects'][0]['types'])->toBe([
            ['name' => 'Dev', 'done' => 270, 'planned' => 60],
            ['name' => 'QA', 'done' => 60, 'planned' => 0],
        ]);
});

it('shows the week or the month of the requested day', function () {
    Activity::factory()->done()->create(['date' => '2027-01-29']);

    $this->get('/temps?date=2027-01-11')->assertOk()->assertSee('Aucun temps saisi');
    $this->get('/temps?periode=mois&date=2027-01-11')->assertOk()->assertSee(['Sans projet', '3h']);
});

it('saves a duration typed in hours, unless start and end times give it', function () {
    $project = Project::factory()->create();
    $data = ['space' => 'professional', 'date' => '2027-01-11', 'title' => 'Login screen', 'status' => 'done', 'project_id' => $project->id];

    $this->post('/activites', [...$data, 'duration_hours' => '1.5'])->assertSessionHasNoErrors();
    $this->post('/activites', [...$data, 'duration_hours' => '8', 'starts_at' => '09:00', 'ends_at' => '10:00'])->assertSessionHasNoErrors();

    expect(Activity::query()->orderBy('id')->get()->map->minutes()->all())->toBe([90, 60])
        ->and(Activity::query()->where('project_id', $project->id)->count())->toBe(2);
});

it('keeps projects away from personal activities', function () {
    $this->post('/activites', [
        'space' => 'personal', 'date' => '2027-01-11', 'title' => 'Hiking', 'status' => 'todo',
        'project_id' => Project::factory()->create()->id,
    ])->assertSessionHasNoErrors();

    expect(Activity::query()->sole()->project_id)->toBeNull();
});

it('keeps the activities of a deleted project or work type', function () {
    $activity = Activity::factory()->for(Project::factory())->for(WorkType::factory())->create();

    $this->delete("/projets/{$activity->project_id}")->assertRedirect('/projets');
    $this->delete("/types-de-travail/{$activity->work_type_id}")->assertRedirect('/projets');

    expect($activity->refresh()->project_id)->toBeNull()->and($activity->work_type_id)->toBeNull();
});

it('adds and renames projects and work types', function () {
    $this->post('/projets', ['name' => 'Arkos', 'color' => '#6610f2'])->assertSessionHasNoErrors();
    $this->post('/types-de-travail', ['name' => 'Recette'])->assertSessionHasNoErrors();
    $project = Project::query()->sole();

    $this->put("/projets/{$project->id}", ['name' => 'Arkos 2', 'color' => '#000000'])->assertSessionHasNoErrors();

    expect($project->refresh()->name)->toBe('Arkos 2');
    $this->get('/projets')->assertOk()->assertSee(['Arkos 2', 'Recette']);
    $this->get('/activites/create?date=2027-01-11')->assertOk()->assertSee(['Arkos 2', 'Recette']);
});
