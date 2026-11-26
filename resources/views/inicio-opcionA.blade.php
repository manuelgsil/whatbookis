<x-layouts.app>

{{-- Google Fonts via Bunny.net --}}
@push('head')
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,600,700,700i&family=figtree:400,500,600&display=swap" rel="stylesheet">
<style>
    .wbi-font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
    .wbi-font-body   { font-family: 'Figtree', system-ui, sans-serif; }

    /* Paleta principal */
    .wbi-bg-page      { background-color: #F5F0E8; }
    .wbi-bg-warm      { background-color: #EDE8DC; }
    .wbi-bg-dark      { background-color: #1C1410; }
    .wbi-bg-wine      { background-color: #7B2D3E; }
    .wbi-bg-gold      { background-color: #B8860B; }
    .wbi-text-ink     { color: #1C1410; }
    .wbi-text-sienna  { color: #8B4513; }
    .wbi-text-gold    { color: #B8860B; }
    .wbi-text-wine    { color: #7B2D3E; }
    .wbi-text-muted   { color: #6B5B4E; }
    .wbi-border       { border-color: #C8BFB0; }
    .wbi-border-gold  { border-color: #B8860B; }

    /* Dark mode */
    @media (prefers-color-scheme: dark) {
        .wbi-bg-page    { background-color: #18120E; }
        .wbi-bg-warm    { background-color: #211810; }
        .wbi-bg-dark    { background-color: #0E0A07; }
        .wbi-text-ink   { color: #EDE8DC; }
        .wbi-text-muted { color: #9C8E82; }
        .wbi-border     { border-color: #3A2E26; }
        .wbi-hero-quote { color: #2A1E17; }
    }

    /* Decorative drop cap */
    .wbi-dropcap::first-letter {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 4.5rem;
        font-weight: 700;
        line-height: 0.75;
        float: left;
        margin-right: 0.15em;
        margin-top: 0.1em;
        color: #B8860B;
    }

    /* Thin rule */
    .wbi-rule {
        border: none;
        border-top: 1px solid #C8BFB0;
        width: 4rem;
        margin: 0 auto;
    }

    /* Hero background giant character */
    .wbi-hero-bg-char {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(18rem, 40vw, 32rem);
        font-weight: 700;
        font-style: italic;
        line-height: 1;
        color: rgba(184, 134, 11, 0.06);
        pointer-events: none;
        user-select: none;
        position: absolute;
        right: -2rem;
        top: 50%;
        transform: translateY(-50%);
        white-space: nowrap;
    }

    @media (prefers-color-scheme: dark) {
        .wbi-hero-bg-char { color: rgba(184, 134, 11, 0.04); }
        .wbi-rule { border-color: #3A2E26; }
    }

    /* Card style */
    .wbi-card {
        background-color: #FDFAF4;
        border: 1px solid #C8BFB0;
        box-shadow: 0 1px 3px rgba(28, 20, 16, 0.06), 0 4px 12px rgba(28, 20, 16, 0.04);
    }

    @media (prefers-color-scheme: dark) {
        .wbi-card {
            background-color: #241A14;
            border-color: #3A2E26;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
    }

    /* Button styles */
    .wbi-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: #7B2D3E;
        color: #F5F0E8;
        font-family: 'Figtree', system-ui, sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        letter-spacing: 0.03em;
        padding: 0.85rem 2rem;
        border: 1px solid #6A2535;
        text-decoration: none;
        transition: background-color 0.15s, box-shadow 0.15s;
    }
    .wbi-btn-primary:hover {
        background-color: #6A2535;
        box-shadow: 0 4px 16px rgba(123, 45, 62, 0.35);
    }

    .wbi-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: transparent;
        color: #8B4513;
        font-family: 'Figtree', system-ui, sans-serif;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 0.85rem 1.5rem;
        border: 1px solid #C8BFB0;
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s;
    }
    .wbi-btn-ghost:hover {
        border-color: #8B4513;
        color: #6B3010;
    }

    @media (prefers-color-scheme: dark) {
        .wbi-btn-ghost {
            color: #C4956A;
            border-color: #3A2E26;
        }
        .wbi-btn-ghost:hover {
            border-color: #C4956A;
            color: #E0B88A;
        }
    }

    /* Step number */
    .wbi-step-num {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 3rem;
        font-weight: 700;
        line-height: 1;
        color: #B8860B;
        opacity: 0.6;
    }

    /* Fade in animation */
    @keyframes wbiFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .wbi-fade-up {
        animation: wbiFadeUp 0.6s ease both;
    }
</style>
@endpush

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
            Más de 870 clásicos de la literatura universal. Cada partida, un nuevo autor,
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

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- STATS                                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-warm wbi-font-body" style="border-top: 1px solid #C8BFB0; border-bottom: 1px solid #C8BFB0;">
    <div class="max-w-4xl mx-auto px-6 py-10">
        <div class="grid grid-cols-3 gap-6 text-center">

            <div>
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">873</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Libros</p>
            </div>

            <div style="border-left: 1px solid #C8BFB0; border-right: 1px solid #C8BFB0;">
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">412</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Autores</p>
            </div>

            <div>
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">14</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Épocas</p>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- CÓMO FUNCIONA                                                  --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-page wbi-font-body" style="padding: 6rem 0;">
    <div class="max-w-4xl mx-auto px-6">

        {{-- Section header --}}
        <div class="text-center mb-14">
            <p class="wbi-text-gold uppercase tracking-widest mb-3" style="font-size: 0.7rem; letter-spacing: 0.16em;">El juego</p>
            <h2 class="wbi-font-display wbi-text-ink" style="font-size: clamp(2rem, 4.5vw, 3rem); font-weight: 700; line-height: 1.1;">
                Cómo funciona
            </h2>
            <div style="width: 3rem; height: 1px; background-color: #B8860B; margin: 1rem auto 0;"></div>
        </div>

        {{-- Steps --}}
        <div class="grid sm:grid-cols-3 gap-8">

            {{-- Paso 1 --}}
            <div class="wbi-card p-7 relative">
                <span class="wbi-step-num" aria-hidden="true">I</span>
                <div style="width: 2rem; height: 1px; background-color: #C8BFB0; margin: 0.5rem 0 1.25rem;"></div>
                {{-- Libro abierto SVG --}}
                <div class="mb-4">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="wbi-font-display wbi-text-ink mb-2" style="font-size: 1.3rem; font-weight: 600;">Lee el párrafo</h3>
                <p class="wbi-text-muted" style="font-size: 0.88rem; line-height: 1.7;">
                    Se muestra el primer párrafo de una obra clásica.
                    Sin título, sin autor. Solo las palabras.
                </p>
            </div>

            {{-- Paso 2 --}}
            <div class="wbi-card p-7 relative">
                <span class="wbi-step-num" aria-hidden="true">II</span>
                <div style="width: 2rem; height: 1px; background-color: #C8BFB0; margin: 0.5rem 0 1.25rem;"></div>
                {{-- Llave SVG --}}
                <div class="mb-4">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="7.5" cy="15.5" r="4.5" stroke="#B8860B" stroke-width="1.5"/>
                        <path d="M10.5 12.5L20 3" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M18 5l2 2" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M16 9l2 2" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="wbi-font-display wbi-text-ink mb-2" style="font-size: 1.3rem; font-weight: 600;">Desbloquea pistas</h3>
                <p class="wbi-text-muted" style="font-size: 0.88rem; line-height: 1.7;">
                    Si te atascas, desbloquea los temas, el nombre del autor
                    o una pista generada por IA.
                </p>
            </div>

            {{-- Paso 3 --}}
            <div class="wbi-card p-7 relative">
                <span class="wbi-step-num" aria-hidden="true">III</span>
                <div style="width: 2rem; height: 1px; background-color: #C8BFB0; margin: 0.5rem 0 1.25rem;"></div>
                {{-- Birrete SVG --}}
                <div class="mb-4">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <polygon points="12 2 22 8.5 12 15 2 8.5" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M6 11.5V17a6 6 0 0 0 12 0v-5.5" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="22" y1="8.5" x2="22" y2="14" stroke="#B8860B" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="wbi-font-display wbi-text-ink mb-2" style="font-size: 1.3rem; font-weight: 600;">Aprende contexto</h3>
                <p class="wbi-text-muted" style="font-size: 0.88rem; line-height: 1.7;">
                    Tras cada libro, descubre el autor, la época
                    y el movimiento literario al que pertenece.
                </p>
            </div>

        </div>

        {{-- Reglas de la partida --}}
        <div class="mt-12 wbi-card p-6 flex flex-col sm:flex-row items-center gap-6 sm:gap-10 justify-center text-center sm:text-left">
            <div class="flex flex-col sm:flex-row items-center gap-8 sm:gap-10 flex-wrap justify-center">
                @foreach([
                    ['10', 'vidas por partida'],
                    ['5', 'aciertos para ganar'],
                    ['3', 'pistas progresivas'],
                ] as [$num, $label])
                <div class="flex items-baseline gap-2">
                    <span class="wbi-font-display wbi-text-wine" style="font-size: 2.2rem; font-weight: 700; line-height: 1;">{{ $num }}</span>
                    <span class="wbi-text-muted" style="font-size: 0.82rem; letter-spacing: 0.04em;">{{ $label }}</span>
                </div>
                @endforeach
            </div>
            <div class="hidden sm:block" style="width: 1px; height: 3rem; background-color: #C8BFB0; flex-shrink: 0;"></div>
            <p class="wbi-text-muted" style="font-size: 0.82rem; line-height: 1.65; max-width: 220px;">
                El reloj no corre.<br>Solo tú y los libros.
            </p>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- PARA INSTITUTOS                                                --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section id="institutos" class="wbi-bg-warm wbi-font-body" style="border-top: 1px solid #C8BFB0; border-bottom: 1px solid #C8BFB0; padding: 6rem 0;">
    <div class="max-w-4xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-14 items-start">

            {{-- Texto --}}
            <div>
                <p class="wbi-text-gold uppercase tracking-widest mb-4" style="font-size: 0.7rem; letter-spacing: 0.16em;">En el aula</p>
                <h2 class="wbi-font-display wbi-text-ink" style="font-size: clamp(1.9rem, 4vw, 2.8rem); font-weight: 700; line-height: 1.1; margin-bottom: 1.25rem;">
                    Literatura que los alumnos<br>
                    <em class="wbi-text-wine" style="font-style: italic;">quieren jugar</em>
                </h2>
                <p class="wbi-text-muted mb-8" style="font-size: 0.93rem; line-height: 1.8;">
                    Whatbookis convierte el temario de literatura en una experiencia
                    interactiva. Los alumnos aprenden autores, movimientos y épocas
                    sin darse cuenta de que están estudiando.
                </p>

                <ul class="space-y-4">
                    @foreach([
                        ['Filtros por categoría, época y movimiento literario'],
                        ['Contexto educativo detallado tras cada partida'],
                        ['Funciona en cualquier dispositivo, sin instalación'],
                        ['Sin registro obligatorio para empezar a jugar'],
                    ] as [$text])
                    <li class="flex items-start gap-3" style="font-size: 0.88rem;">
                        {{-- Check SVG --}}
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mt-0.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" stroke="#B8860B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="wbi-text-ink">{{ $text }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Tarjeta de filtros --}}
            <div class="wbi-card p-7">
                <p class="wbi-font-display wbi-text-ink mb-1" style="font-size: 1.2rem; font-weight: 600;">Modos de juego</p>
                <p class="wbi-text-muted mb-6" style="font-size: 0.8rem;">Adapta la dificultad al nivel del grupo</p>

                <div class="space-y-3">
                    @foreach([
                        ['Modo libre', 'Cualquier obra del catálogo completo'],
                        ['Por categoría', 'Misterio, aventura, poesía, drama...'],
                        ['Por época', 'Filtra por siglo de publicación'],
                    ] as [$titulo, $desc])
                    <div style="display: flex; align-items: flex-start; gap: 1rem; padding: 0.875rem 1rem; border: 1px solid #C8BFB0; background-color: rgba(245, 240, 232, 0.5);">
                        {{-- Marcador lateral --}}
                        <div style="width: 2px; height: 2.2rem; background-color: #B8860B; flex-shrink: 0; margin-top: 0.1rem;"></div>
                        <div>
                            <p class="wbi-text-ink" style="font-size: 0.88rem; font-weight: 600; margin-bottom: 0.15rem;">{{ $titulo }}</p>
                            <p class="wbi-text-muted" style="font-size: 0.78rem; line-height: 1.5;">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div style="height: 1px; background-color: #C8BFB0; margin: 1.5rem 0;"></div>

                <a href="{{ route('juego') }}" class="wbi-btn-primary" style="width: 100%; justify-content: center; display: flex;">
                    Probar ahora
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- CTA FINAL                                                       --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-dark wbi-font-body relative overflow-hidden" style="padding: 7rem 0;">

    {{-- Decorative large numeral --}}
    <span aria-hidden="true" class="wbi-font-display" style="
        position: absolute; right: -1rem; top: 50%; transform: translateY(-50%);
        font-size: clamp(14rem, 28vw, 22rem); font-weight: 700; font-style: italic;
        color: rgba(184, 134, 11, 0.05); line-height: 1;
        pointer-events: none; user-select: none;">V</span>

    <div class="max-w-3xl mx-auto px-6 text-center relative z-10">

        {{-- Ornament --}}
        <div class="flex items-center justify-center gap-4 mb-8">
            <div style="height: 1px; width: 3rem; background-color: #B8860B; opacity: 0.6;"></div>
            {{-- Libro abierto small --}}
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" stroke="#B8860B" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
            <div style="height: 1px; width: 3rem; background-color: #B8860B; opacity: 0.6;"></div>
        </div>

        <h2 class="wbi-font-display" style="color: #EDE8DC; font-size: clamp(2.2rem, 5vw, 3.8rem); font-weight: 700; line-height: 1.1; margin-bottom: 1.25rem;">
            ¿Cuánto sabes<br>
            <em style="color: #B8860B; font-style: italic;">de literatura?</em>
        </h2>

        <p style="color: #9C8E82; font-size: 1rem; line-height: 1.75; max-width: 380px; margin: 0 auto 2.5rem;">
            5 aciertos para ganar. 10 vidas. El reloj no corre.
            Solo tú y los libros.
        </p>

        <a href="{{ route('juego') }}" class="wbi-btn-primary" style="font-size: 1.05rem; padding: 1rem 2.5rem;">
            Empezar a jugar
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        {{-- Attribution line --}}
        <p class="wbi-text-muted mt-12" style="font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; opacity: 0.5;">
            Whatbookis &mdash; Literatura para institutos
        </p>

    </div>
</section>

</x-layouts.app>
