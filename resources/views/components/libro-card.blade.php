@props([
    'libro',
    'showAutor' => false,
])

<a href="{{ route('libros.show', $libro) }}"
   class="bg-card border border-border rounded-2xl overflow-hidden hover:border-primary/40 transition-colors group block">

    @if ($libro->portada_url)
        <div class="aspect-[2/3] overflow-hidden bg-muted">
            <img src="{{ $libro->portada_url }}"
                 alt="{{ $libro->titulo }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        </div>
    @else
        <div class="aspect-[2/3] bg-muted flex items-center justify-center">
            <span class="font-serif text-4xl text-muted-foreground/20">&sect;</span>
        </div>
    @endif

    <div class="p-3">
        <p class="text-xs font-semibold text-foreground leading-snug line-clamp-2">{{ $libro->titulo }}</p>

        @if ($libro->titulo_es && $libro->titulo_es !== $libro->titulo)
            <p class="text-[10px] text-muted-foreground italic mt-0.5 line-clamp-1">{{ $libro->titulo_es }}</p>
        @endif

        @if ($showAutor && $libro->autor)
            <a href="{{ route('autores.show', $libro->autor) }}"
               class="text-[10px] text-primary hover:underline underline-offset-1 mt-0.5 block line-clamp-1"
               @click.stop>
                {{ $libro->autor->nombre }}
            </a>
        @endif

        @if ($libro->anio_publicacion)
            <p class="text-[10px] text-muted-foreground mt-1">{{ $libro->anio_publicacion }}</p>
        @endif
    </div>
</a>
