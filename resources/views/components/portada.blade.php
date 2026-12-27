@props(['libro'])

{{-- The title and author sit behind the image, so they show when there is no cover or it fails to load. --}}
<div {{ $attributes->class('relative aspect-[2/3] overflow-hidden bg-secondary border border-border') }}
     style="container-type: inline-size;">
    <div data-portada-texto aria-hidden="true"
         class="absolute inset-0 flex flex-col justify-between text-center font-serif text-foreground"
         style="padding: 10cqw 8cqw;">
        <p class="font-bold line-clamp-5" style="font-size: 12cqw; line-height: 1.15;">{{ $libro->titulo }}</p>
        <div>
            <div class="mx-auto mb-1 h-px w-1/3 bg-accent"></div>
            <p class="line-clamp-2 text-muted-foreground" style="font-size: 9cqw; line-height: 1.2;">{{ $libro->autor?->nombre }}</p>
        </div>
    </div>
    @if ($libro->portada)
        <img src="{{ $libro->portada }}" alt="{{ $libro->titulo }}" loading="lazy" onerror="this.remove()"
             class="absolute inset-0 w-full h-full object-cover">
    @endif
</div>
