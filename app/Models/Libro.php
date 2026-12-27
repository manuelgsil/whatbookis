<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    /**
     * Cover to show. Standard Ebooks does not let other sites display its images, so those books use the
     * copy that books:download-covers keeps, even while portada_url still has the original address.
     */
    protected function portada(): Attribute
    {
        return Attribute::get(fn () => str_starts_with($this->portada_url ?? '', 'https://standardebooks.org/')
            ? "/storage/covers/{$this->id}.jpg"
            : $this->portada_url);
    }

    /** Century XIX goes from 1801 to 1900. A range of years works the same on MySQL and SQLite. */
    #[Scope]
    protected function delSiglo(Builder $query, int $siglo): void
    {
        $query->whereBetween('anio_publicacion', [($siglo - 1) * 100 + 1, $siglo * 100]);
    }

    /** @return array<int, int> Active books per century, oldest first. */
    public static function totalPorSiglo(): array
    {
        return self::where('activo', true)
            ->whereNotNull('anio_publicacion')
            ->pluck('anio_publicacion')
            ->countBy(fn (int $anio) => (int) ceil($anio / 100))
            ->sortKeys()
            ->all();
    }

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
