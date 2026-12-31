<?php

namespace App\Http\Requests;

use App\ActivityStatus;
use App\Space;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_planned' => $this->boolean('is_planned')]);

        // Projects and work types only apply to professional activities.
        if ($this->input('space') === Space::Personal->value) {
            $this->merge(['project_id' => null, 'work_type_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $inYear = ['date_format:Y-m-d', 'after_or_equal:2027-01-01', 'before_or_equal:2027-12-31'];

        return [
            'space' => ['required', Rule::enum(Space::class)],
            'date' => ['required', ...$inYear],
            'starts_at' => ['nullable', 'required_with:ends_at', 'date_format:H:i'],
            'ends_at' => ['nullable', 'date_format:H:i', 'after:starts_at'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::enum(ActivityStatus::class)],
            'is_planned' => ['boolean'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'work_type_id' => ['nullable', 'integer', 'exists:work_types,id'],
            'duration_hours' => ['nullable', 'numeric', 'between:0.25,24'],
            'postponed_to' => ['nullable', ...$inYear, 'different:date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'space' => 'espace',
            'date' => 'date',
            'starts_at' => 'heure de début',
            'ends_at' => 'heure de fin',
            'title' => 'titre',
            'location' => 'lieu',
            'status' => 'statut',
            'postponed_to' => 'date de report',
            'project_id' => 'projet',
            'work_type_id' => 'type de travail',
            'duration_hours' => 'durée',
        ];
    }
}
