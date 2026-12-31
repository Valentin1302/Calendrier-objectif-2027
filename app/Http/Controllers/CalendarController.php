<?php

namespace App\Http\Controllers;

use App\ActivityStatus;
use App\Duration;
use App\Models\Activity;
use App\Models\BadgeDay;
use App\Space;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        return view('calendar.index', [
            'space' => Space::tryFrom($request->string('espace')->toString()),
        ]);
    }

    /**
     * Events feed for FullCalendar. "end" is exclusive.
     */
    public function events(Request $request): JsonResponse
    {
        $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
        ]);

        $start = CarbonImmutable::parse($request->string('start')->substr(0, 10)->toString())->toDateString();
        $end = CarbonImmutable::parse($request->string('end')->substr(0, 10)->toString())->toDateString();
        $space = Space::tryFrom($request->string('espace')->toString());

        $activities = Activity::query()
            ->with('project')
            ->when($space, fn ($query) => $query->where('space', $space))
            ->where('date', '>=', $start)
            ->where('date', '<', $end)
            ->chronological()
            ->get()
            ->map(function (Activity $activity): array {
                $day = $activity->date->toDateString();
                $isDone = $activity->status === ActivityStatus::Done;
                $minutes = $activity->minutes();
                $title = implode(' · ', array_filter([$activity->project?->name, $activity->title]));

                return [
                    'title' => ($isDone ? '✅ ' : '').$title.($minutes === null ? '' : ' ('.Duration::format($minutes).')'),
                    'start' => $activity->starts_at ? "{$day}T{$activity->starts_at}" : $day,
                    'end' => $activity->ends_at ? "{$day}T{$activity->ends_at}" : null,
                    'allDay' => $activity->starts_at === null,
                    'url' => route('days.show', $day),
                    'color' => $isDone ? '#198754' : ($activity->project->color ?? $activity->space->color()),
                    'textColor' => $isDone ? '#ffffff' : ($activity->project?->textColor() ?? '#ffffff'),
                    'classNames' => ['activity', "activity-{$activity->status->value}"],
                    'extendedProps' => ['type' => 'activity'],
                ];
            });

        $badges = BadgeDay::query()
            ->with('badge')
            ->where('date', '>=', $start)
            ->where('date', '<', $end)
            ->orderBy('date')
            ->orderBy('badge_id')
            ->get()
            ->map(fn (BadgeDay $badgeDay): array => [
                'title' => "{$badgeDay->badge->icon} {$badgeDay->badge->name}",
                'start' => $badgeDay->date->toDateString(),
                'allDay' => true,
                'url' => route('days.show', $badgeDay->date->toDateString()),
                'color' => $badgeDay->badge->color,
                'textColor' => $badgeDay->badge->textColor(),
                'classNames' => ['day-badge'],
                'extendedProps' => ['type' => 'badge'],
            ]);

        return response()->json($badges->concat($activities)->values());
    }
}
