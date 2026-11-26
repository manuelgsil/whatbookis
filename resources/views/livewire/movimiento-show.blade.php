<div class="max-w-4xl mx-auto px-4 py-10 space-y-10">

    {{-- Cabecera --}}
    <div class="space-y-4">
        <a href="{{ route('juego') }}"
           class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-foreground transition-colors">
            ← volver al juego
        </a>

        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-muted-foreground mb-1">Movimiento literario</p>
            <h1 class="text-3xl font-bold text-foreground font-serif">{{ $movimiento->nombre }}</h1>
            @if ($movimiento->periodo)
                <p class="text-sm text-muted-foreground mt-1">{{ $movimiento->periodo }}</p>
            @endif
        </div>

        @if ($movimiento->descripcion)
            <p class="text-base text-foreground/80 leading-relaxed max-w-2xl">{{ $movimiento->descripcion }}</p>
        @endif

        @if ($movimiento->contexto_historico)
            <div x-data="{ expanded: false }" class="border-l-2 border-primary/30 pl-4">
                <button @click="expanded = !expanded"
                        class="text-sm font-medium text-primary hover:underline underline-offset-2 flex items-center gap-1">
                    <span x-show="!expanded">Contexto histórico ↓</span>
                    <span x-show="expanded" x-cloak>Ocultar ↑</span>
                </button>
                <p x-show="expanded" x-cloak
                   class="text-sm text-foreground/70 leading-relaxed mt-2">{{ $movimiento->contexto_historico }}</p>
            </div>
        @endif
    </div>

    {{-- Autores --}}
    @if ($autores->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-foreground font-serif">
                Autores en el catálogo
                <span class="text-sm font-normal text-muted-foreground ml-2">{{ $autores->count() }}</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($autores as $autor)
                    <a href="{{ route('autores.show', $autor) }}"
                       class="flex items-center justify-between bg-card border border-border hover:border-primary/40 rounded-2xl px-4 py-3 transition-colors group">
                        <div>
                            <p class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">{{ $autor->nombre }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">
                                {{ $autor->nacionalidad }}
                                @if ($autor->nacimiento)
                                    · {{ $autor->nacimiento }}–{{ $autor->fallecimiento ?? '?' }}
                                @endif
                            </p>
                        </div>
                        <span class="text-xs text-muted-foreground bg-muted rounded-full px-2.5 py-1 flex-shrink-0">
                            {{ $autor->libros_count }} {{ Str::plural('libro', $autor->libros_count) }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Libros del movimiento --}}
    @if ($libros->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-foreground font-serif">
                Libros en el catálogo
                <span class="text-sm font-normal text-muted-foreground ml-2">{{ $libros->count() }}</span>
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($libros as $libro)
                    <x-libro-card :libro="$libro" :showAutor="true" />
                @endforeach
            </div>
        </div>
    @endif

</div>
