<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Ticketing App') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-base-content">
    <!-- Top Navbar -->
    <header class="bg-base-300">
        <div class="navbar container mx-auto px-4 lg:px-8">
            <div class="navbar-start">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight">
                    <span class="inline-flex items-center justify-center size-9 rounded-lg bg-primary text-primary-content">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2" />
                        </svg>
                    </span>
                    <span>{{ config('app.name', 'Ticketing App') }}</span>
                </a>
            </div>
            <div class="navbar-end gap-2">
                <a href="{{ route('home') }}" class="btn btn-ghost btn-sm">Beranda</a>
                @if (!request()->routeIs('login') && Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                @endif
                @if (!request()->routeIs('register') && Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Auth Card -->
    <main class="flex-1 flex flex-col justify-center items-center px-4 py-10">
        <div class="card w-full max-w-md bg-base-100 shadow-md border border-base-200">
            <div class="card-body p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-base-100 border-t border-base-200 text-center py-4">
        <div class="container mx-auto px-4 text-sm text-base-content/60">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Ticketing App') }}. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
