<?php

namespace App\Http\Controllers;

use App\ActivityStatus;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;

class CompletedActivityController extends Controller
{
    public function store(Activity $activity): RedirectResponse
    {
        $activity->update(['status' => ActivityStatus::Done, 'postponed_to' => null]);

        return back();
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->update(['status' => ActivityStatus::Todo]);

        return back();
    }
}
