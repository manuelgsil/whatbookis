<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    protected $table = 'autores';

    protected $fillable = [
        'nombre',
        'nacimiento',
        'fallecimiento',
        'nacionalidad',
        'biografia_corta',
        'movimiento_literario_id',
    ];

    public function movimientoLiterario(): BelongsTo
    {
        return $this->belongsTo(MovimientoLiterario::class, 'movimiento_literario_id');
    }

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'autor_id');
    }
}
