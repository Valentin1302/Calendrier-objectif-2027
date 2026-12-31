@extends('layouts.app')

@section('title', 'Projets')

@section('content')
    <h1 class="h3 mb-3">Projets et types de travail</h1>

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card">
                <div class="card-header">Projets</div>
                <ul class="list-group list-group-flush">
                    @forelse ($projects as $project)
                        <li class="list-group-item d-flex flex-wrap align-items-center gap-2">
                            <form method="POST" action="{{ route('projects.update', $project) }}" class="d-flex flex-grow-1 gap-2">
                                @csrf
                                @method('PUT')
                                <input type="color" name="color" class="form-control form-control-color" value="{{ $project->color }}" aria-label="Couleur">
                                <input type="text" name="name" class="form-control" maxlength="50" required value="{{ $project->name }}" aria-label="Nom du projet">
                                <button class="btn btn-outline-secondary" title="Enregistrer"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('projects.destroy', $project) }}" data-confirm="Supprimer ce projet ? Ses activités sont conservées.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                            <span class="small text-body-secondary w-100">{{ $project->activities_count }} activité(s)</span>
                        </li>
                    @empty
                        <li class="list-group-item text-body-secondary">Aucun projet : ajoutez le premier ci-dessous.</li>
                    @endforelse
                </ul>
                <form method="POST" action="{{ route('projects.store') }}" class="card-footer d-flex gap-2">
                    @csrf
                    <input type="color" name="color" class="form-control form-control-color" value="#6610f2" aria-label="Couleur">
                    <input type="text" name="name" class="form-control" maxlength="50" required placeholder="Nouveau projet" aria-label="Nouveau projet">
                    <button class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card">
                <div class="card-header">Types de travail</div>
                <ul class="list-group list-group-flush">
                    @foreach ($workTypes as $workType)
                        <li class="list-group-item d-flex gap-2">
                            <form method="POST" action="{{ route('work-types.update', $workType) }}" class="d-flex flex-grow-1 gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" class="form-control" maxlength="50" required value="{{ $workType->name }}" aria-label="Type de travail">
                                <button class="btn btn-outline-secondary" title="Enregistrer"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('work-types.destroy', $workType) }}" data-confirm="Supprimer ce type ? Ses activités sont conservées.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('work-types.store') }}" class="card-footer d-flex gap-2">
                    @csrf
                    <input type="text" name="name" class="form-control" maxlength="50" required placeholder="Nouveau type" aria-label="Nouveau type de travail">
                    <button class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
@endsection
