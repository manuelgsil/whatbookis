<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Coleccion extends Model
{
    protected $table = 'colecciones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'user_id',
        'publica',
    ];

    protected $casts = [
        'publica' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'coleccion_libro')->withPivot('orden')->orderByPivot('orden');
    }
}
