<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\BadgePeriodController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CompletedActivityController;
use App\Http\Controllers\CompletedDayController;
use App\Http\Controllers\CopiedDayController;
use App\Http\Controllers\CopiedWeekController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuickActivityController;
use App\Http\Controllers\TimeSummaryController;
use App\Http\Controllers\WorkTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

// Everything else is private.
Route::middleware('auth')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendrier/evenements', [CalendarController::class, 'events'])->name('calendar.events');
    Route::get('/jours/{date}', [DayController::class, 'show'])->name('days.show');
    Route::post('/jours/{date}/saisie-rapide', [QuickActivityController::class, 'store'])->name('days.quick-activity.store');
    Route::post('/jours/{date}/copie-jour', [CopiedDayController::class, 'store'])->name('days.copied-day.store');
    Route::post('/jours/{date}/copie-semaine', [CopiedWeekController::class, 'store'])->name('days.copied-week.store');
    Route::post('/jours/{date}/terminees', [CompletedDayController::class, 'store'])->name('days.completion.store');

    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/temps', [TimeSummaryController::class, 'index'])->name('time.index');
    Route::resource('projets', ProjectController::class)
        ->names('projects')
        ->parameters(['projets' => 'project'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('types-de-travail', WorkTypeController::class)
        ->names('work-types')
        ->parameters(['types-de-travail' => 'workType'])
        ->only(['store', 'update', 'destroy']);

    Route::resource('activites', ActivityController::class)
        ->names('activities')
        ->parameters(['activites' => 'activity'])
        ->except(['index', 'show']);
    Route::post('/activites/{activity}/realisation', [CompletedActivityController::class, 'store'])->name('activities.completion.store');
    Route::delete('/activites/{activity}/realisation', [CompletedActivityController::class, 'destroy'])->name('activities.completion.destroy');

    Route::put('/jours/{date}/badges', [DayController::class, 'updateBadges'])->name('days.badges.update');
    Route::post('/badges/periodes', [BadgePeriodController::class, 'store'])->name('badges.periods.store');
    Route::resource('badges', BadgeController::class)->except(['create', 'show']);

    Route::get('/sauvegarde', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/sauvegarde', [BackupController::class, 'store'])->name('backup.store');
});
