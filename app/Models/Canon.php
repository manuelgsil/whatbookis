<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Canon extends Model
{
    protected $table = 'canon';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'ambito',
        'publico',
    ];

    protected $casts = [
        'publico' => 'boolean',
    ];

    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'canon_libro')->withPivot('orden')->orderByPivot('orden');
    }
}
