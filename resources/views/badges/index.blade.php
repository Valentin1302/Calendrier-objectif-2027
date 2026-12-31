@extends('layouts.app')

@section('title', 'Badges')

@section('content')
    <h1 class="h3 mb-3">Badges de journée</h1>

    <div class="card mb-3">
        <div class="card-header">Attribuer un badge à une période</div>
        <form method="POST" action="{{ route('badges.periods.store') }}" class="card-body">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="badge_id" class="form-label">Badge</label>
                    <select name="badge_id" id="badge_id" class="form-select" required>
                        @foreach ($badges as $badge)
                            <option value="{{ $badge->id }}" @selected((int) old('badge_id') === $badge->id)>{{ $badge->icon }} {{ $badge->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="start_date" class="form-label">Du</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" min="2027-01-01" max="2027-12-31" required value="{{ old('start_date') }}">
                </div>
                <div class="col-sm-6 col-md-4">
                    <label for="end_date" class="form-label">Au (inclus)</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" min="2027-01-01" max="2027-12-31" required value="{{ old('end_date') }}">
                </div>
                <div class="col-12">
                    <span class="form-label d-block">Jours concernés</span>
                    @foreach ([1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 7 => 'Dim'] as $number => $label)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="weekdays[]" value="{{ $number }}" id="weekday-{{ $number }}"
                                   @checked(in_array($number, old('weekdays', [1, 2, 3, 4, 5])))>
                            <label class="form-check-label" for="weekday-{{ $number }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button name="action" value="assign" class="btn btn-primary">Attribuer</button>
                <button name="action" value="remove" class="btn btn-outline-danger">Retirer</button>
            </div>
        </form>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <ul class="list-group">
                @forelse ($badges as $badge)
                    <li class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <span class="badge fs-6" style="background-color: {{ $badge->color }}; color: {{ $badge->textColor() }}">{{ $badge->icon }} {{ $badge->name }}</span>
                            <span class="small text-body-secondary ms-2">{{ $badge->days_count }} jour(s)</span>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('badges.edit', $badge) }}" class="btn btn-sm btn-outline-secondary" title="Modifier"><i class="bi bi-pencil"></i></a>
                            @unless ($badge->is_default)
                                <form method="POST" action="{{ route('badges.destroy', $badge) }}" data-confirm="Supprimer ce badge et ses attributions ?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            @endunless
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-body-secondary">Aucun badge : lancez « db:seed ».</li>
                @endforelse
            </ul>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Créer un badge</div>
                <form method="POST" action="{{ route('badges.store') }}" class="card-body">
                    @csrf
                    @include('badges._fields', ['badge' => null])
                    <button class="btn btn-primary mt-3">Créer</button>
                </form>
            </div>
        </div>
    </div>
@endsection
