<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('signs the owner in with the right password only', function () {
    $user = User::factory()->create();

    $this->post('/connexion', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post('/connexion', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
    $this->assertAuthenticatedAs($user);

    $this->post('/deconnexion')->assertRedirect('/connexion');
    $this->assertGuest();
});

it('limits repeated login attempts', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post('/connexion', ['email' => 'someone@example.com', 'password' => 'wrong']);
    }

    $this->post('/connexion', ['email' => 'someone@example.com', 'password' => 'wrong'])->assertTooManyRequests();
});

it('lets the first visitor create the account, then closes registration', function () {
    $this->get('/connexion')->assertRedirect('/inscription');
    $this->get('/inscription')->assertOk();

    $account = ['name' => 'Val', 'email' => 'val@example.com', 'password' => 'long-password', 'password_confirmation' => 'long-password'];

    $this->post('/inscription', $account)->assertRedirect('/');
    $this->assertAuthenticated();

    $this->post('/deconnexion');
    $this->get('/inscription')->assertRedirect('/connexion');
    $this->post('/inscription', [...$account, 'email' => 'intruder@example.com'])->assertForbidden();

    $this->assertDatabaseCount('users', 1);
});

it('creates the single account from the console', function () {
    $this->artisan('app:user')
        ->expectsQuestion('Votre prénom', 'Val')
        ->expectsQuestion('Votre adresse e-mail', 'val@example.com')
        ->expectsQuestion('Mot de passe (8 caractères minimum)', 'long-password')
        ->expectsQuestion('Confirmez le mot de passe', 'long-password')
        ->assertSuccessful();

    $this->post('/connexion', ['email' => 'val@example.com', 'password' => 'long-password'])->assertRedirect('/');
});
