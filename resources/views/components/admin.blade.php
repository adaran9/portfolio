@props(['title'])
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <title>{{ $title }} · Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh font-sans">
    <div class="ambient" aria-hidden="true"></div>
    <div class="mx-auto max-w-3xl px-5 py-10 sm:py-16">
        @auth
            <div class="mb-10 flex items-center justify-between text-sm">
                <a href="{{ route('admin.projects.index') }}" class="font-semibold">Admin</a>
                <div class="flex items-center gap-4 text-[var(--ink-2)]">
                    <a href="{{ route('home') }}" class="hover:text-[var(--ink)]">Vezi site-ul</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="hover:text-[var(--ink)]">Ieșire</button>
                    </form>
                </div>
            </div>
        @endauth

        @if (session('status'))
            <p class="glass mb-6 rounded-2xl px-5 py-3 text-sm" role="status">{{ session('status') }}</p>
        @endif

        {{ $slot }}
    </div>
</body>
</html>
