<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('projects.index', [
            'projects' => Project::query()->withCount('activities')->orderBy('name')->get(),
            'workTypes' => WorkType::query()->withCount('activities')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Project::query()->create($this->validated($request));

        return redirect()->route('projects.index')->with('status', 'Projet ajouté.');
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request, $project));

        return redirect()->route('projects.index')->with('status', 'Projet modifié.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Projet supprimé. Ses activités sont conservées.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('projects')->ignore($project)],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], attributes: ['name' => 'nom du projet', 'color' => 'couleur']);
    }
}
