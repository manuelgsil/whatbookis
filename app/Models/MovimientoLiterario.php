<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MovimientoLiterario extends Model
{
    protected $table = 'movimientos_literarios';

    protected $fillable = [
        'nombre',
        'periodo',
        'descripcion',
        'contexto_historico',
    ];

    public function autores(): HasMany
    {
        return $this->hasMany(Autor::class, 'movimiento_literario_id');
    }

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'movimiento_literario_id');
    }
}
