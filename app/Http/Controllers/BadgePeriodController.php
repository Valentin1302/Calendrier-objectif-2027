<?php

namespace App\Http\Controllers;

use App\Http\Requests\BadgePeriodRequest;
use App\Models\BadgeDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;

class BadgePeriodController extends Controller
{
    public function store(BadgePeriodRequest $request): RedirectResponse
    {
        $badgeId = $request->integer('badge_id');
        $weekdays = $request->array('weekdays');
        $last = CarbonImmutable::parse($request->string('end_date')->toString());
        $dates = [];

        for ($day = CarbonImmutable::parse($request->string('start_date')->toString()); $day <= $last; $day = $day->addDay()) {
            if (in_array($day->dayOfWeekIso, $weekdays)) {
                $dates[] = $day->toDateString();
            }
        }

        if ($request->string('action')->toString() === 'remove') {
            $query = BadgeDay::query()->where('badge_id', $badgeId)->whereIn('date', $dates);
            $count = $query->count();
            $query->delete();

            return redirect()->route('badges.index')->with('status', "Badge retiré de {$count} journée(s).");
        }

        BadgeDay::query()->upsert(
            array_map(fn (string $date): array => ['badge_id' => $badgeId, 'date' => $date], $dates),
            ['badge_id', 'date'],
            ['updated_at'],
        );

        return redirect()->route('badges.index')->with('status', 'Badge attribué à '.count($dates).' journée(s).');
    }
}
