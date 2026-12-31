<?php

namespace App\Http\Controllers;

use App\CalendarDay;
use App\Duration;
use App\Models\Activity;
use App\Models\Badge;
use App\Models\BadgeDay;
use App\Models\Project;
use App\Models\WorkType;
use App\Space;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DayController extends Controller
{
    public function show(string $date): View
    {
        $day = CalendarDay::fromRoute($date);
        $recent = Activity::query()
            ->with(['project', 'workType'])
            ->where('space', Space::Professional)
            ->where(fn ($query) => $query->whereNotNull('project_id')->orWhereNotNull('work_type_id'))
            ->latest('updated_at')
            ->latest('id')
            ->limit(100)
            ->get();

        return view('days.show', [
            'day' => $day,
            'previous' => $day->month === 1 && $day->day === 1 ? null : $day->subDay(),
            'next' => $day->month === 12 && $day->day === 31 ? null : $day->addDay(),
            'activities' => Activity::query()->with(['project', 'workType'])->where('date', $date)->chronological()->get(),
            'dayBadges' => BadgeDay::query()->with('badge')->where('date', $date)->orderBy('badge_id')->get(),
            'badges' => Badge::query()->orderBy('id')->get(),
            'projects' => Project::query()->orderBy('name')->get(),
            'workTypes' => WorkType::query()->orderBy('id')->get(),
            'lastProjectId' => $recent->first()?->project_id,
            'shortcuts' => $this->shortcuts($recent),
            'lastLoggedDay' => Activity::lastLoggedDayBefore($day),
        ]);
    }

    public function updateBadges(Request $request, string $date): RedirectResponse
    {
        CalendarDay::fromRoute($date);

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

    /**
     * The most frequent project, work type and duration combinations among recent activities.
     *
     * @param  Collection<int, Activity>  $recent
     * @return list<array{label: string, project_id: int|null, work_type_id: int|null, duration_minutes: int}>
     */
    private function shortcuts(Collection $recent): array
    {
        $shortcuts = $recent
            ->filter(fn (Activity $activity): bool => ($activity->minutes() ?? 0) > 0)
            ->groupBy(fn (Activity $activity): string => "{$activity->project_id}|{$activity->work_type_id}|{$activity->minutes()}")
            ->sortByDesc(fn (Collection $group): int => $group->count())
            ->take(6)
            ->map(function (Collection $group): array {
                /** @var Activity $activity */
                $activity = $group->first();
                $minutes = (int) $activity->minutes();

                return [
                    'label' => implode(' · ', array_filter([$activity->project?->name, $activity->workType?->name, Duration::format($minutes)])),
                    'project_id' => $activity->project_id,
                    'work_type_id' => $activity->work_type_id,
                    'duration_minutes' => $minutes,
                ];
            });

        return array_values($shortcuts->all());
    }
}
