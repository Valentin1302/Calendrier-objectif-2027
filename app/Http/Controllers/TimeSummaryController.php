<?php

namespace App\Http\Controllers;

use App\Services\TimeSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimeSummaryController extends Controller
{
    public function index(Request $request, TimeSummary $summary): View
    {
        $byMonth = $request->string('periode')->toString() === 'mois';
        $date = $this->referenceDate($request->string('date')->toString());

        $start = $byMonth ? $date->startOfMonth() : $date->startOfWeek(CarbonImmutable::MONDAY);
        $end = $byMonth ? $date->endOfMonth() : $date->endOfWeek(CarbonImmutable::SUNDAY);

        return view('time.index', [
            'byMonth' => $byMonth,
            'date' => $date,
            'start' => $start,
            'end' => $end,
            'previous' => $start->toDateString() > '2027-01-01' ? $start->subDay() : null,
            'next' => $end->toDateString() < '2027-12-31' ? $end->addDay() : null,
            ...$summary->between($start, $end),
        ]);
    }

    /**
     * The requested day, otherwise today, always kept inside 2027.
     */
    private function referenceDate(string $requested): CarbonImmutable
    {
        $isValid = preg_match('/^2027-\d{2}-\d{2}$/', $requested) === 1
            && CarbonImmutable::canBeCreatedFromFormat($requested, 'Y-m-d');

        if ($isValid) {
            return CarbonImmutable::parse($requested);
        }

        $today = CarbonImmutable::today();

        return $today->year === 2027 ? $today : CarbonImmutable::parse('2027-01-01');
    }
}
