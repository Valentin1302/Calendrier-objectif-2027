<?php

use App\ActivityStatus;
use App\Models\Activity;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('records a quick entry as done in the past and as planned in the future', function (string $today, ActivityStatus $status) {
    $this->travelTo($today);
    $workType = WorkType::factory()->create(['name' => 'Test']);

    $this->post('/jours/2027-01-11/saisie-rapide', ['work_type_id' => $workType->id, 'duration_minutes' => 180])
        ->assertRedirect('/jours/2027-01-11');

    $activity = Activity::query()->sole();

    expect($activity->title)->toBe('Test')
        ->and($activity->minutes())->toBe(180)
        ->and($activity->status)->toBe($status);
})->with([
    'same day' => ['2027-01-11', ActivityStatus::Done],
    'day still to come' => ['2027-01-10', ActivityStatus::Todo],
]);

it('requires a project or a work type for a quick entry', function () {
    $this->post('/jours/2027-01-11/saisie-rapide', ['duration_minutes' => 60])->assertSessionHasErrors('project_id');

    $this->assertDatabaseEmpty('activities');
});

it('offers the most frequent recent combinations as one click buttons', function () {
    $arkos = Project::factory()->create(['name' => 'Arkos']);
    Activity::factory()->for($arkos)->count(2)->create(['starts_at' => null, 'ends_at' => null, 'duration_minutes' => 120]);

    $this->get('/jours/2027-02-01')->assertOk()->assertSee('Arkos · 2h');
});

it('copies the previous week weekday by weekday, without duplicates', function () {
    Activity::factory()->done()->create(['date' => '2027-01-11', 'title' => 'Monday work']);
    Activity::factory()->create(['date' => '2027-01-15', 'title' => 'Friday work']);
    Activity::factory()->create(['date' => '2027-01-12', 'title' => 'Moved', 'status' => 'postponed']);
    Activity::factory()->personal()->create(['date' => '2027-01-13', 'title' => 'Outing']);

    $this->post('/jours/2027-01-20/copie-semaine');
    $this->post('/jours/2027-01-20/copie-semaine');

    $copies = Activity::query()->where('date', '>=', '2027-01-18')->chronological()->get();

    expect($copies->map(fn (Activity $activity) => [$activity->date->toDateString(), $activity->title, $activity->status])->all())->toBe([
        ['2027-01-18', 'Monday work', ActivityStatus::Todo],
        ['2027-01-22', 'Friday work', ActivityStatus::Todo],
    ]);
});

it('copies the last day that has activities', function () {
    Activity::factory()->create(['date' => '2027-01-07', 'title' => 'Older']);
    Activity::factory()->create(['date' => '2027-01-08', 'title' => 'Friday work']);

    $this->post('/jours/2027-01-11/copie-jour');

    expect(Activity::query()->where('date', '2027-01-11')->pluck('title')->all())->toBe(['Friday work']);
});

it('marks a whole day done, except postponed activities', function () {
    Activity::factory()->count(2)->create();
    $postponed = Activity::factory()->create(['status' => 'postponed']);
    $otherDay = Activity::factory()->create(['date' => '2027-01-12']);

    $this->post('/jours/2027-01-11/terminees');

    expect(Activity::query()->where('status', 'done')->count())->toBe(2)
        ->and($postponed->refresh()->status)->toBe(ActivityStatus::Postponed)
        ->and($otherDay->refresh()->status)->toBe(ActivityStatus::Todo);
});
