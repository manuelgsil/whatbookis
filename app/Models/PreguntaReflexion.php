<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreguntaReflexion extends Model
{
    protected $table = 'preguntas_reflexion';

    protected $fillable = [
        'libro_id',
        'pregunta',
        'nivel',
    ];

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libro_id');
    }
}
