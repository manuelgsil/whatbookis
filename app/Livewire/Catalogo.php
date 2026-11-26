<?php

namespace App\Livewire;

use App\Models\Libro;
use App\Models\MovimientoLiterario;
use App\Models\Tema;
use Livewire\Component;
use Livewire\WithPagination;

class Catalogo extends Component
{
    use WithPagination;

    public string $busqueda         = '';
    public string $filtroMovimiento = '';
    public string $filtroSiglo      = '';
    public string $filtroTema       = '';

    public function updatingBusqueda(): void       { $this->resetPage(); }
    public function updatingFiltroMovimiento(): void { $this->resetPage(); }
    public function updatingFiltroSiglo(): void    { $this->resetPage(); }
    public function updatingFiltroTema(): void     { $this->resetPage(); }

    public function render()
    {
        $query = Libro::where('activo', true)
            ->with(['autor', 'movimientoLiterario', 'temas']);

        if ($this->busqueda) {
            $q = '%' . $this->busqueda . '%';
            $query->where(function ($sub) use ($q) {
                $sub->where('titulo', 'like', $q)
                    ->orWhere('titulo_es', 'like', $q)
                    ->orWhereHas('autor', fn($a) => $a->where('nombre', 'like', $q));
            });
        }

        if ($this->filtroMovimiento) {
            $query->where('movimiento_literario_id', $this->filtroMovimiento);
        }

        if ($this->filtroSiglo) {
            $query->whereRaw('FLOOR(anio_publicacion/100)+1 = ?', [$this->filtroSiglo]);
        }

        if ($this->filtroTema) {
            $query->whereHas('temas', fn($q) => $q->where('temas.id', $this->filtroTema));
        }

        $libros      = $query->orderBy('titulo')->paginate(24);
        $movimientos = MovimientoLiterario::orderBy('nombre')->get();
        $siglos      = Libro::selectRaw('FLOOR(anio_publicacion/100)+1 as siglo')
            ->whereNotNull('anio_publicacion')
            ->where('activo', true)
            ->groupBy('siglo')
            ->orderBy('siglo')
            ->pluck('siglo');
        $temas       = Tema::orderBy('nombre')->get();

        return view('livewire.catalogo', compact('libros', 'movimientos', 'siglos', 'temas'));
    }
}
