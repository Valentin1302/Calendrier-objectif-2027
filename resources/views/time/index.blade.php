@extends('layouts.app')

@section('title', 'Temps passé')

@section('content')
    @php($period = $byMonth ? 'mois' : 'semaine')

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 mb-0">Temps passé</h1>
        <div class="btn-group" role="group" aria-label="Période">
            <a href="{{ route('time.index', ['periode' => 'semaine', 'date' => $date->toDateString()]) }}" @class(['btn btn-outline-primary', 'active' => ! $byMonth])>Semaine</a>
            <a href="{{ route('time.index', ['periode' => 'mois', 'date' => $date->toDateString()]) }}" @class(['btn btn-outline-primary', 'active' => $byMonth])>Mois</a>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        @if ($previous)
            <a href="{{ route('time.index', ['periode' => $period, 'date' => $previous->toDateString()]) }}" class="btn btn-outline-secondary" aria-label="Période précédente"><i class="bi bi-chevron-left"></i></a>
        @else
            <span></span>
        @endif
        <h2 class="h5 mb-0 text-center">
            @if ($byMonth)
                <span class="text-capitalize">{{ $start->translatedFormat('F Y') }}</span>
            @else
                Semaine {{ $start->isoWeek() }} : du {{ $start->translatedFormat('j F') }} au {{ $end->translatedFormat('j F') }}
            @endif
        </h2>
        @if ($next)
            <a href="{{ route('time.index', ['periode' => $period, 'date' => $next->toDateString()]) }}" class="btn btn-outline-secondary" aria-label="Période suivante"><i class="bi bi-chevron-right"></i></a>
        @else
            <span></span>
        @endif
    </div>

    @forelse ($projects as $project)
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between gap-2">
                <span class="fw-semibold">
                    @if ($project['color'])
                        <i class="bi bi-circle-fill me-1" style="color: {{ $project['color'] }}"></i>
                    @endif
                    {{ $project['name'] }}
                </span>
                <span>
                    <strong>{{ \App\Duration::format($project['done']) }}</strong> réalisé
                    @if ($project['planned'])
                        <span class="text-body-secondary">· {{ \App\Duration::format($project['planned']) }} à faire</span>
                    @endif
                </span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Type de travail</th>
                            <th scope="col" class="text-end">Réalisé</th>
                            <th scope="col" class="text-end">À faire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project['types'] as $type)
                            <tr>
                                <td>{{ $type['name'] }}</td>
                                <td class="text-end">{{ $type['done'] ? \App\Duration::format($type['done']) : '-' }}</td>
                                <td class="text-end text-body-secondary">{{ $type['planned'] ? \App\Duration::format($type['planned']) : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-body-secondary">Aucun temps saisi sur cette période.</div></div>
    @endforelse

    @if ($untimed)
        <p class="small text-body-secondary">{{ $untimed }} activité(s) professionnelle(s) sans durée ne sont pas comptées.</p>
    @endif

    <p class="small text-body-secondary">« Réalisé » regroupe les activités au statut « Terminé ».</p>
@endsection
