<?php

namespace App\Http\Controllers;

use App\CalendarDay;
use App\Models\Activity;
use App\Services\ActivityCopier;
use Illuminate\Http\RedirectResponse;

class CopiedDayController extends Controller
{
    /**
     * Copy the last day with professional activities before the given day.
     */
    public function store(string $date, ActivityCopier $copier): RedirectResponse
    {
        $day = CalendarDay::fromRoute($date);
        $source = Activity::lastLoggedDayBefore($day);
        $count = $source === null ? 0 : $copier->copy($source, $day, 1);

        return redirect()->route('days.show', $date)->with('status', "{$count} activité(s) copiée(s).");
    }
}
