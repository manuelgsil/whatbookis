{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- STATS                                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<section class="wbi-bg-warm wbi-font-body" style="border-top: 1px solid #C8BFB0; border-bottom: 1px solid #C8BFB0;">
    <div class="max-w-4xl mx-auto px-6 py-10">
        <div class="grid grid-cols-3 gap-6 text-center">

            <div>
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">{{ number_format($totalLibros) }}</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Libros</p>
            </div>

            <div style="border-left: 1px solid #C8BFB0; border-right: 1px solid #C8BFB0;">
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">{{ number_format($totalAutores) }}</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Autores</p>
            </div>

            <div>
                <p class="wbi-font-display wbi-text-ink" style="font-size: clamp(2.2rem, 5vw, 3rem); font-weight: 700; line-height: 1;">{{ $totalMovimientos }}</p>
                <div style="width: 1.5rem; height: 1px; background-color: #B8860B; margin: 0.5rem auto 0.4rem;"></div>
                <p class="wbi-text-muted" style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; font-family: 'Figtree', system-ui, sans-serif;">Movimientos</p>
            </div>

        </div>
    </div>
</section>
