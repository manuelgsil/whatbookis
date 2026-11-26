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
