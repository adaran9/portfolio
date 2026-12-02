<x-admin title="Proiecte">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-semibold tracking-tight">Proiecte</h1>
        <a href="{{ route('admin.projects.create') }}" class="rounded-full bg-[var(--ink)] px-5 py-2.5 text-sm font-medium text-[var(--bg)]">Proiect nou</a>
    </div>

    <ul class="mt-8 space-y-3">
        @forelse ($projects as $project)
            <li class="glass flex items-center gap-4 rounded-2xl p-3">
                <div class="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-[var(--line)]">
                    @if ($project->coverUrl())
                        <img src="{{ $project->coverUrl() }}" alt="" class="size-full object-cover object-top">
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-medium">{{ $project->title }}</p>
                    <p class="text-sm text-[var(--ink-3)]">
                        {{ $project->is_published ? 'Publicat' : 'Ciornă' }} · {{ count($project->images ?? []) }} poze · ordine {{ $project->sort_order }}
                    </p>
                </div>
                <a href="{{ route('projects.show', $project) }}" class="text-sm text-[var(--ink-2)] hover:text-[var(--ink)]">Vezi</a>
                <a href="{{ route('admin.projects.edit', $project) }}" class="text-sm font-medium text-[var(--accent)]">Editează</a>
            </li>
        @empty
            <li class="text-[var(--ink-2)]">Niciun proiect încă.</li>
        @endforelse
    </ul>
</x-admin>
