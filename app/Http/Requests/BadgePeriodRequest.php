<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BadgePeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $inYear = ['required', 'date_format:Y-m-d', 'after_or_equal:2027-01-01', 'before_or_equal:2027-12-31'];

        return [
            'badge_id' => ['required', 'integer', 'exists:badges,id'],
            'start_date' => $inYear,
            'end_date' => [...$inYear, 'after_or_equal:start_date'],
            'weekdays' => ['required', 'array', 'min:1'],
            'weekdays.*' => ['integer', 'between:1,7'],
            'action' => ['required', 'in:assign,remove'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'badge_id' => 'badge',
            'start_date' => 'date de début',
            'end_date' => 'date de fin',
            'weekdays' => 'jours de la semaine',
        ];
    }
}
