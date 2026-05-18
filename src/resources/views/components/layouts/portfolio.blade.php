<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $title ?? 'Portfolio' }} - {{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">

    @livewireStyles
</head>
<body>
    <header class="site-header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand">
                Portfolio
            </a>

            <nav class="nav-menu">
                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}"
                >
                    Home
                </a>

                <a
                    href="{{ route('projects.index') }}"
                    class="{{ request()->routeIs('projects.*') ? 'active' : '' }}"
                >
                    Project
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}"
                >
                    Contact
                </a>

                <a href="/admin" target="_blank">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <p>
                &copy; {{ date('Y') }} Portfolio Personal. Dibangun dengan Laravel, Livewire, Blade, Filament v3, dan MariaDB.
            </p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>