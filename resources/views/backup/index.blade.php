@extends('layouts.app')

@section('title', 'Sauvegarde')

@section('content')
    <h1 class="h3 mb-3">Sauvegarde</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p>L'archive contient la base de données et vos fichiers privés. Elle n'est <strong>pas chiffrée</strong> : rangez-la en lieu sûr.</p>
            <form method="POST" action="{{ route('backup.store') }}">
                @csrf
                <button class="btn btn-primary"><i class="bi bi-download me-2"></i>Télécharger une sauvegarde</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Restaurer une sauvegarde</div>
        <div class="card-body">
            <p>Arrêtez l'application, puis lancez dans un terminal :</p>
            <pre class="bg-body-secondary p-3 rounded"><code>.\my2027.cmd app:restore C:\chemin\vers\sauvegarde.zip</code></pre>
            <p class="mb-0">Une sauvegarde de sécurité de l'état actuel est créée avant le remplacement.</p>
        </div>
    </div>
@endsection
