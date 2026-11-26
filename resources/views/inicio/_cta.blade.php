{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- CTA FINAL                                                       --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-dark wbi-font-body relative overflow-hidden" style="padding: 7rem 0;">

    {{-- Silueta de Don Quijote — decorativa --}}
    <svg aria-hidden="true" focusable="false"
         xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 260 480"
         style="position: absolute; right: 2rem; top: 50%; transform: translateY(-50%);
                height: clamp(320px, 55vh, 440px); width: auto; opacity: 0.07;
                pointer-events: none; user-select: none; fill: #B8860B;">
        {{-- Yelmo --}}
        <ellipse cx="130" cy="38" rx="28" ry="22"/>
        <rect x="108" y="52" width="44" height="8" rx="3"/>
        {{-- Visera --}}
        <rect x="112" y="56" width="36" height="14" rx="2"/>
        {{-- Plumero --}}
        <path d="M148 22 Q158 4 162 14 Q155 18 150 26Z"/>
        {{-- Cuello --}}
        <rect x="122" y="66" width="16" height="14" rx="2"/>
        {{-- Torso delgado — armadura --}}
        <path d="M108 80 Q106 82 104 100 L100 148 Q99 158 110 162 L150 162 Q161 158 160 148 L156 100 Q154 82 152 80Z"/>
        {{-- Hombros con hombreras angulosas --}}
        <path d="M104 86 Q88 82 82 94 Q80 106 92 108 L104 106Z"/>
        <path d="M156 86 Q172 82 178 94 Q180 106 168 108 L156 106Z"/>
        {{-- Brazo izquierdo (sujeta el escudo, hacia fuera) --}}
        <path d="M104 100 Q86 108 78 126 Q74 138 80 148 Q86 155 96 150 L104 138 L108 115Z"/>
        {{-- Escudo --}}
        <path d="M62 118 Q54 128 56 146 Q58 162 74 166 Q86 168 92 158 Q98 148 94 134 Q90 120 78 116Z"/>
        {{-- Cruz en el escudo --}}
        <rect x="71" y="130" width="14" height="4" rx="1" fill="#1C1410" opacity="0.5"/>
        <rect x="76" y="124" width="4" height="16" rx="1" fill="#1C1410" opacity="0.5"/>
        {{-- Brazo derecho (lanza) --}}
        <path d="M156 98 L168 92 L174 108 L164 116 L156 112Z"/>
        {{-- Lanza — largo palo diagonal --}}
        <rect x="164" y="20" width="6" height="200" rx="3" transform="rotate(8 164 20)"/>
        {{-- Punta de lanza --}}
        <path d="M180 14 L192 6 L188 22 L178 26Z"/>
        {{-- Faldón de cota --}}
        <path d="M108 160 Q104 172 100 192 L98 210 Q104 216 130 216 Q156 216 162 210 L160 192 Q156 172 152 160Z"/>
        {{-- Cinturón --}}
        <rect x="102" y="158" width="56" height="8" rx="2"/>
        {{-- Muslo izquierdo --}}
        <path d="M100 210 Q94 240 92 268 L108 272 Q112 244 114 216Z"/>
        {{-- Muslo derecho --}}
        <path d="M160 210 Q166 240 168 268 L152 272 Q148 244 146 216Z"/>
        {{-- Rodilleras --}}
        <ellipse cx="100" cy="272" rx="10" ry="8"/>
        <ellipse cx="160" cy="272" rx="10" ry="8"/>
        {{-- Pantorrilla izquierda --}}
        <path d="M90 278 Q86 310 84 338 L100 342 Q104 314 110 280Z"/>
        {{-- Pantorrilla derecha --}}
        <path d="M170 278 Q174 310 176 338 L160 342 Q156 314 150 280Z"/>
        {{-- Espolones --}}
        <path d="M84 336 Q72 338 68 346 L88 348Z"/>
        <path d="M176 336 Q188 338 192 346 L172 348Z"/>
        {{-- Botas --}}
        <path d="M78 342 Q68 350 66 362 Q66 372 80 374 L100 374 L100 342Z"/>
        <path d="M182 342 Q192 350 194 362 Q194 372 180 374 L160 374 L160 342Z"/>
        {{-- Espuela izquierda --}}
        <path d="M68 368 L58 374 L66 376Z"/>
        {{-- Espuela derecha --}}
        <path d="M192 368 L202 374 L194 376Z"/>
    </svg>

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

        <h2 class="wbi-font-display wbi-text-warm" style="font-size: clamp(2.2rem, 5vw, 3.8rem); font-weight: 700; line-height: 1.1; margin-bottom: 1.25rem;">
            ¿Cuánto sabes<br>
            <em class="wbi-text-gold" style="font-style: italic;">de literatura?</em>
        </h2>

        <p class="wbi-text-muted" style="font-size: 1rem; line-height: 1.75; max-width: 380px; margin: 0 auto 2.5rem;">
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
