<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- HEADER                                                 --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Gestión de libros</h1>
            <p class="text-sm text-muted-foreground mt-0.5">Catálogo completo · edita, activa o desactiva entradas</p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- STATS BAR                                              --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">

        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-foreground">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-muted-foreground mt-0.5 uppercase tracking-wider font-medium">Total</p>
        </div>

        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-green-500">{{ number_format($stats['activos']) }}</p>
            <p class="text-xs text-muted-foreground mt-0.5 uppercase tracking-wider font-medium">Activos</p>
        </div>

        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-amber-500">{{ number_format($stats['descartados']) }}</p>
            <p class="text-xs text-muted-foreground mt-0.5 uppercase tracking-wider font-medium">Descartados</p>
        </div>

        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-primary">{{ number_format($stats['standard_ebooks']) }}</p>
            <p class="text-xs text-muted-foreground mt-0.5 uppercase tracking-wider font-medium">Standard Ebooks</p>
        </div>

        <div class="card p-4 text-center">
            <p class="text-2xl font-bold text-accent-foreground">{{ number_format($stats['gutenberg']) }}</p>
            <p class="text-xs text-muted-foreground mt-0.5 uppercase tracking-wider font-medium">Gutenberg</p>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- FILTERS ROW                                            --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="card p-4">
        <div class="flex flex-col sm:flex-row gap-3">

            {{-- Search --}}
            <div class="flex-1">
                <input wire:model.live.debounce.300ms="search"
                       type="text"
                       placeholder="Buscar por título..."
                       class="w-full bg-background border border-input rounded-xl px-4 py-2.5
                              text-foreground placeholder:text-muted-foreground text-sm
                              focus:outline-none focus:ring-2 focus:ring-ring"/>
            </div>

            {{-- Fuente filter --}}
            <div>
                <select wire:model.live="filtroFuente"
                        class="bg-background border border-input rounded-xl px-3 py-2.5 text-sm
                               text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="all">Todas las fuentes</option>
                    <option value="standard_ebooks">Standard Ebooks</option>
                    <option value="gutenberg">Gutenberg</option>
                    <option value="contribucion">Contribución</option>
                </select>
            </div>

            {{-- Activo filter --}}
            <div>
                <select wire:model.live="filtroActivo"
                        class="bg-background border border-input rounded-xl px-3 py-2.5 text-sm
                               text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                    <option value="all">Todos los estados</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </select>
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- TABLE                                                  --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                {{-- Head --}}
                <thead>
                    <tr class="border-b border-border bg-muted/40">

                        {{-- Título --}}
                        <th class="text-left px-4 py-3 font-semibold text-muted-foreground">
                            <button wire:click="sortBy('titulo')" class="flex items-center gap-1 hover:text-foreground transition-colors">
                                Título
                                <span class="text-xs">
                                    @if ($sortBy === 'titulo')
                                        {{ $sortDir === 'asc' ? '↑' : '↓' }}
                                    @else
                                        <span class="opacity-30">↕</span>
                                    @endif
                                </span>
                            </button>
                        </th>

                        {{-- Autor --}}
                        <th class="text-left px-4 py-3 font-semibold text-muted-foreground hidden md:table-cell">
                            Autor
                        </th>

                        {{-- Fuente --}}
                        <th class="text-left px-4 py-3 font-semibold text-muted-foreground hidden sm:table-cell">
                            <button wire:click="sortBy('fuente')" class="flex items-center gap-1 hover:text-foreground transition-colors">
                                Fuente
                                <span class="text-xs">
                                    @if ($sortBy === 'fuente')
                                        {{ $sortDir === 'asc' ? '↑' : '↓' }}
                                    @else
                                        <span class="opacity-30">↕</span>
                                    @endif
                                </span>
                            </button>
                        </th>

                        {{-- Idioma --}}
                        <th class="text-left px-4 py-3 font-semibold text-muted-foreground hidden lg:table-cell">
                            Idioma
                        </th>

                        {{-- Año --}}
                        <th class="text-left px-4 py-3 font-semibold text-muted-foreground hidden lg:table-cell">
                            <button wire:click="sortBy('anio_publicacion')" class="flex items-center gap-1 hover:text-foreground transition-colors">
                                Año
                                <span class="text-xs">
                                    @if ($sortBy === 'anio_publicacion')
                                        {{ $sortDir === 'asc' ? '↑' : '↓' }}
                                    @else
                                        <span class="opacity-30">↕</span>
                                    @endif
                                </span>
                            </button>
                        </th>

                        {{-- Activo --}}
                        <th class="text-center px-4 py-3 font-semibold text-muted-foreground">
                            Activo
                        </th>

                        {{-- Acciones --}}
                        <th class="text-right px-4 py-3 font-semibold text-muted-foreground">
                            Acciones
                        </th>

                    </tr>
                </thead>

                {{-- Body --}}
                <tbody class="divide-y divide-border">
                    @forelse ($libros as $libro)
                        <tr class="hover:bg-muted/30 transition-colors">

                            {{-- Título --}}
                            <td class="px-4 py-3">
                                <p class="font-medium text-foreground leading-snug line-clamp-1">{{ $libro->titulo }}</p>
                                @if ($libro->titulo_es && $libro->titulo_es !== $libro->titulo)
                                    <p class="text-xs text-muted-foreground italic mt-0.5 line-clamp-1">{{ $libro->titulo_es }}</p>
                                @endif
                            </td>

                            {{-- Autor --}}
                            <td class="px-4 py-3 text-muted-foreground hidden md:table-cell">
                                {{ $libro->autor?->nombre ?? '—' }}
                            </td>

                            {{-- Fuente badge --}}
                            <td class="px-4 py-3 hidden sm:table-cell">
                                @if ($libro->fuente === 'standard_ebooks')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-primary/10 text-primary">
                                        Standard Ebooks
                                    </span>
                                @elseif ($libro->fuente === 'gutenberg')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-500/10 text-amber-600 dark:text-amber-400">
                                        Gutenberg
                                    </span>
                                @elseif ($libro->fuente === 'contribucion')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-500/10 text-green-600 dark:text-green-400">
                                        Contribución
                                    </span>
                                @else
                                    <span class="text-xs text-muted-foreground">{{ $libro->fuente }}</span>
                                @endif
                            </td>

                            {{-- Idioma --}}
                            <td class="px-4 py-3 text-muted-foreground text-xs uppercase hidden lg:table-cell">
                                {{ $libro->idioma_original ?? '—' }}
                            </td>

                            {{-- Año --}}
                            <td class="px-4 py-3 text-muted-foreground hidden lg:table-cell">
                                {{ $libro->anio_publicacion ?? '—' }}
                            </td>

                            {{-- Toggle activo --}}
                            <td class="px-4 py-3 text-center">
                                <button wire:click="toggleActivo({{ $libro->id }})"
                                        class="relative inline-flex h-5 w-9 items-center rounded-full border transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-1
                                               {{ $libro->activo ? 'bg-green-500 border-green-500' : 'bg-muted border-border' }}"
                                        title="{{ $libro->activo ? 'Desactivar' : 'Activar' }}">
                                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition-transform duration-200
                                                 {{ $libro->activo ? 'translate-x-4' : 'translate-x-0.5' }}">
                                    </span>
                                </button>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if ($libro->motivo_descarte)
                                        <button wire:click="reactivar({{ $libro->id }})"
                                                title="{{ $libro->motivo_descarte }}"
                                                class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:underline underline-offset-2 transition-colors">
                                            Reactivar
                                        </button>
                                    @endif
                                    <button wire:click="openEdit({{ $libro->id }})"
                                            class="text-xs font-medium text-primary hover:underline underline-offset-2 transition-colors">
                                        Editar
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center text-muted-foreground">
                                No se encontraron libros con los filtros actuales.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($libros->hasPages())
            <div class="px-4 py-3 border-t border-border">
                {{ $libros->links() }}
            </div>
        @endif

    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- EDIT MODAL                                             --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div x-data="{ open: @entangle('editingId').live }"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         @keydown.escape.window="$wire.closeEdit()">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
             @click="$wire.closeEdit()"></div>

        {{-- Panel --}}
        <div class="relative bg-card border border-border rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto animate-scale-in"
             @click.stop>

            {{-- Modal header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h2 class="text-lg font-bold text-foreground">Editar libro</h2>
                <button wire:click="closeEdit"
                        class="text-muted-foreground hover:text-foreground transition-colors p-1 rounded-lg hover:bg-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal body --}}
            <div class="px-6 py-5 space-y-5">

                {{-- Título original --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                        Título
                    </label>
                    <input wire:model="editForm.titulo"
                           type="text"
                           placeholder="Título del libro..."
                           class="w-full bg-background border border-input rounded-xl px-4 py-2.5
                                  text-foreground placeholder:text-muted-foreground text-sm
                                  focus:outline-none focus:ring-2 focus:ring-ring"/>
                    @error('editForm.titulo')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Primer párrafo original --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                        Primer párrafo
                    </label>
                    <textarea wire:model="editForm.primer_parrafo"
                              rows="5"
                              placeholder="Primer párrafo del libro..."
                              class="w-full bg-background border border-input rounded-xl px-4 py-2.5
                                     text-foreground placeholder:text-muted-foreground text-sm
                                     focus:outline-none focus:ring-2 focus:ring-ring resize-none leading-relaxed"></textarea>
                    @error('editForm.primer_parrafo')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Separador traducción --}}
                <div class="flex items-center gap-3">
                    <div class="flex-1 border-t border-border"></div>
                    <span class="text-xs text-muted-foreground uppercase tracking-widest font-medium">Traducción al español</span>
                    <div class="flex-1 border-t border-border"></div>
                </div>

                {{-- Título ES --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                        Título en español
                    </label>
                    <input wire:model="editForm.titulo_es"
                           type="text"
                           placeholder="Dejar vacío si el título ya está en español..."
                           class="w-full bg-background border border-input rounded-xl px-4 py-2.5
                                  text-foreground placeholder:text-muted-foreground text-sm
                                  focus:outline-none focus:ring-2 focus:ring-ring"/>
                    @error('editForm.titulo_es')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Primer párrafo ES --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                        Primer párrafo en español
                    </label>
                    <textarea wire:model="editForm.primer_parrafo_es"
                              rows="5"
                              placeholder="Dejar vacío si el párrafo ya está en español..."
                              class="w-full bg-background border border-input rounded-xl px-4 py-2.5
                                     text-foreground placeholder:text-muted-foreground text-sm
                                     focus:outline-none focus:ring-2 focus:ring-ring resize-none leading-relaxed"></textarea>
                    @error('editForm.primer_parrafo_es')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Movimiento literario --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                        Movimiento literario
                    </label>
                    <select wire:model="editForm.movimiento_literario_id"
                            class="w-full bg-background border border-input rounded-xl px-3 py-2.5 text-sm
                                   text-foreground focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="">Sin asignar</option>
                        @foreach ($movimientos as $mov)
                            <option value="{{ $mov->id }}">{{ $mov->nombre }}</option>
                        @endforeach
                    </select>
                    @error('editForm.movimiento_literario_id')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Motivo descarte (visible si hay motivo o libro inactivo) --}}
                @if (!$editForm['activo'] || $editForm['motivo_descarte'])
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                        Motivo de descarte
                    </label>
                    <input wire:model="editForm.motivo_descarte"
                           type="text"
                           placeholder="Razón por la que está descartado (vaciar para reactivar)..."
                           class="w-full bg-background border border-amber-400/40 rounded-xl px-4 py-2.5
                                  text-foreground placeholder:text-muted-foreground text-sm
                                  focus:outline-none focus:ring-2 focus:ring-amber-400/50"/>
                    <p class="text-xs text-muted-foreground">Si limpias este campo y activas el libro, queda disponible de nuevo.</p>
                </div>
                @endif

                {{-- Activo --}}
                <div class="flex items-center justify-between py-2 px-4 bg-muted/40 rounded-xl">
                    <div>
                        <p class="text-sm font-medium text-foreground">Libro activo</p>
                        <p class="text-xs text-muted-foreground">Los libros inactivos no aparecen en el juego</p>
                    </div>
                    <button type="button"
                            wire:click="$toggle('editForm.activo')"
                            class="relative inline-flex h-6 w-11 items-center rounded-full border transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-ring
                                   {{ $editForm['activo'] ? 'bg-green-500 border-green-500' : 'bg-muted border-border' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform duration-200
                                     {{ $editForm['activo'] ? 'translate-x-5' : 'translate-x-1' }}">
                        </span>
                    </button>
                </div>

            </div>

            {{-- Modal footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-border">
                <button wire:click="closeEdit"
                        class="btn-ghost text-sm px-4 py-2">
                    Cancelar
                </button>
                <button wire:click="saveEdit"
                        class="btn-primary text-sm px-5 py-2">
                    Guardar cambios
                </button>
            </div>

        </div>
    </div>

</div>
