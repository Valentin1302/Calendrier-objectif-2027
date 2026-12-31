<?php

namespace App\Http\Controllers;

use App\CalendarDay;
use App\Services\ActivityCopier;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;

class CopiedWeekController extends Controller
{
    /**
     * Copy the previous week onto the week of the given day, weekday by weekday.
     */
    public function store(string $date, ActivityCopier $copier): RedirectResponse
    {
        $monday = CalendarDay::fromRoute($date)->startOfWeek(CarbonImmutable::MONDAY);
        $count = $copier->copy($monday->subWeek(), $monday, 7);

        return redirect()->route('days.show', $date)->with('status', "{$count} activité(s) copiée(s) sur la semaine.");
    }
}
