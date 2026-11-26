<div class="fixed inset-0 bg-foreground/50 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-4 animate-fade-in">
    <div class="bg-card border border-border w-full max-w-sm rounded-lg p-8 text-center shadow-2xl animate-scale-in">

        @if ($estado === 'victoria')
            {{-- Ornamento victorioso --}}
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="h-px w-10 bg-accent/50"></div>
                <span class="font-serif text-5xl font-bold text-accent leading-none">V</span>
                <div class="h-px w-10 bg-accent/50"></div>
            </div>
            <h2 class="font-serif text-3xl font-bold text-foreground leading-tight">¡Lo has conseguido!</h2>
            <p class="text-sm text-muted-foreground mt-3 leading-relaxed">
                Has acertado {{ \App\Livewire\Juego::MAX_ACIERTOS }} libros.
            </p>
        @else
            {{-- Ornamento derrota --}}
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="h-px w-10 bg-border"></div>
                <span class="font-serif text-5xl font-bold text-muted-foreground leading-none">&mdash;</span>
                <div class="h-px w-10 bg-border"></div>
            </div>
            <h2 class="font-serif text-3xl font-bold text-foreground leading-tight">Sin vidas</h2>
            <p class="text-sm text-muted-foreground mt-3 leading-relaxed">
                Era <span class="font-serif text-base font-semibold text-foreground">{{ $libro?->titulo }}</span>
            </p>
        @endif

        <div class="flex items-center justify-center gap-3 my-6">
            <div class="h-px flex-1 bg-border/60"></div>
            <span class="text-accent/40 font-serif text-lg">❧</span>
            <div class="h-px flex-1 bg-border/60"></div>
        </div>

        <button wire:click="volver"
                class="w-full bg-primary text-primary-foreground font-serif text-lg font-bold py-3.5 rounded-lg hover:bg-primary/90 transition-colors tracking-wide shadow-md shadow-primary/20">
            Nueva partida
        </button>
    </div>
</div>
