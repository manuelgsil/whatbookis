<?php

namespace App\Livewire;

use App\Models\MovimientoLiterario;
use App\Models\Libro;
use Livewire\Component;

class MovimientoShow extends Component
{
    public MovimientoLiterario $movimiento;

    public function mount(MovimientoLiterario $movimiento): void
    {
        $this->movimiento = $movimiento->load(['autores']);
    }

    public function render()
    {
        $autores = $this->movimiento->autores()
            ->whereHas('libros', fn($q) => $q->where('activo', true))
            ->withCount(['libros' => fn($q) => $q->where('activo', true)])
            ->orderByDesc('libros_count')
            ->get();

        $libros = Libro::where('movimiento_literario_id', $this->movimiento->id)
            ->where('activo', true)
            ->with(['autor', 'temas'])
            ->orderBy('anio_publicacion')
            ->get();

        return view('livewire.movimiento-show', compact('autores', 'libros'));
    }
}
