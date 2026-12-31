<?php

use App\Models\Badge;
use App\Models\BadgeDay;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function badgeDates(): array
{
    return BadgeDay::query()->orderBy('date')->get()->map(fn (BadgeDay $day) => $day->date->toDateString())->all();
}

it('assigns and removes a badge on the chosen weekdays of a period', function () {
    $badge = Badge::factory()->create();
    // Monday 11 to Sunday 24 January 2027, Mondays and Tuesdays only.
    $period = ['badge_id' => $badge->id, 'start_date' => '2027-01-11', 'end_date' => '2027-01-24', 'weekdays' => ['1', '2']];

    $this->post('/badges/periodes', [...$period, 'action' => 'assign'])->assertSessionHasNoErrors();
    $this->post('/badges/periodes', [...$period, 'action' => 'assign'])->assertSessionHasNoErrors();

    expect(badgeDates())->toBe(['2027-01-11', '2027-01-12', '2027-01-18', '2027-01-19']);

    $this->post('/badges/periodes', [...$period, 'end_date' => '2027-01-17', 'action' => 'remove']);

    expect(badgeDates())->toBe(['2027-01-18', '2027-01-19']);
});

it('replaces the badges of one day', function () {
    [$company, $remote] = Badge::factory()->count(2)->create();
    BadgeDay::factory()->for($company)->create();

    $this->put('/jours/2027-01-11/badges', ['badges' => [$remote->id]])->assertSessionHasNoErrors();

    expect(BadgeDay::query()->sole()->badge_id)->toBe($remote->id);

    $this->put('/jours/2027-01-11/badges', []);

    $this->assertDatabaseEmpty('badge_days');
});

it('creates a custom badge', function () {
    $this->post('/badges', ['name' => 'Azure', 'icon' => '☁️', 'color' => '#0078d4'])
        ->assertRedirect('/badges');

    expect(Badge::query()->sole()->name)->toBe('Azure');
});

it('deletes custom badges but keeps default ones', function () {
    $this->seed(BadgeSeeder::class);
    $default = Badge::query()->firstOrFail();
    $custom = Badge::factory()->create();

    $this->delete("/badges/{$default->id}")->assertForbidden();
    $this->delete("/badges/{$custom->id}")->assertRedirect('/badges');

    $this->assertModelExists($default);
    $this->assertModelMissing($custom);
});

it('renders the badge pages', function () {
    $this->seed(BadgeSeeder::class);
    $badge = Badge::query()->firstOrFail();

    $this->get('/badges')->assertOk()->assertSee('Télétravail');
    $this->get("/badges/{$badge->id}/edit")->assertOk();
    $this->get('/jours/2027-01-11')->assertOk()->assertSee('Modifier les badges');
    $this->get('/sauvegarde')->assertOk();
});
