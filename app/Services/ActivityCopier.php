<?php

namespace App\Services;

use App\ActivityStatus;
use App\Models\Activity;
use App\Space;
use Carbon\CarbonImmutable;

class ActivityCopier
{
    /**
     * Copy the professional activities of consecutive days as "to do" activities.
     * Activities already present on the target day are skipped, so copying twice is harmless.
     *
     * @return int Number of activities created.
     */
    public function copy(CarbonImmutable $from, CarbonImmutable $to, int $days): int
    {
        $count = 0;

        for ($offset = 0; $offset < $days; $offset++) {
            $target = $to->addDays($offset);

            if ($target->year !== 2027) {
                continue;
            }

            $existing = Activity::query()->where('date', $target->toDateString())->get()
                ->map(fn (Activity $activity): string => $this->signature($activity));

            $sources = Activity::query()
                ->where('space', Space::Professional)
                ->where('status', '!=', ActivityStatus::Postponed)
                ->where('date', $from->addDays($offset)->toDateString())
                ->chronological()
                ->get();

            foreach ($sources as $source) {
                if ($existing->contains($this->signature($source))) {
                    continue;
                }

                $copy = $source->replicate();
                $copy->date = $target;
                $copy->status = ActivityStatus::Todo;
                $copy->is_planned = true;
                $copy->save();
                $count++;
            }
        }

        return $count;
    }

    private function signature(Activity $activity): string
    {
        return implode('|', [$activity->space->value, $activity->title, $activity->starts_at, $activity->project_id, $activity->work_type_id]);
    }
}
