<?php

namespace App\Livewire;

use App\Models\Libro;
use App\Models\Tema;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class Juego extends Component
{
    // Estados: configurando | jugando | acierto | contexto | derrota | victoria
    public string $estado = 'configurando';

    public function mount(?int $libro = null): void
    {
        if ($libro) {
            $model = Libro::with(['autor.movimientoLiterario', 'temas', 'pistas', 'movimientoLiterario'])
                ->where('activo', true)
                ->find($libro);
            if ($model) {
                $this->libro    = $model;
                $this->estado   = 'jugando';
                $this->prepararPistas();
                session()->push(self::SESSION_KEY, $model->id);
            }
        }
    }

    // Configuración de partida
    public string $filtroTipo    = 'libre';   // libre | categoria | epoca
    public ?string $filtroValor  = null;

    // Estado del juego
    public ?Libro $libro         = null;
    public string $respuesta     = '';
    public int    $vidas         = 10;
    public int    $aciertos      = 0;
    public array  $pistasDesbloqueadas = [false, false, false];
    public bool   $mostrarTraduccion   = false;
    public bool   $seMaRindio         = false;
    public array  $pistas             = [];

    const MAX_ACIERTOS = 5;
    const SESSION_KEY  = 'juego_libros_vistos';

    public function updatedFiltroTipo(): void
    {
        $this->filtroValor = null;
        $this->resetValidation();
    }

    public function updatedFiltroValor(): void
    {
        $this->resetValidation();
    }

    public function iniciarPartida(): void
    {
        $this->vidas    = 10;
        $this->aciertos = 0;
        session()->forget(self::SESSION_KEY);
        $this->cargarLibro();
    }

    public function cargarLibro(): void
    {
        $vistos = session(self::SESSION_KEY, []);

        $query = $this->queryConFiltro()->whereNotIn('id', $vistos);
        $libro = $query->inRandomOrder()->first();

        if (! $libro) {
            session()->forget(self::SESSION_KEY);
            $libro = $this->queryConFiltro()->inRandomOrder()->first();
        }

        if (! $libro) {
            $this->estado = 'configurando';
            $this->addError('filtroValor', 'No hay libros para esta selección. Prueba con otra.');

            return;
        }

        $this->libro               = $libro;
        $this->respuesta           = '';
        $this->pistasDesbloqueadas = [false, false, false];
        $this->mostrarTraduccion   = false;
        $this->seMaRindio          = false;
        $this->pistas              = [];
        $this->estado              = 'jugando';

        session()->push(self::SESSION_KEY, $libro->id);
        $this->prepararPistas();
    }

    private function queryConFiltro(): Builder
    {
        $query = Libro::where('activo', true)
            ->whereNotNull('primer_parrafo')
            ->with(['autor.movimientoLiterario', 'temas', 'pistas', 'movimientoLiterario']);

        match ($this->filtroTipo) {
            'categoria' => $query->whereHas('temas', fn($q) =>
                $q->where('categoria', $this->filtroValor)
            ),
            'epoca' => $query->delSiglo((int) $this->filtroValor),
            default => null,
        };

        return $query;
    }

    private function prepararPistas(): void
    {
        $temas = $this->libro->temas->pluck('nombre_es')->filter()->join(', ')
            ?: $this->libro->temas->pluck('nombre')->filter()->join(', ');

        $this->pistas = [
            ['etiqueta' => 'Temas',  'contenido' => $temas ?: null],
            ['etiqueta' => 'Autor',  'contenido' => $this->libro->autor?->nombre],
            ['etiqueta' => 'Pista',  'contenido' => $this->libro->pistas->firstWhere('tipo', 'ia')?->contenido],
        ];
    }

    public function adivinar(): void
    {
        if ($this->estado !== 'jugando' || ! $this->libro) return;

        $respuesta = trim($this->respuesta);
        if (! $respuesta) return;

        if ($this->esCorrecta($respuesta)) {
            $this->aciertos++;
            if ($this->aciertos >= self::MAX_ACIERTOS) {
                $this->estado = 'victoria';
                session()->forget(self::SESSION_KEY);
            } else {
                $this->estado = 'contexto';
            }
        } else {
            $this->vidas--;
            if ($this->vidas <= 0) $this->estado = 'derrota';
        }

        $this->respuesta = '';
    }

    public function rendirse(): void
    {
        if ($this->estado !== 'jugando') return;
        $this->vidas--;
        $this->seMaRindio = true;
        if ($this->vidas <= 0) {
            $this->estado = 'derrota';
        } else {
            $this->estado = 'contexto';
        }
    }

    public function desbloquearPista(int $index): void
    {
        if (isset($this->pistasDesbloqueadas[$index])) {
            $this->pistasDesbloqueadas[$index] = true;
        }
    }

    public function toggleTraduccion(): void
    {
        $this->mostrarTraduccion = ! $this->mostrarTraduccion;
    }

    public function siguiente(): void
    {
        $this->cargarLibro();
    }

    public function volver(): void
    {
        session()->forget(self::SESSION_KEY);
        $this->estado      = 'configurando';
        $this->filtroTipo  = 'libre';
        $this->filtroValor = null;
        $this->libro       = null;
    }

    private function esCorrecta(string $respuesta): bool
    {
        $respuestaNorm = $this->normalizar($respuesta);

        foreach (array_filter([$this->libro->titulo, $this->libro->titulo_es]) as $titulo) {
            $tituloNorm = $this->normalizar($titulo);

            // Coincidencia exacta tras normalizar
            if ($respuestaNorm === $tituloNorm) return true;

            // similar_text: tolerancia porcentual
            similar_text($respuestaNorm, $tituloNorm, $pct);
            if ($pct >= 75) return true;

            // Levenshtein: 1 error permitido por cada 6 caracteres del título
            $maxErrores = max(1, (int) floor(mb_strlen($tituloNorm) / 6));
            if (levenshtein($respuestaNorm, $tituloNorm) <= $maxErrores) return true;
        }

        return false;
    }

    private function normalizar(string $texto): string
    {
        // Minúsculas y sin espacios extra
        $texto = mb_strtolower(trim($texto));

        // Eliminar tildes para comparación (Don Quijote == Don Quijote)
        $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);

        // Eliminar artículos iniciales comunes (The Great Gatsby == Great Gatsby)
        foreach (['the ', 'a ', 'an ', 'el ', 'la ', 'los ', 'las ', 'un ', 'una '] as $art) {
            if (str_starts_with($texto, $art)) {
                $texto = substr($texto, strlen($art));
                break;
            }
        }

        return trim($texto);
    }

    public function render()
    {
        $categorias  = [];
        $epocas      = [];
        $otrosLibros = collect();

        if ($this->estado === 'configurando') {
            $categorias = \App\Models\Tema::CATEGORIAS;

            $epocas = Libro::totalPorSiglo();
        }

        if ($this->estado === 'contexto' && $this->libro?->autor_id) {
            $otrosLibros = Libro::where('autor_id', $this->libro->autor_id)
                ->where('id', '!=', $this->libro->id)
                ->where('activo', true)
                ->take(4)
                ->get();
        }

        return view('livewire.juego', compact('categorias', 'epocas', 'otrosLibros'));
    }
}
