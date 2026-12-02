<x-layout>
    {{-- Hero --}}
    <section class="mx-auto max-w-5xl px-5 pt-36 pb-20 sm:px-8 sm:pt-48 sm:pb-28">
        <p class="text-sm font-medium text-[var(--ink-2)]" data-reveal>{{ $profile['role'] }} · {{ $profile['location'] }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-[2.75rem] leading-[1.04] font-semibold tracking-[-0.035em] text-balance sm:text-7xl" data-reveal>
            {{ $profile['headline'] }}
        </h1>
        <p class="mt-6 max-w-2xl text-lg leading-relaxed text-[var(--ink-2)] sm:text-xl" data-reveal>{{ $profile['intro'] }}</p>
        <div class="mt-10 flex flex-wrap gap-3" data-reveal>
            <a href="mailto:{{ $profile['email'] }}" class="rounded-full bg-[var(--ink)] px-6 py-3 text-[15px] font-medium text-[var(--bg)] transition-transform active:scale-[0.97]">Get in touch</a>
            <a href="#work" class="glass rounded-full px-6 py-3 text-[15px] font-medium transition-transform active:scale-[0.97]">See my work</a>
        </div>
    </section>

    {{-- Proof --}}
    <section class="mx-auto max-w-5xl px-5 sm:px-8" aria-label="Highlights">
        <dl class="glass grid grid-cols-2 gap-px overflow-hidden rounded-3xl lg:grid-cols-4" data-reveal>
            @foreach ($profile['stats'] as $stat)
                <div class="p-6 sm:p-8">
                    <dt class="sr-only">{{ $stat['label'] }}</dt>
                    <dd class="font-display text-4xl font-semibold tracking-tight tabular-nums sm:text-5xl">{{ $stat['value'] }}</dd>
                    <dd class="mt-2 text-sm leading-snug text-[var(--ink-2)]">{{ $stat['label'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Work --}}
    <section id="work" class="mx-auto max-w-5xl px-5 pt-28 sm:px-8 sm:pt-36">
        @if ($projects->isEmpty())
            <h2 class="font-display text-3xl font-semibold tracking-tight sm:text-5xl">Things I've built</h2>
            <p class="mt-10 text-[var(--ink-2)]">Projects are on their way.</p>
        @else
            <x-carousel label="Projects" :sm="2" :lg="2" data-reveal>
                <x-slot:heading>
                    <h2 class="font-display text-3xl font-semibold tracking-tight sm:text-5xl">Things I've built</h2>
                    <p class="mt-3 text-[var(--ink-2)]">Full-stack projects I designed and built end to end. Code on <a href="{{ $profile['github'] }}" class="text-[var(--accent)] hover:underline">GitHub</a>.</p>
                </x-slot:heading>
                @foreach ($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="glass group flex flex-col rounded-[28px] p-2.5 transition-transform duration-500 ease-[var(--ease-out-soft)] hover:-translate-y-1">
                        <div class="aspect-[16/9] overflow-hidden rounded-[20px] bg-[var(--line)]">
                            @if ($project->coverUrl())
                                <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }} screenshot" loading="lazy" class="size-full object-cover object-left-top transition-transform duration-700 ease-[var(--ease-out-soft)] group-hover:scale-[1.03]">
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col px-3.5 pt-5 pb-4">
                            <h3 class="text-xl font-semibold tracking-tight">{{ $project->title }}</h3>
                            <p class="mt-2 leading-relaxed text-[var(--ink-2)]">{{ $project->summary }}</p>
                            @if ($project->stackItems())
                                <p class="mt-auto pt-4 text-sm text-[var(--ink-3)]">{{ implode(' · ', array_slice($project->stackItems(), 0, 5)) }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </x-carousel>
        @endif
    </section>

    {{-- Experience --}}
    <section id="experience" class="mx-auto max-w-5xl px-5 pt-28 sm:px-8 sm:pt-36">
        <h2 class="font-display text-3xl font-semibold tracking-tight sm:text-5xl" data-reveal>Experience</h2>
        <ol class="mt-10 divide-y divide-[var(--line)] border-y border-[var(--line)]">
            @foreach ($profile['experience'] as $job)
                <li class="grid gap-3 py-8 md:grid-cols-[14rem_1fr] md:gap-10" data-reveal>
                    <div>
                        <p class="font-semibold">{{ $job['company'] }}</p>
                        <p class="mt-1 text-sm text-[var(--ink-3)]">{{ $job['period'] }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold tracking-tight">{{ $job['role'] }}</h3>
                        <p class="text-sm text-[var(--ink-3)]">{{ $job['context'] }}</p>
                        <ul class="mt-4 space-y-2.5 leading-relaxed text-[var(--ink-2)]">
                            @foreach ($job['points'] as $point)
                                <li class="relative pl-5 before:absolute before:top-[0.7em] before:left-0 before:size-1.5 before:rounded-full before:bg-[var(--ink-3)]">{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Skills & education --}}
    <section class="mx-auto grid max-w-5xl gap-5 px-5 pt-28 sm:px-8 sm:pt-36 lg:grid-cols-[1.4fr_1fr]">
        <div class="glass rounded-3xl p-7 sm:p-9" data-reveal>
            <h2 class="text-2xl font-semibold tracking-tight">What I work with</h2>
            <dl class="mt-6 space-y-5">
                @foreach ($profile['skills'] as $area => $list)
                    <div>
                        <dt class="text-sm font-semibold">{{ $area }}</dt>
                        <dd class="mt-1 leading-relaxed text-[var(--ink-2)]">{{ $list }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
        <div class="glass rounded-3xl p-7 sm:p-9" data-reveal>
            <h2 class="text-2xl font-semibold tracking-tight">Education</h2>
            <ul class="mt-6 space-y-5">
                @foreach ($profile['education'] as $item)
                    <li>
                        <p class="font-semibold leading-snug">{{ $item['degree'] }}</p>
                        <p class="mt-1 text-sm text-[var(--ink-2)]">{{ $item['school'] }}</p>
                        <p class="text-sm text-[var(--ink-3)]">{{ $item['period'] }}</p>
                    </li>
                @endforeach
            </ul>
            <h3 class="mt-8 text-sm font-semibold">Languages</h3>
            <p class="mt-1 text-[var(--ink-2)]">{{ $profile['languages'] }}</p>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="mx-auto max-w-5xl px-5 pt-28 pb-16 sm:px-8 sm:pt-36">
        <div class="glass rounded-[32px] px-7 py-14 text-center sm:px-12 sm:py-20" data-reveal>
            <h2 class="font-display text-4xl font-semibold tracking-tight sm:text-6xl">Let's talk.</h2>
            <p class="mx-auto mt-4 max-w-md text-lg text-[var(--ink-2)]">Open to solutions engineering and customer-facing technical roles, remote or hybrid.</p>
            <a href="mailto:{{ $profile['email'] }}" class="mt-8 inline-block text-xl font-medium break-all text-[var(--accent)] hover:underline sm:text-2xl">{{ $profile['email'] }}</a>
            <div class="mt-8 flex justify-center gap-6 text-[15px] text-[var(--ink-2)]">
                <a href="{{ $profile['linkedin'] }}" class="hover:text-[var(--ink)]" rel="me">LinkedIn</a>
                <a href="{{ $profile['github'] }}" class="hover:text-[var(--ink)]" rel="me">GitHub</a>
                <a href="{{ $profile['cv'] }}" class="hover:text-[var(--ink)]" download>Download CV</a>
            </div>
        </div>
    </section>
</x-layout>
