<?php

use App\ActivityStatus;
use App\Models\Activity;
use App\Models\User;
use App\Space;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function activityData(array $overrides = []): array
{
    return [
        'space' => 'professional',
        'date' => '2027-01-11',
        'starts_at' => '09:00',
        'ends_at' => '12:00',
        'title' => 'Laravel',
        'status' => 'todo',
        'is_planned' => '1',
        ...$overrides,
    ];
}

it('creates an activity and returns to its day', function () {
    $this->post('/activites', activityData())->assertRedirect('/jours/2027-01-11');

    $activity = Activity::query()->sole();

    expect($activity->date->toDateString())->toBe('2027-01-11')
        ->and($activity->space)->toBe(Space::Professional)
        ->and($activity->is_planned)->toBeTrue();
});

it('rejects invalid activities', function (array $overrides, string $field) {
    $this->post('/activites', activityData($overrides))->assertSessionHasErrors($field);

    $this->assertDatabaseEmpty('activities');
})->with([
    'before 2027' => [['date' => '2026-12-31'], 'date'],
    'after 2027' => [['date' => '2028-01-01'], 'date'],
    'ends before it starts' => [['ends_at' => '08:00'], 'ends_at'],
    'end without start' => [['starts_at' => ''], 'starts_at'],
    'unknown status' => [['status' => 'maybe'], 'status'],
]);

it('copies a postponed activity to its new date only once', function () {
    $activity = Activity::factory()->create();
    $data = activityData(['status' => 'postponed', 'postponed_to' => '2027-01-20']);

    $this->put("/activites/{$activity->id}", $data)->assertSessionHasNoErrors();
    $this->put("/activites/{$activity->id}", $data)->assertSessionHasNoErrors();

    $copy = Activity::query()->whereKeyNot($activity->id)->sole();

    expect($copy->date->toDateString())->toBe('2027-01-20')
        ->and($copy->status)->toBe(ActivityStatus::Todo)
        ->and($copy->postponed_to)->toBeNull()
        ->and($activity->refresh()->status)->toBe(ActivityStatus::Postponed);
});

it('marks an activity done and back to do', function () {
    $activity = Activity::factory()->create();

    $this->post("/activites/{$activity->id}/realisation");
    expect($activity->refresh()->status)->toBe(ActivityStatus::Done);

    $this->delete("/activites/{$activity->id}/realisation");
    expect($activity->refresh()->status)->toBe(ActivityStatus::Todo);
});

it('renders the create and edit forms', function () {
    $activity = Activity::factory()->create(['title' => 'Existing']);

    $this->get('/activites/create?date=2027-03-05&espace=personal')->assertOk()->assertSee('2027-03-05');
    $this->get("/activites/{$activity->id}/edit")->assertOk()->assertSee('Existing');
});
