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
    .wbi-text-warm    { color: #EDE8DC; }
    .wbi-border       { border-color: #C8BFB0; }
    .wbi-border-gold  { border-color: #B8860B; }

    /* Dark mode — responde al toggle Alpine (.dark en <html>) */
    .dark .wbi-bg-page    { background-color: #18120E; }
    .dark .wbi-bg-warm    { background-color: #211810; }
    .dark .wbi-bg-dark    { background-color: #0E0A07; }
    .dark .wbi-text-ink   { color: #EDE8DC; }
    .dark .wbi-text-muted { color: #9C8E82; }
    .dark .wbi-border     { border-color: #3A2E26; }
    .dark .wbi-hero-quote { color: #2A1E17; }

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

    .dark .wbi-hero-bg-char { color: rgba(184, 134, 11, 0.04); }
    .dark .wbi-rule { border-color: #3A2E26; }

    /* Card style */
    .wbi-card {
        background-color: #FDFAF4;
        border: 1px solid #C8BFB0;
        box-shadow: 0 1px 3px rgba(28, 20, 16, 0.06), 0 4px 12px rgba(28, 20, 16, 0.04);
    }

    .dark .wbi-card {
        background-color: #241A14;
        border-color: #3A2E26;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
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

    .dark .wbi-btn-ghost {
        color: #C4956A;
        border-color: #3A2E26;
    }
    .dark .wbi-btn-ghost:hover {
        border-color: #C4956A;
        color: #E0B88A;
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

@include('inicio._hero')
@include('inicio._stats')
@include('inicio._como-funciona')
@include('inicio._institutos')
@include('inicio._cta')

</x-layouts.app>
