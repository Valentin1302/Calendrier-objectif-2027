<?php

namespace App\Models;

use App\ActivityStatus;
use App\Duration;
use App\Models\Concerns\HasCalendarDate;
use App\Space;
use Carbon\CarbonImmutable;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Space $space
 * @property CarbonImmutable $date
 * @property string|null $starts_at
 * @property string|null $ends_at
 * @property int|null $duration_minutes
 * @property string $title
 * @property string|null $description
 * @property string|null $location
 * @property ActivityStatus $status
 * @property bool $is_planned
 * @property CarbonImmutable|null $postponed_to
 * @property int|null $project_id
 * @property int|null $work_type_id
 * @property-read Project|null $project
 * @property-read WorkType|null $workType
 */
#[Fillable(['space', 'date', 'starts_at', 'ends_at', 'duration_minutes', 'title', 'description', 'location', 'status', 'is_planned', 'postponed_to', 'project_id', 'work_type_id'])]
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasCalendarDate, HasFactory;

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<WorkType, $this>
     */
    public function workType(): BelongsTo
    {
        return $this->belongsTo(WorkType::class);
    }

    /**
     * @param  Builder<Activity>  $query
     */
    #[Scope]
    protected function chronological(Builder $query): void
    {
        $query->orderBy('date')->orderByRaw('starts_at is null')->orderBy('starts_at')->orderBy('id');
    }

    /**
     * Latest day with professional activities before the given day.
     */
    public static function lastLoggedDayBefore(CarbonImmutable $day): ?CarbonImmutable
    {
        return static::query()
            ->where('space', Space::Professional)
            ->where('status', '!=', ActivityStatus::Postponed)
            ->where('date', '<', $day->toDateString())
            ->orderByDesc('date')
            ->first()
            ?->date;
    }

    /**
     * Time spent: computed from the start and end times, otherwise the duration typed in.
     */
    public function minutes(): ?int
    {
        if ($this->starts_at !== null && $this->ends_at !== null) {
            return (int) CarbonImmutable::parse($this->starts_at)->diffInMinutes(CarbonImmutable::parse($this->ends_at));
        }

        return $this->duration_minutes;
    }

    public function timeRange(): string
    {
        $minutes = $this->minutes();
        $duration = $minutes === null ? null : Duration::format($minutes);

        if ($this->starts_at === null) {
            return $duration ?? 'Journée';
        }

        $range = $this->ends_at === null ? $this->starts_at : "{$this->starts_at} - {$this->ends_at}";

        return $duration === null ? $range : "{$range} · {$duration}";
    }

    protected function casts(): array
    {
        return [
            'space' => Space::class,
            'status' => ActivityStatus::class,
            'duration_minutes' => 'integer',
            'is_planned' => 'boolean',
            'postponed_to' => 'immutable_date',
        ];
    }
}
