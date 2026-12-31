@extends('layouts.app')

@section('title', $activity->exists ? 'Modifier une activité' : 'Nouvelle activité')

@section('content')
    <div class="card mx-auto" style="max-width: 44rem">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">{{ $activity->exists ? 'Modifier une activité' : 'Nouvelle activité' }}</h1>

            <form method="POST" action="{{ $activity->exists ? route('activities.update', $activity) : route('activities.store') }}">
                @csrf
                @if ($activity->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" name="title" id="title" class="form-control" maxlength="150" required value="{{ old('title', $activity->title) }}">
                    </div>
                    <div class="col-sm-6">
                        <label for="space" class="form-label">Espace</label>
                        <select name="space" id="space" class="form-select">
                            @foreach (\App\Space::cases() as $case)
                                <option value="{{ $case->value }}" @selected(old('space', $activity->space->value) === $case->value)>{{ $case->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="status" class="form-label">Statut</label>
                        <select name="status" id="status" class="form-select">
                            @foreach (\App\ActivityStatus::cases() as $case)
                                <option value="{{ $case->value }}" @selected(old('status', $activity->status->value) === $case->value)>{{ $case->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6" data-show-when-space="professional">
                        <label for="project_id" class="form-label">Projet</label>
                        <select name="project_id" id="project_id" class="form-select">
                            <option value="">Aucun</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected((int) old('project_id', $activity->project_id) === $project->id)>{{ $project->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text"><a href="{{ route('projects.index') }}">Ajouter un projet ou un type</a></div>
                    </div>
                    <div class="col-sm-6" data-show-when-space="professional">
                        <label for="work_type_id" class="form-label">Type de travail</label>
                        <select name="work_type_id" id="work_type_id" class="form-select">
                            <option value="">Non précisé</option>
                            @foreach ($workTypes as $workType)
                                <option value="{{ $workType->id }}" @selected((int) old('work_type_id', $activity->work_type_id) === $workType->id)>{{ $workType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control" min="2027-01-01" max="2027-12-31" required value="{{ old('date', $activity->date->toDateString()) }}">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label for="starts_at" class="form-label">Début (facultatif)</label>
                        <input type="time" name="starts_at" id="starts_at" class="form-control" value="{{ old('starts_at', $activity->starts_at) }}">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label for="ends_at" class="form-label">Fin (facultatif)</label>
                        <input type="time" name="ends_at" id="ends_at" class="form-control" value="{{ old('ends_at', $activity->ends_at) }}">
                    </div>
                    <div class="col-12">
                        <label for="duration_hours" class="form-label">Durée en heures</label>
                        <input type="number" name="duration_hours" id="duration_hours" class="form-control" min="0.25" max="24" step="0.25"
                               value="{{ old('duration_hours', $activity->duration_minutes ? $activity->duration_minutes / 60 : null) }}">
                        <div class="form-text">Par exemple 3, ou 1,5 pour 1h30. Inutile si vous indiquez un début et une fin.</div>
                    </div>
                    <div class="col-12" data-show-when-status="postponed">
                        <label for="postponed_to" class="form-label">Reporté au (une copie « À faire » sera créée)</label>
                        <input type="date" name="postponed_to" id="postponed_to" class="form-control" min="2027-01-01" max="2027-12-31" value="{{ old('postponed_to', $activity->postponed_to?->toDateString()) }}">
                    </div>
                    <div class="col-12">
                        <label for="location" class="form-label">Lieu (facultatif)</label>
                        <input type="text" name="location" id="location" class="form-control" maxlength="150" value="{{ old('location', $activity->location) }}">
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Description / commentaire</label>
                        <textarea name="description" id="description" class="form-control" rows="4" maxlength="5000">{{ old('description', $activity->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_planned" id="is_planned" value="1" class="form-check-input" @checked(old('_token') ? old('is_planned') : $activity->is_planned)>
                            <label for="is_planned" class="form-check-label">Activité prévue à l'avance</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('days.show', $activity->date->toDateString()) }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
