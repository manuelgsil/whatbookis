<div class="space-y-8 animate-fade-in">

    {{-- Cabecera --}}
    <div class="text-center">
        <h2 class="font-serif text-5xl font-bold text-foreground tracking-tight leading-none">
            Nueva partida
        </h2>
        {{-- Regla ornamental dorada --}}
        <div class="flex items-center justify-center gap-3 mt-4">
            <div class="h-px w-12 bg-accent/60"></div>
            <span class="text-accent text-lg font-serif">❧</span>
            <div class="h-px w-12 bg-accent/60"></div>
        </div>
        <p class="text-sm text-muted-foreground mt-3 tracking-wide">Elige cómo quieres jugar</p>
    </div>

    {{-- Tipo de filtro --}}
    <div class="space-y-2">
        <label class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground">Modo</label>
        <div class="grid grid-cols-1 gap-2">

            <button wire:click="$set('filtroTipo', 'libre')"
                    class="relative flex items-center gap-4 px-5 py-4 border transition-all duration-150 rounded-lg overflow-hidden
                           {{ $filtroTipo === 'libre'
                               ? 'border-accent/50 bg-card text-foreground'
                               : 'border-border bg-card text-muted-foreground hover:text-foreground hover:border-accent/30' }}">
                <span class="absolute left-0 top-0 bottom-0 w-[3px] transition-all duration-150
                             {{ $filtroTipo === 'libre' ? 'bg-accent' : 'bg-transparent' }}"></span>
                <div class="text-left pl-2">
                    <p class="font-semibold text-sm text-foreground">Libre</p>
                    <p class="text-xs text-muted-foreground mt-0.5">Cualquier libro del catálogo</p>
                </div>
            </button>

            <button wire:click="$set('filtroTipo', 'categoria')"
                    class="relative flex items-center gap-4 px-5 py-4 border transition-all duration-150 rounded-lg overflow-hidden
                           {{ $filtroTipo === 'categoria'
                               ? 'border-accent/50 bg-card text-foreground'
                               : 'border-border bg-card text-muted-foreground hover:text-foreground hover:border-accent/30' }}">
                <span class="absolute left-0 top-0 bottom-0 w-[3px] transition-all duration-150
                             {{ $filtroTipo === 'categoria' ? 'bg-accent' : 'bg-transparent' }}"></span>
                <div class="text-left pl-2">
                    <p class="font-semibold text-sm text-foreground">Por categoría</p>
                    <p class="text-xs text-muted-foreground mt-0.5">Misterio, aventura, poesía…</p>
                </div>
            </button>

            <button wire:click="$set('filtroTipo', 'epoca')"
                    class="relative flex items-center gap-4 px-5 py-4 border transition-all duration-150 rounded-lg overflow-hidden
                           {{ $filtroTipo === 'epoca'
                               ? 'border-accent/50 bg-card text-foreground'
                               : 'border-border bg-card text-muted-foreground hover:text-foreground hover:border-accent/30' }}">
                <span class="absolute left-0 top-0 bottom-0 w-[3px] transition-all duration-150
                             {{ $filtroTipo === 'epoca' ? 'bg-accent' : 'bg-transparent' }}"></span>
                <div class="text-left pl-2">
                    <p class="font-semibold text-sm text-foreground">Por época</p>
                    <p class="text-xs text-muted-foreground mt-0.5">Filtra por siglo de publicación</p>
                </div>
            </button>

        </div>
    </div>

    {{-- Selector de categoría --}}
    @if ($filtroTipo === 'categoria')
    <div class="space-y-2 animate-fade-in">
        <label class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground">Categoría</label>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($categorias as $key => $label)
                <button wire:click="$set('filtroValor', '{{ $key }}')"
                        class="px-3 py-2.5 rounded-lg border text-sm font-medium transition-all
                               {{ $filtroValor === $key
                                   ? 'border-primary bg-primary text-primary-foreground'
                                   : 'border-border/60 bg-card/60 text-muted-foreground hover:text-foreground hover:bg-card hover:border-border' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Selector de época --}}
    @if ($filtroTipo === 'epoca')
    <div class="space-y-2 animate-fade-in">
        <label class="text-[10px] font-semibold uppercase tracking-[0.15em] text-muted-foreground">Siglo</label>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($epocas as $siglo => $total)
                <button wire:click="$set('filtroValor', '{{ $siglo }}')"
                        class="px-3 py-3 rounded-lg border text-sm font-medium transition-all text-center
                               {{ $filtroValor == $siglo
                                   ? 'border-primary bg-primary text-primary-foreground'
                                   : 'border-border/60 bg-card/60 text-muted-foreground hover:text-foreground hover:bg-card hover:border-border' }}">
                    <span class="block font-serif text-base">Siglo {{ roman($siglo) }}</span>
                    <span class="block text-[11px] opacity-60 mt-0.5">{{ $total }} libros</span>
                </button>
            @endforeach
        </div>
    </div>
    @endif

    @error('filtroValor')
        <p role="alert" class="text-sm text-center text-destructive">{{ $message }}</p>
    @enderror

    {{-- Botón jugar --}}
    @php
        $listo = $filtroTipo === 'libre' || ($filtroTipo !== 'libre' && $filtroValor);
    @endphp
    <button wire:click="iniciarPartida"
            @if(!$listo) disabled @endif
            class="w-full py-4 rounded-lg font-serif text-xl font-bold tracking-wide transition-all duration-150
                   {{ $listo
                       ? 'bg-primary text-primary-foreground hover:bg-primary/90 active:scale-[0.98] shadow-lg shadow-primary/20'
                       : 'bg-muted text-muted-foreground cursor-not-allowed' }}">
        Jugar &nbsp;❧
    </button>

</div>
