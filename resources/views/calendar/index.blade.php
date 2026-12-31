@extends('layouts.app')

@section('title', 'Calendrier')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Mon calendrier 2027</h1>
        @auth
            <div class="d-flex flex-wrap gap-2">
                <div class="btn-group" role="group" aria-label="Filtrer par espace">
                    <a href="{{ route('calendar') }}" @class(['btn btn-outline-primary', 'active' => $space === null])>Tout</a>
                    @foreach (\App\Space::cases() as $case)
                        <a href="{{ route('calendar', ['espace' => $case->value]) }}" @class(['btn btn-outline-primary', 'active' => $space === $case])>{{ $case->label() }}</a>
                    @endforeach
                </div>
                <a href="{{ route('activities.create', ['date' => now()->year === 2027 ? now()->toDateString() : '2027-01-01']) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Activité
                </a>
            </div>
        @endauth
    </div>

    <div class="card">
        <div class="card-body p-2 p-md-3">
            <div id="calendar"
                 data-events="{{ route('calendar.events', $space ? ['espace' => $space->value] : []) }}"
                 data-day-url="{{ url('/jours') }}"
                 data-today="{{ now()->toDateString() }}"></div>
        </div>
    </div>

    <p class="small text-body-secondary mt-2">
        Cliquez sur une journée pour l'ouvrir. Les journées surlignées comptent au moins 3 activités.
    </p>
@endsection
