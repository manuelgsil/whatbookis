<?php

namespace App\Livewire\Admin;

use App\Models\Libro;
use App\Models\MovimientoLiterario;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Libros extends Component
{
    use WithPagination;

    // Filters & sorting
    public string $search = '';
    public string $filtroFuente = 'all';
    public string $filtroActivo = 'all';
    #[Locked]
    public string $sortBy = 'titulo';
    #[Locked]
    public string $sortDir = 'asc';

    // Edit modal state
    public ?int $editingId = null;
    public array $editForm = [
        'titulo'                  => '',
        'primer_parrafo'          => '',
        'titulo_es'               => '',
        'primer_parrafo_es'       => '',
        'activo'                  => true,
        'movimiento_literario_id' => '',
        'motivo_descarte'         => '',
    ];

    // Toggle confirmation
    public ?int $confirmingToggle = null;

    // Reset pagination when filters change
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroFuente(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroActivo(): void
    {
        $this->resetPage();
    }

    // sortBy() can be called from the browser with any text.
    private const SORTABLE_COLUMNS = ['titulo', 'fuente', 'anio_publicacion'];

    public function sortBy(string $column): void
    {
        if (! in_array($column, self::SORTABLE_COLUMNS, true)) {
            return;
        }

        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'asc';
        }
        $this->resetPage();
    }

    public function toggleActivo(int $id): void
    {
        $libro = Libro::findOrFail($id);
        $libro->update(['activo' => ! $libro->activo]);
        $this->confirmingToggle = null;
    }

    public function reactivar(int $id): void
    {
        Libro::findOrFail($id)->update([
            'activo'          => true,
            'motivo_descarte' => null,
        ]);
    }

    public function openEdit(int $id): void
    {
        $libro = Libro::findOrFail($id);

        $this->editingId = $id;
        $this->editForm  = [
            'titulo'                  => $libro->titulo ?? '',
            'primer_parrafo'          => $libro->primer_parrafo ?? '',
            'titulo_es'               => $libro->titulo_es ?? '',
            'primer_parrafo_es'       => $libro->primer_parrafo_es ?? '',
            'activo'                  => $libro->activo,
            'movimiento_literario_id' => $libro->movimiento_literario_id ?? '',
            'motivo_descarte'         => $libro->motivo_descarte ?? '',
        ];
    }

    public function saveEdit(): void
    {
        $this->validate([
            'editForm.titulo'                  => 'required|string|max:500',
            'editForm.primer_parrafo'          => 'nullable|string',
            'editForm.titulo_es'               => 'nullable|string|max:500',
            'editForm.primer_parrafo_es'       => 'nullable|string',
            'editForm.activo'                  => 'boolean',
            'editForm.movimiento_literario_id' => 'nullable|integer|exists:movimientos_literarios,id',
            'editForm.motivo_descarte'         => 'nullable|string|max:255',
        ]);

        $update = [
            'titulo'                  => $this->editForm['titulo'],
            'primer_parrafo'          => $this->editForm['primer_parrafo'] ?: null,
            'titulo_es'               => $this->editForm['titulo_es'] ?: null,
            'primer_parrafo_es'       => $this->editForm['primer_parrafo_es'] ?: null,
            'activo'                  => $this->editForm['activo'],
            'movimiento_literario_id' => $this->editForm['movimiento_literario_id'] ?: null,
            'motivo_descarte'         => $this->editForm['motivo_descarte'] ?: null,
        ];

        // Si se reactiva manualmente, limpiar motivo_descarte automáticamente
        if ($this->editForm['activo'] && empty($this->editForm['motivo_descarte'])) {
            $update['motivo_descarte'] = null;
        }

        Libro::findOrFail($this->editingId)->update($update);

        $this->closeEdit();
    }

    public function closeEdit(): void
    {
        $this->editingId = null;
        $this->editForm  = [
            'titulo'                  => '',
            'primer_parrafo'          => '',
            'titulo_es'               => '',
            'primer_parrafo_es'       => '',
            'activo'                  => true,
            'movimiento_literario_id' => '',
            'motivo_descarte'         => '',
        ];
    }

    public function render()
    {
        $query = Libro::with(['autor', 'movimientoLiterario'])
            ->when($this->search, function ($q) {
                // Grouped, so that the "or" does not cancel the other filters.
                $q->where(fn ($sub) => $sub
                    ->where('titulo', 'like', '%' . $this->search . '%')
                    ->orWhere('titulo_es', 'like', '%' . $this->search . '%'));
            })
            ->when($this->filtroFuente !== 'all', function ($q) {
                $q->where('fuente', $this->filtroFuente);
            })
            ->when($this->filtroActivo !== 'all', function ($q) {
                $q->where('activo', (bool) $this->filtroActivo);
            })
            ->orderBy($this->sortBy, $this->sortDir);

        $libros = $query->paginate(20);

        $stats = [
            'total'           => Libro::count(),
            'activos'         => Libro::where('activo', true)->count(),
            'descartados'     => Libro::where('activo', false)->whereNotNull('motivo_descarte')->count(),
            'standard_ebooks' => Libro::where('fuente', 'standard_ebooks')->count(),
            'gutenberg'       => Libro::where('fuente', 'gutenberg')->count(),
        ];

        $movimientos = MovimientoLiterario::orderBy('nombre')->get();

        return view('livewire.admin.libros', compact('libros', 'stats', 'movimientos'))
            ->layout('components.layouts.app');
    }
}
