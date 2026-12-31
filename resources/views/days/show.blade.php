@extends('layouts.app')

@section('title', $day->translatedFormat('j F Y'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0 text-capitalize">{{ $day->translatedFormat('l j F Y') }}</h1>
        <div class="d-flex gap-2">
            @if ($previous)
                <a href="{{ route('days.show', $previous->toDateString()) }}" class="btn btn-outline-secondary" aria-label="Jour précédent"><i class="bi bi-chevron-left"></i></a>
            @endif
            @if ($next)
                <a href="{{ route('days.show', $next->toDateString()) }}" class="btn btn-outline-secondary" aria-label="Jour suivant"><i class="bi bi-chevron-right"></i></a>
            @endif
            @auth
                <a href="{{ route('activities.create', ['date' => $day->toDateString()]) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Activité</a>
            @endauth
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @forelse ($dayBadges as $dayBadge)
            <span class="badge fs-6" style="background-color: {{ $dayBadge->badge->color }}; color: {{ $dayBadge->badge->textColor() }}">
                {{ $dayBadge->badge->icon }} {{ $dayBadge->badge->name }}
            </span>
        @empty
            <span class="text-body-secondary">Aucun badge pour cette journée.</span>
        @endforelse
    </div>

    @auth
        <details class="card mb-3">
            <summary class="card-header">Modifier les badges de la journée</summary>
            <form method="POST" action="{{ route('days.badges.update', $day->toDateString()) }}" class="card-body">
                @csrf
                @method('PUT')
                <div class="d-flex flex-wrap gap-3 mb-3">
                    @forelse ($badges as $badge)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="badges[]" value="{{ $badge->id }}" id="badge-{{ $badge->id }}"
                                   @checked($dayBadges->contains('badge_id', $badge->id))>
                            <label class="form-check-label" for="badge-{{ $badge->id }}">{{ $badge->icon }} {{ $badge->name }}</label>
                        </div>
                    @empty
                        <span class="text-body-secondary">Aucun badge : lancez « db:seed » ou créez-en un.</span>
                    @endforelse
                </div>
                <button class="btn btn-sm btn-primary">Enregistrer</button>
            </form>
        </details>
    @endauth

    @if ($activities->isNotEmpty())
        <p class="fw-semibold">
            ✅ {{ $activities->where('status', \App\ActivityStatus::Done)->count() }} activité(s) terminée(s) sur {{ $activities->count() }}
        </p>
    @endif

    <div class="list-group">
        @forelse ($activities as $activity)
            <div class="list-group-item activity-row" style="border-left-color: {{ $activity->space->color() }}">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div class="min-w-0">
                        <div class="small text-body-secondary">{{ $activity->timeRange() }}</div>
                        @if ($activity->project || $activity->workType)
                            <div class="d-flex flex-wrap gap-1 my-1">
                                @if ($activity->project)
                                    <span class="badge" style="background-color: {{ $activity->project->color }}; color: {{ $activity->project->textColor() }}">{{ $activity->project->name }}</span>
                                @endif
                                @if ($activity->workType)
                                    <span class="badge text-bg-light border">{{ $activity->workType->name }}</span>
                                @endif
                            </div>
                        @endif
                        <div class="fw-semibold text-break">{{ $activity->title }}</div>
                        @if ($activity->location)
                            <div class="small"><i class="bi bi-geo-alt me-1"></i>{{ $activity->location }}</div>
                        @endif
                        @if ($activity->description)
                            <div class="mt-1 text-break" style="white-space: pre-line">{{ $activity->description }}</div>
                        @endif
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            <span class="badge {{ $activity->status->badgeClass() }}">{{ $activity->status->label() }}</span>
                            @unless ($activity->is_planned)
                                <span class="badge text-bg-info">Non prévue</span>
                            @endunless
                            @if ($activity->postponed_to)
                                <span class="badge text-bg-light border">Reporté au {{ $activity->postponed_to->format('d/m/Y') }}</span>
                            @endif
                            @auth
                                <span class="badge text-bg-light border">{{ $activity->space->label() }}</span>
                            @endauth
                        </div>
                    </div>
                    @auth
                        <div class="d-flex align-items-start gap-1">
                            @if ($activity->status === \App\ActivityStatus::Done)
                                <form method="POST" action="{{ route('activities.completion.destroy', $activity) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-success" title="Marquer à faire"><i class="bi bi-check-circle-fill"></i></button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('activities.completion.store', $activity) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success" title="Marquer terminée"><i class="bi bi-check-circle"></i></button>
                                </form>
                            @endif
                            <a href="{{ route('activities.edit', $activity) }}" class="btn btn-sm btn-outline-secondary" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('activities.destroy', $activity) }}" data-confirm="Supprimer cette activité ?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        @empty
            <div class="list-group-item text-body-secondary">Aucune activité pour cette journée.</div>
        @endforelse
    </div>

    <a href="{{ route('calendar') }}" class="btn btn-link px-0 mt-3"><i class="bi bi-arrow-left me-1"></i>Retour au calendrier</a>
@endsection
