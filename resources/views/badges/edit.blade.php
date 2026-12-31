@extends('layouts.app')

@section('title', 'Modifier un badge')

@section('content')
    <div class="card mx-auto" style="max-width: 30rem">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Modifier un badge</h1>
            <form method="POST" action="{{ route('badges.update', $badge) }}">
                @csrf
                @method('PUT')
                @include('badges._fields', ['badge' => $badge])
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('badges.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
