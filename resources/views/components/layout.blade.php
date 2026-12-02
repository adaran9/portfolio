@props(['title' => null, 'description' => null])
@php($profile = config('portfolio'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ? $title.' · '.$profile['name'] : $profile['name'].' · '.$profile['role'] }}</title>
    <meta name="description" content="{{ $description ?? $profile['intro'] }}">
    <meta property="og:title" content="{{ $title ?? $profile['name'] }}">
    <meta property="og:description" content="{{ $description ?? $profile['intro'] }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <meta name="theme-color" content="#f5f5f7" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0a0a0c" media="(prefers-color-scheme: dark)">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh font-sans">
    <div class="ambient" aria-hidden="true"></div>

    <header class="fixed inset-x-0 top-3 z-50 px-3 sm:top-5">
        <nav class="glass mx-auto flex max-w-3xl items-center justify-between gap-2 rounded-full py-2 pr-2 pl-5" aria-label="Main">
            <a href="{{ route('home') }}" class="text-[15px] font-semibold tracking-tight">{{ $profile['name'] }}</a>
            <div class="flex items-center gap-1 text-sm text-[var(--ink-2)]">
                <a href="{{ route('home') }}#work" class="hidden rounded-full px-3 py-2 transition-colors hover:text-[var(--ink)] sm:block">Work</a>
                <a href="{{ route('home') }}#experience" class="hidden rounded-full px-3 py-2 transition-colors hover:text-[var(--ink)] sm:block">Experience</a>
                <a href="{{ route('home') }}#contact" class="rounded-full px-3 py-2 transition-colors hover:text-[var(--ink)]">Contact</a>
                <a href="{{ $profile['cv'] }}" class="rounded-full bg-[var(--ink)] px-4 py-2 font-medium text-[var(--bg)] transition-transform active:scale-[0.97]" download>CV</a>
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-5xl px-5 pt-8 pb-12 text-sm text-[var(--ink-3)] sm:px-8">
        <div class="flex flex-col justify-between gap-2 border-t border-[var(--line)] pt-6 sm:flex-row">
            <p>© {{ date('Y') }} {{ $profile['name'] }}</p>
            <p>{{ $profile['location'] }} · <a href="{{ route('privacy') }}" class="hover:text-[var(--ink)]">Privacy</a></p>
        </div>
    </footer>
</body>
</html>
