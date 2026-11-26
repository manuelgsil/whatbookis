<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    protected $fillable = [
        'titulo',
        'titulo_es',
        'primer_parrafo',
        'primer_parrafo_es',
        'anio_publicacion',
        'portada_url',
        'sinopsis',
        'fuente',
        'fuente_id',
        'idioma_original',
        'autor_id',
        'movimiento_literario_id',
        'activo',
        'motivo_descarte',
        'dificultad',
        'es_canon',
        'corriente',
    ];

    protected $casts = [
        'activo'   => 'boolean',
        'es_canon' => 'boolean',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }

    public function movimientoLiterario(): BelongsTo
    {
        return $this->belongsTo(MovimientoLiterario::class, 'movimiento_literario_id');
    }

    public function pistas(): HasMany
    {
        return $this->hasMany(Pista::class, 'libro_id');
    }

    public function temas(): BelongsToMany
    {
        return $this->belongsToMany(Tema::class, 'libro_tema');
    }

    public function colecciones(): BelongsToMany
    {
        return $this->belongsToMany(Coleccion::class, 'coleccion_libro')->withPivot('orden');
    }

    public function canon(): BelongsToMany
    {
        return $this->belongsToMany(Canon::class, 'canon_libro')->withPivot('orden');
    }

    public function preguntasReflexion(): HasMany
    {
        return $this->hasMany(PreguntaReflexion::class, 'libro_id');
    }
}
