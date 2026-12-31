<?php

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('sends guests to the login page for every page and action', function (string $method, string $url) {
    $activity = Activity::factory()->create();

    $this->call($method, str_replace('{id}', (string) $activity->id, $url))->assertRedirect(route('login'));

    expect(Activity::query()->count())->toBe(1);
})->with([
    'calendar' => ['GET', '/'],
    'calendar feed' => ['GET', '/calendrier/evenements?start=2027-01-01&end=2027-02-01'],
    'day page' => ['GET', '/jours/2027-01-11'],
    'time summary' => ['GET', '/temps'],
    'projects' => ['GET', '/projets'],
    'add project' => ['POST', '/projets'],
    'add work type' => ['POST', '/types-de-travail'],
    'create form' => ['GET', '/activites/create'],
    'store' => ['POST', '/activites'],
    'update' => ['PUT', '/activites/{id}'],
    'delete' => ['DELETE', '/activites/{id}'],
    'complete' => ['POST', '/activites/{id}/realisation'],
    'day badges' => ['PUT', '/jours/2027-01-11/badges'],
    'quick entry' => ['POST', '/jours/2027-01-11/saisie-rapide'],
    'copy day' => ['POST', '/jours/2027-01-11/copie-jour'],
    'copy week' => ['POST', '/jours/2027-01-11/copie-semaine'],
    'complete day' => ['POST', '/jours/2027-01-11/terminees'],
    'badges' => ['GET', '/badges'],
    'badge period' => ['POST', '/badges/periodes'],
    'backup page' => ['GET', '/sauvegarde'],
    'backup download' => ['POST', '/sauvegarde'],
]);

it('includes the last day of the requested range but not the exclusive end', function () {
    Activity::factory()->create(['date' => '2027-01-31', 'title' => 'Last day']);
    Activity::factory()->create(['date' => '2027-02-01', 'title' => 'Next range']);

    $this->actingAs(User::factory()->create())
        ->getJson('/calendrier/evenements?start=2027-01-31&end=2027-02-01')
        ->assertSee('Last day')
        ->assertDontSee('Next range');
});

it('returns a 404 for days that are not in 2027', function (string $date) {
    $this->actingAs(User::factory()->create())->get("/jours/{$date}")->assertNotFound();
})->with(['2026-12-31', '2028-01-01', '2027-02-30', 'abc']);
