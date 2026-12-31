<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Calendrier') · My 2027</title>
    <link rel="icon" href="data:,">
    <script>
        document.documentElement.dataset.bsTheme = localStorage.getItem('theme')
            ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    </script>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <nav class="navbar d-lg-none bg-body border-bottom">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">My 2027</span>
            @guest
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary ms-auto me-2">Connexion</a>
            @endguest
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar"
                    aria-controls="sidebar" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="d-lg-flex">
        <aside id="sidebar" class="offcanvas-lg offcanvas-start app-sidebar bg-body border-end flex-shrink-0" tabindex="-1">
            <div class="offcanvas-header">
                <span class="offcanvas-title fw-bold fs-5">My 2027</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Fermer"></button>
            </div>
            <div class="offcanvas-body flex-column p-3">
                <p class="d-none d-lg-block fw-bold fs-4 mb-4">My 2027</p>

                <ul class="nav nav-pills flex-column gap-1 mb-4">
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('calendar') }}" @class(['nav-link', 'active' => request()->routeIs('calendar', 'days.*', 'activities.*')])>
                                <i class="bi bi-calendar3 me-2"></i>Calendrier
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('time.index') }}" @class(['nav-link', 'active' => request()->routeIs('time.*')])>
                                <i class="bi bi-clock-history me-2"></i>Temps passé
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('projects.index') }}" @class(['nav-link', 'active' => request()->routeIs('projects.*')])>
                                <i class="bi bi-kanban me-2"></i>Projets
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('badges.index') }}" @class(['nav-link', 'active' => request()->routeIs('badges.*')])>
                                <i class="bi bi-tags me-2"></i>Badges
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('backup.index') }}" @class(['nav-link', 'active' => request()->routeIs('backup.*')])>
                                <i class="bi bi-hdd me-2"></i>Sauvegarde
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="mt-auto d-grid gap-2">
                    <button type="button" class="btn btn-outline-secondary" id="theme-toggle">
                        <i class="bi bi-circle-half me-2"></i>Clair / sombre
                    </button>
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="d-grid">
                            @csrf
                            <button class="btn btn-outline-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary"><i class="bi bi-lock me-2"></i>Connexion</a>
                    @endauth
                </div>
            </div>
        </aside>

        <main class="flex-grow-1 p-3 p-lg-4 min-w-0">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
