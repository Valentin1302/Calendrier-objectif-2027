@extends('layouts.app')

@section('title', 'Créer mon compte')

@section('content')
    <div class="card mx-auto" style="max-width: 26rem">
        <div class="card-body p-4">
            <h1 class="h4 mb-1">Créer mon compte</h1>
            <p class="text-body-secondary">Un seul compte : cette page se ferme après sa création.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Prénom</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="given-name">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe (8 caractères minimum)</label>
                    <input type="password" name="password" id="password" class="form-control" minlength="8" required autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
                </div>
                <button class="btn btn-primary w-100">Créer mon compte</button>
            </form>
        </div>
    </div>
@endsection
