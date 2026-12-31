<?php

namespace App\Http\Controllers;

use App\ActivityStatus;
use App\CalendarDay;
use App\Duration;
use App\Models\Activity;
use App\Models\Project;
use App\Models\WorkType;
use App\Space;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuickActivityController extends Controller
{
    public function store(Request $request, string $date): RedirectResponse
    {
        $day = CalendarDay::fromRoute($date);

        $request->validate([
            'project_id' => ['nullable', 'required_without:work_type_id', 'integer', 'exists:projects,id'],
            'work_type_id' => ['nullable', 'integer', 'exists:work_types,id'],
            'duration_minutes' => ['required', 'integer', 'between:1,1440'],
            'detail' => ['nullable', 'string', 'max:150'],
        ], attributes: ['project_id' => 'projet', 'work_type_id' => 'type de travail', 'duration_minutes' => 'durée', 'detail' => 'détail']);

        $project = Project::query()->find($request->integer('project_id'));
        $workType = WorkType::query()->find($request->integer('work_type_id'));
        $minutes = $request->integer('duration_minutes');

        Activity::query()->create([
            'space' => Space::Professional,
            'date' => $day,
            'title' => $request->filled('detail') ? $request->string('detail')->toString() : ($workType->name ?? $project?->name),
            'project_id' => $project?->getKey(),
            'work_type_id' => $workType?->getKey(),
            'duration_minutes' => $minutes,
            // A past or current day records what was done, a future day plans it.
            'status' => $day->lessThanOrEqualTo(CarbonImmutable::today()) ? ActivityStatus::Done : ActivityStatus::Todo,
            'is_planned' => true,
        ]);

        return redirect()->route('days.show', $date)->with('status', Duration::format($minutes).' ajouté.');
    }
}
