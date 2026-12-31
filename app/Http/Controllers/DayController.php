<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Badge;
use App\Models\BadgeDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DayController extends Controller
{
    public function show(string $date): View
    {
        $day = $this->parseDay($date);

        return view('days.show', [
            'day' => $day,
            'previous' => $day->month === 1 && $day->day === 1 ? null : $day->subDay(),
            'next' => $day->month === 12 && $day->day === 31 ? null : $day->addDay(),
            'activities' => Activity::query()->with(['project', 'workType'])->where('date', $date)->chronological()->get(),
            'dayBadges' => BadgeDay::query()->with('badge')->where('date', $date)->orderBy('badge_id')->get(),
            'badges' => Badge::query()->orderBy('id')->get(),
        ]);
    }

    public function updateBadges(Request $request, string $date): RedirectResponse
    {
        $this->parseDay($date);

        $request->validate([
            'badges' => ['array'],
            'badges.*' => ['integer', 'exists:badges,id'],
        ]);
        $badgeIds = $request->array('badges');

        BadgeDay::query()->where('date', $date)->whereNotIn('badge_id', $badgeIds)->delete();

        foreach ($badgeIds as $badgeId) {
            BadgeDay::query()->firstOrCreate(['badge_id' => $badgeId, 'date' => $date]);
        }

        return redirect()->route('days.show', $date)->with('status', 'Badges de la journée enregistrés.');
    }

    private function parseDay(string $date): CarbonImmutable
    {
        abort_unless(CarbonImmutable::canBeCreatedFromFormat($date, 'Y-m-d'), 404);

        $day = CarbonImmutable::createFromFormat('!Y-m-d', $date);

        abort_unless($day !== null && $day->toDateString() === $date && $day->year === 2027, 404);

        return $day;
    }
}
