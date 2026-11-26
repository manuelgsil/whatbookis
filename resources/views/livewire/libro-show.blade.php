<div class="max-w-4xl mx-auto px-4 py-10 space-y-10">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-muted-foreground">
        <a href="{{ route('catalogo') }}" class="hover:text-foreground transition-colors">Catálogo</a>
        <span>›</span>
        @if ($movimiento)
            <a href="{{ route('movimientos.show', $movimiento) }}" class="hover:text-foreground transition-colors">{{ $movimiento->nombre }}</a>
            <span>›</span>
        @endif
        <span class="text-foreground truncate max-w-xs">{{ $libro->titulo }}</span>
    </div>

    {{-- Hero del libro --}}
    <div class="flex flex-col sm:flex-row gap-8">

        {{-- Portada --}}
        <div class="flex-shrink-0 mx-auto sm:mx-0">
            @if ($libro->portada_url)
                <img src="{{ $libro->portada_url }}"
                     alt="{{ $libro->titulo }}"
                     class="w-40 sm:w-48 rounded-2xl shadow-xl">
            @else
                <div class="w-40 sm:w-48 aspect-[2/3] bg-muted rounded-2xl flex items-center justify-center shadow-xl">
                    <span class="text-6xl opacity-20">📖</span>
                </div>
            @endif
        </div>

        {{-- Info principal --}}
        <div class="flex-1 space-y-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-foreground font-serif leading-tight">{{ $libro->titulo }}</h1>
                @if ($libro->titulo_es && $libro->titulo_es !== $libro->titulo)
                    <p class="text-sm text-muted-foreground italic mt-1">{{ $libro->titulo_es }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted-foreground">
                @if ($libro->autor)
                    <a href="{{ route('autores.show', $libro->autor) }}"
                       class="font-medium text-foreground hover:text-primary transition-colors">
                        {{ $libro->autor->nombre }}
                    </a>
                @endif
                @if ($libro->anio_publicacion)
                    <span>{{ $libro->anio_publicacion }}</span>
                @endif
                <span class="uppercase text-xs">{{ $libro->idioma_original ?? 'en' }}</span>
            </div>

            @if ($movimiento)
                <a href="{{ route('movimientos.show', $movimiento) }}"
                   class="inline-flex items-center gap-2 bg-primary/10 hover:bg-primary/20 border border-primary/20 text-primary rounded-xl px-3 py-1.5 text-sm font-medium transition-colors">
                    {{ $movimiento->nombre }}
                    @if ($movimiento->periodo)
                        <span class="text-xs text-muted-foreground font-normal">{{ $movimiento->periodo }}</span>
                    @endif
                </a>
            @endif

            @if ($libro->temas->isNotEmpty())
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($libro->temas->take(8) as $tema)
                        <span class="text-xs bg-muted text-muted-foreground px-2.5 py-1 rounded-full">
                            {{ $tema->nombre_es ?? $tema->nombre }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- CTA Jugar --}}
            <a href="{{ route('juego', ['libro' => $libro->id]) }}"
               class="inline-flex items-center gap-2 bg-primary text-primary-foreground font-semibold px-5 py-2.5 rounded-xl hover:bg-primary/90 active:scale-95 transition-all shadow-md shadow-primary/20">
                Jugar con este libro →
            </a>
        </div>
    </div>

    {{-- Sinopsis --}}
    @if ($libro->sinopsis)
        <div class="space-y-2" x-data="{ expanded: false }">
            <h2 class="text-sm font-semibold uppercase tracking-widest text-muted-foreground">Sinopsis</h2>
            <div class="bg-card border border-border rounded-2xl p-5">
                <p class="text-sm text-foreground leading-relaxed">
                    <span x-show="!expanded">{{ Str::limit($libro->sinopsis, 300) }}</span>
                    <span x-show="expanded" x-cloak>{{ $libro->sinopsis }}</span>
                </p>
                @if (strlen($libro->sinopsis) > 300)
                    <button @click="expanded = !expanded"
                            class="text-xs text-primary underline underline-offset-2 mt-2 block">
                        <span x-show="!expanded">leer más ↓</span>
                        <span x-show="expanded" x-cloak>leer menos ↑</span>
                    </button>
                @endif
            </div>
        </div>
    @endif

    {{-- Primer párrafo --}}
    @if ($libro->primer_parrafo)
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold uppercase tracking-widest text-muted-foreground">Primer párrafo</h2>
                @if ($libro->primer_parrafo_es)
                    <button wire:click="toggleTraduccion"
                            class="text-xs text-primary underline underline-offset-2">
                        {{ $mostrarTraduccion ? 'original' : 'traducir' }}
                    </button>
                @endif
            </div>
            <div class="bg-card border border-border rounded-2xl p-5 border-l-4 border-l-primary/40">
                @php $texto = $mostrarTraduccion && $libro->primer_parrafo_es ? $libro->primer_parrafo_es : $libro->primer_parrafo; @endphp
                <p class="text-sm text-foreground leading-relaxed italic">"{{ $texto }}"</p>
            </div>
        </div>
    @endif

    {{-- Autor ampliado --}}
    @if ($libro->autor && $libro->autor->biografia_corta)
        <div class="space-y-2">
            <h2 class="text-sm font-semibold uppercase tracking-widest text-muted-foreground">Sobre el autor</h2>
            <div class="bg-card border border-border rounded-2xl p-5 flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <a href="{{ route('autores.show', $libro->autor) }}"
                       class="text-base font-bold text-foreground hover:text-primary transition-colors">
                        {{ $libro->autor->nombre }}
                    </a>
                    <p class="text-xs text-muted-foreground mt-0.5">
                        {{ $libro->autor->nacionalidad }}
                        @if ($libro->autor->nacimiento)
                            · {{ $libro->autor->nacimiento }}–{{ $libro->autor->fallecimiento ?? '?' }}
                        @endif
                    </p>
                    <p class="text-sm text-foreground/80 leading-relaxed mt-2">{{ $libro->autor->biografia_corta }}</p>
                </div>
                <a href="{{ route('autores.show', $libro->autor) }}"
                   class="self-start flex-shrink-0 text-xs text-primary border border-primary/30 rounded-lg px-3 py-1.5 hover:bg-primary/10 transition-colors">
                    Ver todos sus libros →
                </a>
            </div>
        </div>
    @endif

    {{-- Libros relacionados --}}
    @if ($relacionados->isNotEmpty())
        <div class="space-y-4">
            <h2 class="text-sm font-semibold uppercase tracking-widest text-muted-foreground">
                Del mismo {{ $movimiento ? 'movimiento' : 'autor' }}
            </h2>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
                @foreach ($relacionados as $rel)
                    <a href="{{ route('libros.show', $rel) }}" class="group text-center">
                        @if ($rel->portada_url)
                            <img src="{{ $rel->portada_url }}"
                                 alt="{{ $rel->titulo }}"
                                 class="w-full aspect-[2/3] object-cover rounded-xl shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-200">
                        @else
                            <div class="w-full aspect-[2/3] bg-muted rounded-xl flex items-center justify-center">
                                <span class="text-2xl opacity-20">📖</span>
                            </div>
                        @endif
                        <p class="text-[10px] text-muted-foreground mt-1.5 line-clamp-2 leading-snug group-hover:text-foreground transition-colors">
                            {{ $rel->titulo }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
