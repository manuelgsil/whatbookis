@props([
    'libro',
    'showAutor' => false,
])

<a href="{{ route('libros.show', $libro) }}"
   class="bg-card border border-border rounded-2xl overflow-hidden hover:border-primary/40 transition-colors group block">

    <x-portada :libro="$libro" class="border-0" />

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
