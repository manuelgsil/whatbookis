{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- HERO                                                           --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-page wbi-font-body relative overflow-hidden" style="min-height: 82vh; display: flex; align-items: center;">

    {{-- Decorative giant letter --}}
    <span class="wbi-hero-bg-char" aria-hidden="true">§</span>

    <div class="max-w-4xl mx-auto px-6 py-24 sm:py-32 relative z-10 w-full">

        {{-- Eyebrow --}}
        <div class="wbi-fade-up flex items-center gap-3 mb-10" style="animation-delay: 0s;">
            {{-- Pluma SVG --}}
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M20.24 4.76a6 6 0 0 0-8.49 0L4 12.51V20h7.49l7.75-7.75a6 6 0 0 0 0-8.49z" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
                <line x1="16" y1="8" x2="2" y2="22" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span class="wbi-text-gold uppercase tracking-widest text-xs font-semibold" style="font-family: 'Figtree', system-ui, sans-serif; letter-spacing: 0.14em;">
                Educación literaria
            </span>
        </div>

        {{-- Headline --}}
        <h1 class="wbi-font-display wbi-text-ink wbi-fade-up"
            style="font-size: clamp(2.8rem, 7vw, 5.5rem); font-weight: 700; line-height: 1.05; letter-spacing: -0.01em; animation-delay: 0.1s; max-width: 780px;">
            Adivina el libro<br>
            <em class="wbi-text-wine" style="font-style: italic;">por su primer párrafo</em>
        </h1>

        {{-- Thin rule --}}
        <div class="wbi-fade-up mt-8 mb-8" style="animation-delay: 0.2s;">
            <div style="width: 5rem; height: 1px; background-color: #B8860B;"></div>
        </div>

        {{-- Subheading --}}
        <p class="wbi-text-muted wbi-fade-up"
           style="font-size: 1.1rem; line-height: 1.75; max-width: 520px; animation-delay: 0.25s; font-family: 'Figtree', system-ui, sans-serif;">
            Más de {{ number_format($totalLibros) }} clásicos de la literatura universal. Cada partida, un nuevo autor,
            una nueva época, un nuevo mundo por descubrir.
        </p>

        {{-- CTAs --}}
        <div class="wbi-fade-up flex flex-col sm:flex-row items-start gap-3 mt-10"
             style="animation-delay: 0.35s;">
            <a href="{{ route('juego') }}" class="wbi-btn-primary">
                Jugar ahora
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <a href="#institutos" class="wbi-btn-ghost">
                Para institutos
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M12 5v14M5 12l7 7 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

        {{-- Decorative quote fragment --}}
        <div class="wbi-fade-up mt-16 hidden sm:block" style="animation-delay: 0.45s;">
            <div style="border-left: 2px solid #B8860B; padding-left: 1.25rem; max-width: 440px;">
                <p class="wbi-font-display wbi-text-muted" style="font-size: 1.05rem; font-style: italic; line-height: 1.6;">
                    «Era el mejor de los tiempos, era el peor de los tiempos...»
                </p>
                <p class="wbi-text-gold mt-2" style="font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">
                    Charles Dickens — Historia de dos ciudades, 1859
                </p>
            </div>
        </div>

    </div>
</section>
