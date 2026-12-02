<x-layout :title="$project->title" :description="$project->summary">
    <article class="mx-auto max-w-5xl px-5 pt-32 sm:px-8 sm:pt-44">
        <a href="{{ route('home') }}#work" class="text-sm text-[var(--ink-3)] hover:text-[var(--ink)]">← All work</a>

        <header class="mt-6" data-reveal>
            <h1 class="font-display text-[2.5rem] leading-[1.05] font-semibold tracking-[-0.03em] sm:text-6xl">{{ $project->title }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-relaxed text-[var(--ink-2)] sm:text-xl">{{ $project->summary }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if ($project->github_url)
                    <a href="{{ $project->github_url }}" class="rounded-full bg-[var(--ink)] px-5 py-2.5 text-[15px] font-medium text-[var(--bg)] transition-transform active:scale-[0.97]">View code on GitHub</a>
                @endif
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" class="glass rounded-full px-5 py-2.5 text-[15px] font-medium transition-transform active:scale-[0.97]">Live site</a>
                @endif
            </div>
        </header>

        @if ($project->imageUrls())
            <div class="mt-14 grid gap-3 sm:grid-cols-2" data-reveal>
                @foreach ($project->imageUrls() as $index => $url)
                    <a href="{{ $url }}" data-lightbox class="glass block overflow-hidden rounded-[22px] p-1.5 {{ $index === 0 ? 'sm:col-span-2' : '' }}">
                        <img src="{{ $url }}" alt="{{ $project->title }} screenshot {{ $index + 1 }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" class="w-full rounded-[16px] {{ $index === 0 ? '' : 'aspect-[16/10] object-cover object-top' }}">
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-16 grid gap-10 lg:grid-cols-[1fr_16rem]">
            @if ($project->description)
                <div class="prose-body max-w-2xl" data-reveal>{!! $project->descriptionHtml() !!}</div>
            @endif
            @if ($project->stackItems())
                <aside class="glass h-fit rounded-3xl p-6 lg:sticky lg:top-28" data-reveal>
                    <h2 class="text-sm font-semibold">Stack</h2>
                    <ul class="mt-3 space-y-1.5 text-[15px] text-[var(--ink-2)]">
                        @foreach ($project->stackItems() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </aside>
            @endif
        </div>
    </article>

    <dialog id="lightbox" class="m-auto max-h-[92dvh] max-w-[94vw] bg-transparent p-0 backdrop:bg-black/80 backdrop:backdrop-blur-sm">
        <img src="" alt="" class="max-h-[92dvh] max-w-[94vw] rounded-2xl">
    </dialog>
</x-layout>
