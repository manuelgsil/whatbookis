<div class="max-w-6xl mx-auto px-4 py-10 space-y-8">

    {{-- Cabecera --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-foreground font-serif">Catálogo</h1>
            <p class="text-sm text-muted-foreground mt-1">{{ $libros->total() }} libros disponibles</p>
        </div>
        <a href="{{ route('juego') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 bg-primary text-primary-foreground text-sm font-semibold px-4 py-2 rounded-xl hover:bg-primary/90 transition-colors shadow-md shadow-primary/20">
            Jugar →
        </a>
    </div>

    {{-- Filtros --}}
    <div class="bg-card border border-border rounded-2xl p-4 space-y-4">

        {{-- Búsqueda --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="busqueda"
                   type="text"
                   placeholder="Buscar por título o autor…"
                   class="w-full bg-background border border-input rounded-xl pl-9 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring"/>
        </div>

        {{-- Filtros en fila --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <div>
                <label class="text-[10px] uppercase tracking-widest text-muted-foreground font-semibold block mb-1">Movimiento</label>
                <select wire:model.live="filtroMovimiento"
                        class="w-full bg-background border border-input rounded-xl px-3 py-2 text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Todos</option>
                    @foreach ($movimientos as $mov)
                        <option value="{{ $mov->id }}">{{ $mov->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-widest text-muted-foreground font-semibold block mb-1">Época</label>
                <select wire:model.live="filtroSiglo"
                        class="w-full bg-background border border-input rounded-xl px-3 py-2 text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Todos los siglos</option>
                    @foreach ($siglos as $siglo)
                        <option value="{{ $siglo }}">Siglo {{ roman($siglo) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[10px] uppercase tracking-widest text-muted-foreground font-semibold block mb-1">Género</label>
                <select wire:model.live="filtroTema"
                        class="w-full bg-background border border-input rounded-xl px-3 py-2 text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Todos</option>
                    @foreach ($temas as $tema)
                        <option value="{{ $tema->id }}">{{ $tema->nombre }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        {{-- Limpiar filtros --}}
        @if ($busqueda || $filtroMovimiento || $filtroSiglo || $filtroTema)
            <button wire:click="$set('busqueda', ''); $set('filtroMovimiento', ''); $set('filtroSiglo', ''); $set('filtroTema', '')"
                    class="text-xs text-muted-foreground hover:text-foreground underline underline-offset-2 transition-colors">
                Limpiar filtros
            </button>
        @endif
    </div>

    {{-- Grid de libros --}}
    @if ($libros->isEmpty())
        <div class="text-center py-20 text-muted-foreground">
            <p class="text-4xl mb-3">🔍</p>
            <p class="font-medium">Sin resultados</p>
            <p class="text-sm mt-1">Prueba con otros filtros</p>
        </div>
    @else
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-4" wire:loading.class="opacity-60">
            @foreach ($libros as $libro)
                <a href="{{ route('libros.show', $libro) }}" class="group">
                    @if ($libro->portada_url)
                        <img src="{{ $libro->portada_url }}"
                             alt="{{ $libro->titulo }}"
                             class="w-full aspect-[2/3] object-cover rounded-xl shadow-sm group-hover:shadow-lg group-hover:scale-105 transition-all duration-200">
                    @else
                        <div class="w-full aspect-[2/3] bg-card border border-border rounded-xl flex items-center justify-center group-hover:border-primary/40 transition-colors">
                            <span class="text-3xl opacity-20">📖</span>
                        </div>
                    @endif
                    <div class="mt-2 space-y-0.5">
                        <p class="text-xs font-medium text-foreground line-clamp-2 leading-snug group-hover:text-primary transition-colors">
                            {{ $libro->titulo }}
                        </p>
                        @if ($libro->autor)
                            <p class="text-[10px] text-muted-foreground line-clamp-1">{{ $libro->autor->nombre }}</p>
                        @endif
                        @if ($libro->anio_publicacion)
                            <p class="text-[10px] text-muted-foreground">{{ $libro->anio_publicacion }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="mt-6">
            {{ $libros->links() }}
        </div>
    @endif

</div>
