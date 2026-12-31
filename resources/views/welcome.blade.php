<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <main class="container py-5">
        <h1 class="display-5"><i class="bi bi-check-circle"></i> {{ config('app.name') }}</h1>
        <p class="lead">L'application est installée.</p>
    </main>
</body>
</html>
