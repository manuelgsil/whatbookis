<div class="space-y-5">

    {{-- Top bar --}}
    <div class="flex justify-between items-center">
        <button wire:click="volver" class="text-sm text-muted-foreground hover:text-foreground flex items-center gap-1.5 transition-colors">
            <span class="leading-none">&larr;</span>
            <span class="tracking-wide">volver</span>
        </button>
        <span class="text-sm text-muted-foreground font-medium tracking-wide">
            @if ($filtroTipo !== 'libre')
                {{ \App\Models\Tema::CATEGORIAS[$filtroValor] ?? 'Siglo ' . $filtroValor }}
                <span class="mx-1 opacity-40">·</span>
            @endif
            <span class="font-serif text-base text-foreground">{{ $aciertos }}</span><span class="opacity-40">/</span><span class="font-serif text-base text-foreground">{{ \App\Livewire\Juego::MAX_ACIERTOS }}</span>
        </span>
    </div>

    {{-- Vidas — barras verticales editoriales --}}
    <div class="flex items-end gap-1 h-7">
        @for ($i = 0; $i < 10; $i++)
            <span class="block w-2 rounded-sm transition-all duration-300
                         {{ $i < $vidas
                             ? 'h-full bg-primary'
                             : 'h-3 bg-muted-foreground/30' }}"></span>
        @endfor
        <span class="ml-2 text-sm text-muted-foreground tracking-wide self-center">
            {{ $vidas }} {{ $vidas === 1 ? 'vida' : 'vidas' }}
        </span>
    </div>

    @if (! $libro)
        <p class="text-center py-20 text-muted-foreground font-serif text-lg italic">
            Sin libros disponibles para este filtro.
        </p>
    @else

    {{-- Párrafo --}}
    <div class="relative bg-card border-l-4 border-l-accent border border-border rounded-lg px-6 pt-6 pb-5 shadow-sm"
         x-data="{ expanded: false }">

        {{-- Barra superior: idioma + traducir --}}
        <div class="flex justify-between items-center mb-4">
            <span class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                {{ strtoupper($libro->idioma_original ?? 'en') }}
            </span>
            @if ($libro->primer_parrafo_es)
                <button wire:click="toggleTraduccion"
                        class="text-sm text-accent hover:text-accent/80 underline underline-offset-2 transition-colors">
                    {{ $mostrarTraduccion ? 'original' : 'traducir' }}
                </button>
            @endif
        </div>

        @php $texto = $mostrarTraduccion && $libro->primer_parrafo_es ? $libro->primer_parrafo_es : $libro->primer_parrafo; @endphp

        <div class="text-base sm:text-lg leading-relaxed text-foreground">
            <span x-show="!expanded">{{ Str::limit($texto, 400) }}</span>
            <span x-show="expanded" x-cloak>{{ $texto }}</span>
        </div>

        @if (strlen($texto ?? '') > 400)
            <button @click="expanded = !expanded"
                    class="mt-3 text-sm text-muted-foreground hover:text-foreground underline underline-offset-2 transition-colors">
                <span x-show="!expanded">leer más &darr;</span>
                <span x-show="expanded" x-cloak>leer menos &uarr;</span>
            </button>
        @endif
    </div>

    {{-- Pistas --}}
    <div class="grid grid-cols-3 gap-3">
        @foreach ($pistas as $i => $pista)
            @if ($pista['contenido'])
                <div class="bg-card border border-border rounded-lg p-4 text-center shadow-sm min-h-[90px] flex flex-col justify-center">
                    @if ($pistasDesbloqueadas[$i])
                        <p class="text-xs font-semibold uppercase tracking-widest text-accent mb-2">{{ $pista['etiqueta'] }}</p>
                        <p class="text-sm text-foreground leading-snug animate-fade-in">{{ $pista['contenido'] }}</p>
                    @else
                        <button wire:click="desbloquearPista({{ $i }})"
                                class="w-full flex flex-col items-center gap-2 text-muted-foreground hover:text-foreground transition-colors group">
                            <svg class="w-6 h-6 text-muted-foreground group-hover:text-accent transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="5" y="11" width="14" height="10" rx="2"/>
                                <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke-linecap="round"/>
                            </svg>
                            <span class="text-xs font-medium tracking-wide">{{ $pista['etiqueta'] }}</span>
                            <span class="text-xs text-muted-foreground/70 group-hover:text-accent transition-colors">desbloquear</span>
                        </button>
                    @endif
                </div>
            @endif
        @endforeach
    </div>

    {{-- Formulario / feedback --}}
    @if ($estado === 'jugando' && ! $seMaRindio)

        <form wire:submit="adivinar" class="space-y-3">
            <input wire:model="respuesta" type="text"
                   placeholder="¿Cuál es el título?"
                   autocomplete="off"
                   class="w-full bg-background border border-border rounded-lg px-5 py-4
                          text-lg text-foreground placeholder:text-muted-foreground
                          focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent/60 transition-all"/>
            <button type="submit"
                    class="w-full bg-primary text-primary-foreground font-serif text-xl font-bold
                           py-4 rounded-lg active:scale-[0.98] transition-all hover:bg-primary/90 shadow-md shadow-primary/20 tracking-wide">
                Comprobar
            </button>
        </form>

        <button wire:click="rendirse"
                class="w-full text-sm text-muted-foreground hover:text-foreground border border-border hover:border-border/80 rounded-lg py-3 transition-colors tracking-wide">
            Rendirse <span class="text-muted-foreground/60 ml-1 text-xs">(−1 vida)</span>
        </button>

    @elseif ($estado === 'contexto')

        {{-- Resultado --}}
        @if ($seMaRindio)
            <div class="bg-card border border-border rounded-lg px-5 py-4 animate-fade-in">
                <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground">Era</p>
                <p class="font-serif text-2xl font-bold text-foreground mt-1 leading-snug">{{ $libro->titulo }}</p>
            </div>
        @else
            <div class="bg-card border border-accent/30 rounded-lg px-5 py-4 animate-fade-in"
                 style="background: linear-gradient(to right, hsl(var(--accent) / 0.05), transparent);">
                <p class="font-serif text-xl font-bold text-foreground">
                    <span class="text-accent mr-2">&check;</span>Correcto
                </p>
                <p class="text-sm text-muted-foreground mt-0.5 pl-6">{{ $libro->titulo }}</p>
            </div>
        @endif

        {{-- Tarjeta de contexto --}}
        @php $movimiento = $libro->movimientoLiterario ?? $libro->autor?->movimientoLiterario; @endphp
        <div class="bg-card border border-border rounded-lg overflow-hidden shadow-sm animate-fade-in">

            <div class="md:grid md:grid-cols-[auto_1fr] md:gap-0">

                {{-- Columna izquierda: portada desktop --}}
                @if ($libro->portada_url)
                    <div class="hidden md:flex md:flex-col md:items-center md:p-6 md:border-r md:border-border" style="background: hsl(var(--muted) / 0.3);">
                        <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" class="w-40 rounded shadow-lg">
                        @if ($movimiento)
                            <div class="mt-4 text-center">
                                <p class="text-[10px] uppercase tracking-[0.15em] text-muted-foreground font-semibold">Movimiento</p>
                                <p class="font-serif text-sm font-bold text-foreground mt-0.5">{{ $movimiento->nombre }}</p>
                                <p class="text-xs text-muted-foreground">{{ $movimiento->periodo }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Contenido --}}
                <div class="divide-y divide-border">

                    {{-- Portada + título --}}
                    <div class="flex gap-4 p-4 md:p-5">
                        @if ($libro->portada_url)
                            <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}"
                                 class="w-16 h-24 object-cover rounded shadow-md flex-shrink-0 md:hidden">
                        @endif
                        <div class="flex-1 min-w-0">
                            <h3 class="font-serif font-bold text-foreground text-xl md:text-2xl leading-snug">{{ $libro->titulo }}</h3>
                            @if ($libro->titulo_es && $libro->titulo_es !== $libro->titulo)
                                <p class="text-xs text-muted-foreground mt-0.5 italic">{{ $libro->titulo_es }}</p>
                            @endif
                            <p class="text-xs text-muted-foreground mt-1 tracking-wide">
                                @if ($libro->anio_publicacion){{ $libro->anio_publicacion }} &middot; @endif
                                {{ strtoupper($libro->idioma_original ?? 'EN') }}
                            </p>
                            @if ($libro->temas->isNotEmpty())
                                <div class="flex flex-wrap gap-1 mt-2">
                                    @foreach ($libro->temas->take(4) as $tema)
                                        <span class="text-[10px] border border-primary/20 text-primary/80 bg-primary/5 px-2 py-0.5 rounded-full font-medium tracking-wide">
                                            {{ $tema->nombre_es ?? $tema->nombre }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Sinopsis --}}
                    @if ($libro->sinopsis)
                        <div class="px-4 py-3 md:px-5" x-data="{ expanded: false }">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground mb-1.5">Sinopsis</p>
                            <p class="text-sm text-foreground/90 leading-relaxed">
                                <span x-show="!expanded">{{ Str::limit($libro->sinopsis, 200) }}</span>
                                <span x-show="expanded" x-cloak>{{ $libro->sinopsis }}</span>
                            </p>
                            @if (strlen($libro->sinopsis) > 200)
                                <button @click="expanded = !expanded"
                                        class="text-xs text-accent hover:text-accent/80 underline underline-offset-2 mt-1.5 transition-colors">
                                    <span x-show="!expanded">leer más &darr;</span>
                                    <span x-show="expanded" x-cloak>leer menos &uarr;</span>
                                </button>
                            @endif
                        </div>
                    @endif

                    {{-- Autor --}}
                    @if ($libro->autor)
                        <div class="px-4 py-3 md:px-5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground mb-1.5">Autor</p>
                            <a href="{{ route('autores.show', $libro->autor) }}"
                               class="font-serif text-base font-semibold text-foreground hover:text-primary transition-colors underline-offset-2 hover:underline">
                                {{ $libro->autor->nombre }}
                            </a>
                            <p class="text-xs text-muted-foreground mt-0.5">
                                {{ $libro->autor->nacionalidad }}
                                @if ($libro->autor->nacimiento)
                                    &middot; {{ $libro->autor->nacimiento }}–{{ $libro->autor->fallecimiento ?? '?' }}
                                @endif
                            </p>
                            @if ($libro->autor->biografia_corta)
                                <p class="text-xs text-muted-foreground mt-1.5 leading-relaxed">{{ $libro->autor->biografia_corta }}</p>
                            @endif
                        </div>
                    @endif

                    {{-- Movimiento literario mobile --}}
                    @if ($movimiento)
                        <div class="px-4 py-3 md:hidden" x-data="{ expanded: false }">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground mb-1.5">Movimiento literario</p>
                            <a href="{{ route('movimientos.show', $movimiento) }}"
                               class="font-serif text-base font-semibold text-foreground hover:text-primary transition-colors hover:underline underline-offset-2">
                                {{ $movimiento->nombre }}
                            </a>
                            <span class="text-muted-foreground text-xs ml-1">&middot; {{ $movimiento->periodo }}</span>
                            <p class="text-xs text-muted-foreground mt-1.5 leading-relaxed">{{ $movimiento->descripcion }}</p>
                            @if ($movimiento->contexto_historico)
                                <button @click="expanded = !expanded"
                                        class="text-xs text-accent underline underline-offset-2 mt-1.5 block transition-colors hover:text-accent/80">
                                    <span x-show="!expanded">contexto histórico &darr;</span>
                                    <span x-show="expanded" x-cloak>ocultar &uarr;</span>
                                </button>
                                <p x-show="expanded" x-cloak
                                   class="text-xs text-muted-foreground mt-1.5 leading-relaxed">{{ $movimiento->contexto_historico }}</p>
                            @endif
                        </div>

                        {{-- Movimiento literario desktop --}}
                        <div class="hidden md:block px-5 py-3" x-data="{ expanded: false }">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground mb-1.5">Movimiento literario</p>
                            <a href="{{ route('movimientos.show', $movimiento) }}"
                               class="font-serif text-base font-semibold text-foreground hover:text-primary transition-colors hover:underline underline-offset-2 block mb-0.5">
                                {{ $movimiento->nombre }}
                                <span class="font-normal text-muted-foreground text-xs ml-1">&middot; {{ $movimiento->periodo }}</span>
                            </a>
                            <p class="text-sm text-muted-foreground leading-relaxed">{{ $movimiento->descripcion }}</p>
                            @if ($movimiento->contexto_historico)
                                <button @click="expanded = !expanded"
                                        class="text-xs text-accent underline underline-offset-2 mt-1.5 block transition-colors hover:text-accent/80">
                                    <span x-show="!expanded">contexto histórico &darr;</span>
                                    <span x-show="expanded" x-cloak>ocultar &uarr;</span>
                                </button>
                                <p x-show="expanded" x-cloak
                                   class="text-xs text-muted-foreground mt-1.5 leading-relaxed">{{ $movimiento->contexto_historico }}</p>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Otros libros del autor --}}
        @if ($otrosLibros->isNotEmpty())
            <div class="bg-card border border-border rounded-lg p-4 space-y-3 animate-fade-in">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground">
                        Más de {{ $libro->autor->nombre }}
                    </p>
                    @if ($libro->autor)
                        <a href="{{ route('autores.show', $libro->autor) }}"
                           class="text-xs text-accent hover:text-accent/80 underline-offset-2 hover:underline transition-colors tracking-wide">
                            ver todos &rarr;
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach ($otrosLibros as $otro)
                        <div class="group text-center">
                            @if ($otro->portada_url)
                                <img src="{{ $otro->portada_url }}" alt="{{ $otro->titulo }}"
                                     class="w-full aspect-[2/3] object-cover rounded shadow-sm group-hover:shadow-md transition-shadow">
                            @else
                                <div class="w-full aspect-[2/3] bg-muted rounded flex items-center justify-center">
                                    <span class="font-serif text-2xl text-muted-foreground/20">&sect;</span>
                                </div>
                            @endif
                            <p class="text-[10px] text-muted-foreground mt-1 line-clamp-2 leading-snug">{{ $otro->titulo }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <button wire:click="siguiente"
                class="w-full bg-primary text-primary-foreground font-serif text-lg font-bold py-3.5 rounded-lg hover:bg-primary/90 transition-colors tracking-wide shadow-md shadow-primary/20">
            Siguiente &nbsp;&rarr;
        </button>

    @endif

    @endif
</div>
