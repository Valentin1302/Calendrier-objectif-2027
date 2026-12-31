<?php

namespace App\Http\Controllers;

use App\ActivityStatus;
use App\Http\Requests\ActivityRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\WorkType;
use App\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function create(Request $request): View
    {
        $date = $request->string('date')->toString();
        $space = Space::tryFrom($request->string('espace')->toString()) ?? Space::Professional;

        return view('activities.form', [
            'activity' => new Activity([
                'date' => preg_match('/^2027-\d{2}-\d{2}$/', $date) ? $date : '2027-01-01',
                'space' => $space,
                'status' => ActivityStatus::Todo,
                'is_planned' => true,
            ]),
            ...$this->choices(),
        ]);
    }

    public function store(ActivityRequest $request): RedirectResponse
    {
        $activity = Activity::query()->create($this->attributes($request));

        $this->copyToPostponedDate($activity);

        return $this->backToDay($activity, 'Activité ajoutée.');
    }

    public function edit(Activity $activity): View
    {
        return view('activities.form', ['activity' => $activity, ...$this->choices()]);
    }

    public function update(ActivityRequest $request, Activity $activity): RedirectResponse
    {
        $wasAlreadyPostponed = $activity->postponed_to !== null;

        $activity->update($this->attributes($request));

        if (! $wasAlreadyPostponed) {
            $this->copyToPostponedDate($activity);
        }

        return $this->backToDay($activity, 'Activité modifiée.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return $this->backToDay($activity, 'Activité supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function choices(): array
    {
        return [
            'projects' => Project::query()->orderBy('name')->get(),
            'workTypes' => WorkType::query()->orderBy('id')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ActivityRequest $request): array
    {
        $attributes = $request->safe()->except('duration_hours');
        $hours = $request->validated('duration_hours');
        $hasTimeRange = $request->filled('starts_at') && $request->filled('ends_at');

        // With a start and an end time, the duration is computed rather than stored.
        $attributes['duration_minutes'] = ! $hasTimeRange && is_numeric($hours) ? (int) round($hours * 60) : null;

        if ($attributes['status'] !== ActivityStatus::Postponed->value) {
            $attributes['postponed_to'] = null;
        }

        return $attributes;
    }

    private function copyToPostponedDate(Activity $activity): void
    {
        if ($activity->postponed_to === null) {
            return;
        }

        $copy = $activity->replicate();
        $copy->date = $activity->postponed_to;
        $copy->status = ActivityStatus::Todo;
        $copy->is_planned = true;
        $copy->postponed_to = null;
        $copy->save();
    }

    private function backToDay(Activity $activity, string $message): RedirectResponse
    {
        return redirect()->route('days.show', $activity->date->toDateString())->with('status', $message);
    }
}
