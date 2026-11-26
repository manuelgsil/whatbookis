<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tema extends Model
{
    protected $fillable = [
        'nombre',
        'nombre_es',
        'categoria',
    ];

    const CATEGORIAS = [
        'ficcion'        => 'Ficción',
        'misterio'       => 'Misterio',
        'aventura'       => 'Aventura',
        'romance'        => 'Romance',
        'ciencia_ficcion' => 'Ciencia ficción',
        'terror'         => 'Terror',
        'historico'      => 'Histórico',
        'humor'          => 'Humor',
        'poesia'         => 'Poesía',
        'infantil'       => 'Infantil',
        'filosofia'      => 'Filosofía',
        'biografia'      => 'Biografía',
        'drama'          => 'Drama',
        'no_ficcion'     => 'No ficción',
    ];

    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'libro_tema');
    }
}
