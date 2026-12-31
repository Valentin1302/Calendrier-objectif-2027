<?php

namespace App\Http\Controllers;

use App\Models\WorkType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkTypeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        WorkType::query()->create($this->validated($request));

        return redirect()->route('projects.index')->with('status', 'Type de travail ajouté.');
    }

    public function update(Request $request, WorkType $workType): RedirectResponse
    {
        $workType->update($this->validated($request, $workType));

        return redirect()->route('projects.index')->with('status', 'Type de travail modifié.');
    }

    public function destroy(WorkType $workType): RedirectResponse
    {
        $workType->delete();

        return redirect()->route('projects.index')->with('status', 'Type de travail supprimé. Ses activités sont conservées.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?WorkType $workType = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('work_types')->ignore($workType)],
        ], attributes: ['name' => 'type de travail']);
    }
}
