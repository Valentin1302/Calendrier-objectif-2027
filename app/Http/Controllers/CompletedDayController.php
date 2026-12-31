<?php

namespace App\Http\Controllers;

use App\ActivityStatus;
use App\CalendarDay;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;

class CompletedDayController extends Controller
{
    public function store(string $date): RedirectResponse
    {
        CalendarDay::fromRoute($date);

        Activity::query()
            ->where('date', $date)
            ->whereIn('status', [ActivityStatus::Todo, ActivityStatus::InProgress])
            ->update(['status' => ActivityStatus::Done]);

        return redirect()->route('days.show', $date)->with('status', 'Journée marquée terminée.');
    }
}
