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
            @php($images = $project->imageUrls())
            <a href="{{ $images[0] }}" data-lightbox class="glass mt-14 block overflow-hidden rounded-[28px] p-2" data-reveal>
                <img src="{{ $images[0] }}" alt="{{ $project->title }} screenshot 1" class="w-full rounded-[20px]">
            </a>

            @if (count($images) > 1)
                <x-carousel label="{{ $project->title }} screenshots" :sm="2" :lg="3" class="mt-12" data-reveal>
                    <x-slot:heading>
                        <h2 class="text-2xl font-semibold tracking-tight">Screenshots</h2>
                        <p class="mt-1 text-sm text-[var(--ink-3)]">{{ count($images) }} images · click to enlarge</p>
                    </x-slot:heading>
                    @foreach (array_slice($images, 1, null, true) as $index => $url)
                        <a href="{{ $url }}" data-lightbox class="glass block overflow-hidden rounded-[22px] p-1.5 transition-transform duration-500 ease-[var(--ease-out-soft)] hover:-translate-y-1">
                            <img src="{{ $url }}" alt="{{ $project->title }} screenshot {{ $index + 1 }}" loading="lazy" class="aspect-[16/10] w-full rounded-[16px] object-cover object-left-top">
                        </a>
                    @endforeach
                </x-carousel>
            @endif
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

    <dialog id="lightbox" aria-label="Screenshot viewer" class="m-auto max-h-dvh max-w-[100vw] bg-transparent p-0 backdrop:bg-black/85 backdrop:backdrop-blur-sm">
        <div class="flex items-center gap-3 p-3">
            <button type="button" data-lightbox-prev aria-label="Previous screenshot" class="grid size-11 shrink-0 place-items-center rounded-full bg-white/15 text-white backdrop-blur-md transition-transform active:scale-[0.94]">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5"/></svg>
            </button>
            <img src="" alt="" class="max-h-[88dvh] min-w-0 max-w-[calc(100vw-8rem)] rounded-2xl">
            <button type="button" data-lightbox-next aria-label="Next screenshot" class="grid size-11 shrink-0 place-items-center rounded-full bg-white/15 text-white backdrop-blur-md transition-transform active:scale-[0.94]">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 4.5 13 10l-5.5 5.5"/></svg>
            </button>
        </div>
    </dialog>
</x-layout>
