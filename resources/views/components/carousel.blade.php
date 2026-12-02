{{-- Horizontal scroll-snap carousel. Items per view: 1 on phones (with a peek), $sm from 640px, $lg from 1024px. --}}
@props(['label', 'sm' => 2, 'lg' => 2])
<div data-carousel {{ $attributes->class('relative') }} role="region" aria-roledescription="carousel" aria-label="{{ $label }}">
    @isset($heading)
        <div class="flex items-end justify-between gap-4">
            <div class="min-w-0">{{ $heading }}</div>
            <div class="flex shrink-0 gap-2" data-carousel-controls>
                <button type="button" data-carousel-prev aria-label="Previous" class="glass grid size-11 place-items-center rounded-full transition-[transform,opacity] active:scale-[0.94] disabled:opacity-35">
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5"/></svg>
                </button>
                <button type="button" data-carousel-next aria-label="Next" class="glass grid size-11 place-items-center rounded-full transition-[transform,opacity] active:scale-[0.94] disabled:opacity-35">
                    <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 4.5 13 10l-5.5 5.5"/></svg>
                </button>
            </div>
        </div>
    @endisset
    <div data-carousel-track class="carousel-track" style="--sm: {{ $sm }}; --lg: {{ $lg }}">
        {{ $slot }}
    </div>
</div>
