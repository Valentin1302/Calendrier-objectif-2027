<?php

namespace App\Services;

use App\ActivityStatus;
use App\Models\Activity;
use App\Space;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Professional time per project and work type, split between done and still to do.
 */
class TimeSummary
{
    /**
     * @return array{
     *     projects: list<array{name: string, color: string|null, done: int, planned: int, types: list<array{name: string, done: int, planned: int}>}>,
     *     untimed: int
     * }
     */
    public function between(CarbonImmutable $start, CarbonImmutable $end): array
    {
        // A postponed activity is counted through its copy on the new date.
        $activities = Activity::query()
            ->with(['project', 'workType'])
            ->where('space', Space::Professional)
            ->where('status', '!=', ActivityStatus::Postponed)
            ->where('date', '>=', $start->toDateString())
            ->where('date', '<=', $end->toDateString())
            ->get();

        [$timed, $untimed] = $activities->partition(fn (Activity $activity): bool => $activity->minutes() !== null);

        $projects = $timed
            ->groupBy(fn (Activity $activity): int => $activity->project_id ?? 0)
            ->map(fn (Collection $group): array => [
                'name' => $group->first()?->project->name ?? 'Sans projet',
                'color' => $group->first()?->project?->color,
                ...$this->totals($group),
                'types' => array_values($group
                    ->groupBy(fn (Activity $activity): string => $activity->workType->name ?? 'Non précisé')
                    ->map(fn (Collection $ofType, string $name): array => ['name' => $name, ...$this->totals($ofType)])
                    ->sortByDesc(fn (array $type): int => $type['done'] + $type['planned'])
                    ->all()),
            ])
            ->sortByDesc(fn (array $project): int => $project['done'] + $project['planned']);

        return ['projects' => array_values($projects->all()), 'untimed' => $untimed->count()];
    }

    /**
     * @param  Collection<int, Activity>  $activities
     * @return array{done: int, planned: int}
     */
    private function totals(Collection $activities): array
    {
        $done = 0;
        $planned = 0;

        foreach ($activities as $activity) {
            if ($activity->status === ActivityStatus::Done) {
                $done += $activity->minutes() ?? 0;
            } else {
                $planned += $activity->minutes() ?? 0;
            }
        }

        return ['done' => $done, 'planned' => $planned];
    }
}
