<?php

namespace App\Livewire;

use App\Models\Libro;
use Livewire\Component;

class LibroShow extends Component
{
    public Libro $libro;
    public bool $mostrarTraduccion = false;

    public function mount(Libro $libro): void
    {
        // A discarded book is not listed anywhere, so its address must not work either.
        abort_unless($libro->activo, 404);

        $this->libro = $libro->load(['autor.movimientoLiterario', 'movimientoLiterario', 'temas', 'pistas']);
    }

    public function toggleTraduccion(): void
    {
        $this->mostrarTraduccion = ! $this->mostrarTraduccion;
    }

    public function render()
    {
        $movimiento = $this->libro->movimientoLiterario ?? $this->libro->autor?->movimientoLiterario;

        $relacionados = Libro::where('id', '!=', $this->libro->id)
            ->where('activo', true)
            ->where(function ($q) use ($movimiento) {
                if ($movimiento) {
                    $q->where('movimiento_literario_id', $movimiento->id);
                } elseif ($this->libro->autor_id) {
                    $q->where('autor_id', $this->libro->autor_id);
                }
            })
            ->with('autor')
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('livewire.libro-show', compact('movimiento', 'relacionados'));
    }
}
