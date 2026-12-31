<?php

namespace App\Http\Controllers;

use App\Http\Requests\BadgeRequest;
use App\Models\Badge;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BadgeController extends Controller
{
    public function index(): View
    {
        return view('badges.index', [
            'badges' => Badge::query()->withCount('days')->orderBy('id')->get(),
        ]);
    }

    public function store(BadgeRequest $request): RedirectResponse
    {
        Badge::query()->create($request->validated());

        return redirect()->route('badges.index')->with('status', 'Badge créé.');
    }

    public function edit(Badge $badge): View
    {
        return view('badges.edit', ['badge' => $badge]);
    }

    public function update(BadgeRequest $request, Badge $badge): RedirectResponse
    {
        $badge->update($request->validated());

        return redirect()->route('badges.index')->with('status', 'Badge modifié.');
    }

    public function destroy(Badge $badge): RedirectResponse
    {
        abort_if($badge->is_default, 403, 'Un badge par défaut ne peut pas être supprimé.');

        $badge->delete();

        return redirect()->route('badges.index')->with('status', 'Badge supprimé.');
    }
}
