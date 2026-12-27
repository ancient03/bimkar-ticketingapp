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
    @include('components.navigation')

    @isset($header)
        <header class="bg-base-100 border-b border-base-200">
            <div class="container mx-auto px-4 lg:px-8 py-6">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-base-100 border-t border-base-200 text-center py-5 mt-auto">
        <div class="container mx-auto px-4 text-sm text-base-content/60">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Ticketing App') }}. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
