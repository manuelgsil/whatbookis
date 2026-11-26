<div class="max-w-4xl mx-auto px-4 py-10 space-y-10">

    {{-- Cabecera del autor --}}
    <div class="space-y-4">
        <a href="{{ route('juego') }}"
           class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-foreground transition-colors">
            ← volver al juego
        </a>

        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-muted-foreground mb-1">Autor</p>
                <h1 class="text-3xl font-bold text-foreground font-serif">{{ $autor->nombre }}</h1>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-sm text-muted-foreground">
                    @if ($autor->nacionalidad)
                        <span>{{ $autor->nacionalidad }}</span>
                    @endif
                    @if ($autor->nacimiento)
                        <span class="text-border">·</span>
                        <span>{{ $autor->nacimiento }}–{{ $autor->fallecimiento ?? 'presente' }}</span>
                    @endif
                </div>
            </div>

            @if ($autor->movimientoLiterario)
                <a href="{{ route('movimientos.show', $autor->movimientoLiterario) }}"
                   class="flex-shrink-0 inline-flex flex-col items-center text-center bg-primary/10 hover:bg-primary/20 border border-primary/20 rounded-2xl px-5 py-3 transition-colors group">
                    <p class="text-[10px] uppercase tracking-widest text-muted-foreground font-semibold">Movimiento</p>
                    <p class="text-sm font-bold text-primary mt-0.5 group-hover:underline">{{ $autor->movimientoLiterario->nombre }}</p>
                    <p class="text-xs text-muted-foreground">{{ $autor->movimientoLiterario->periodo }}</p>
                </a>
            @endif
        </div>

        @if ($autor->biografia_corta)
            <p class="text-base text-foreground/80 leading-relaxed max-w-2xl">{{ $autor->biografia_corta }}</p>
        @endif
    </div>

    {{-- Libros en el catálogo --}}
    @if ($libros->isNotEmpty())
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-foreground font-serif">
                    Libros en el catálogo
                    <span class="text-sm font-normal text-muted-foreground ml-2">{{ $libros->count() }}</span>
                </h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($libros as $libro)
                    <x-libro-card :libro="$libro" />
                @endforeach
            </div>
        </div>
    @endif

    {{-- Contemporáneos del mismo movimiento --}}
    @if ($contemporaneos->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-foreground font-serif">Contemporáneos</h2>
            <p class="text-sm text-muted-foreground -mt-2">
                Otros autores del
                @if ($autor->movimientoLiterario)
                    <a href="{{ route('movimientos.show', $autor->movimientoLiterario) }}"
                       class="text-primary underline underline-offset-2 hover:no-underline">{{ $autor->movimientoLiterario->nombre }}</a>
                @endif
                en el catálogo
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach ($contemporaneos as $contemporaneo)
                    <a href="{{ route('autores.show', $contemporaneo) }}"
                       class="inline-flex items-center gap-2 bg-card border border-border hover:border-primary/40 rounded-xl px-4 py-2.5 transition-colors group">
                        <div>
                            <p class="text-sm font-medium text-foreground group-hover:text-primary transition-colors">{{ $contemporaneo->nombre }}</p>
                            @if ($contemporaneo->nacionalidad)
                                <p class="text-[10px] text-muted-foreground">{{ $contemporaneo->nacionalidad }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
