<?php

namespace App\Livewire;

use App\Models\Autor;
use App\Models\Libro;
use Livewire\Component;

class AutorShow extends Component
{
    public Autor $autor;

    public function mount(Autor $autor): void
    {
        $this->autor = $autor->load(['movimientoLiterario']);
    }

    public function render()
    {
        $libros = Libro::where('autor_id', $this->autor->id)
            ->where('activo', true)
            ->with('temas')
            ->orderBy('anio_publicacion')
            ->get();

        $contemporaneos = collect();
        if ($this->autor->movimiento_literario_id) {
            $contemporaneos = Autor::where('movimiento_literario_id', $this->autor->movimiento_literario_id)
                ->where('id', '!=', $this->autor->id)
                ->whereHas('libros', fn($q) => $q->where('activo', true))
                ->take(6)
                ->get();
        }

        return view('livewire.autor-show', compact('libros', 'contemporaneos'));
    }
}
