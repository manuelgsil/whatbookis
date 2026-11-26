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
