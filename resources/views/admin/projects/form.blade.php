@php($field = 'mt-1.5 w-full rounded-xl border border-[var(--line)] bg-[var(--bg)]/60 px-3.5 py-2.5')
<x-admin :title="$project->exists ? 'Editează' : 'Proiect nou'">
    <h1 class="text-3xl font-semibold tracking-tight">{{ $project->exists ? $project->title : 'Proiect nou' }}</h1>

    @if ($errors->any())
        <ul class="mt-6 space-y-1 rounded-2xl bg-red-500/10 px-5 py-4 text-sm text-red-700 dark:text-red-300">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          class="glass mt-8 space-y-6 rounded-3xl p-6 sm:p-8">
        @csrf
        @if ($project->exists) @method('PUT') @endif

        <label class="block">
            <span class="text-sm font-medium">Titlu</span>
            <input name="title" value="{{ old('title', $project->title) }}" required maxlength="120" class="{{ $field }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium">Slug (URL)</span>
            <input name="slug" value="{{ old('slug', $project->slug) }}" placeholder="se generează din titlu" class="{{ $field }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium">Rezumat pentru card</span>
            <textarea name="summary" rows="3" required maxlength="300" class="{{ $field }}">{{ old('summary', $project->summary) }}</textarea>
        </label>

        <label class="block">
            <span class="text-sm font-medium">Descriere completă</span>
            <span class="block text-xs text-[var(--ink-3)]">Markdown: ## Titlu, - listă, **bold**, [link](https://…)</span>
            <textarea name="description" rows="14" class="{{ $field }} font-mono text-sm">{{ old('description', $project->description) }}</textarea>
        </label>

        <label class="block">
            <span class="text-sm font-medium">Stack</span>
            <span class="block text-xs text-[var(--ink-3)]">Separat prin virgulă: Laravel 13, Vue 3, Tailwind</span>
            <input name="stack" value="{{ old('stack', $project->stack) }}" class="{{ $field }}">
        </label>

        <div class="grid gap-6 sm:grid-cols-2">
            <label class="block">
                <span class="text-sm font-medium">Link GitHub</span>
                <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/…" class="{{ $field }}">
            </label>
            <label class="block">
                <span class="text-sm font-medium">Link live (opțional)</span>
                <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://…" class="{{ $field }}">
            </label>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <label class="block">
                <span class="text-sm font-medium">Ordine (mic = primul)</span>
                <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="{{ $field }}">
            </label>
            <label class="flex items-center gap-2 self-end pb-3 text-sm">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))> Publicat
            </label>
        </div>

        @if ($project->images)
            <fieldset>
                <legend class="text-sm font-medium">Poze existente</legend>
                <p class="text-xs text-[var(--ink-3)]">Alege coperta, bifează ce vrei să ștergi.</p>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach ($project->images as $index => $path)
                        <div class="overflow-hidden rounded-xl border border-[var(--line)]">
                            <img src="{{ $project->imageUrls()[$index] }}" alt="" class="aspect-[16/10] w-full object-cover object-top">
                            <div class="space-y-1 p-2 text-xs">
                                <label class="flex items-center gap-1.5"><input type="radio" name="cover" value="{{ $path }}" @checked($index === 0)> Copertă</label>
                                <label class="flex items-center gap-1.5"><input type="checkbox" name="remove_images[]" value="{{ $path }}"> Șterge</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </fieldset>
        @endif

        <label class="block">
            <span class="text-sm font-medium">Adaugă poze</span>
            <span class="block text-xs text-[var(--ink-3)]">JPG, PNG, WebP sau AVIF, max 8 MB fiecare. Poți selecta mai multe deodată.</span>
            <input type="file" name="new_images[]" multiple accept="image/jpeg,image/png,image/webp,image/avif" class="mt-2 block w-full text-sm">
        </label>

        <div class="flex items-center justify-between gap-4 pt-2">
            <button class="rounded-full bg-[var(--ink)] px-6 py-3 font-medium text-[var(--bg)]">Salvează</button>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-[var(--ink-2)]">Renunță</a>
        </div>
    </form>

    @if ($project->exists)
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="mt-6 text-right"
              onsubmit="return confirm('Ștergi definitiv proiectul și pozele lui?')">
            @csrf @method('DELETE')
            <button class="text-sm text-red-600">Șterge proiectul</button>
        </form>
    @endif
</x-admin>
