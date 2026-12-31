@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="card mx-auto" style="max-width: 26rem">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Connexion</h1>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" id="remember" value="1" class="form-check-input">
                    <label for="remember" class="form-check-label">Rester connecté</label>
                </div>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div>
    </div>
@endsection
