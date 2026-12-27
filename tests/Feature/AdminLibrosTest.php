<?php

namespace Tests\Feature;

use App\Livewire\Admin\Libros;
use App\Models\Libro;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;
use Tests\UsesCatalogue;

class AdminLibrosTest extends TestCase
{
    use UsesCatalogue;

    public function test_search_respects_the_source_filter(): void
    {
        Libro::where('fuente', 'gutenberg')->first()->update(['titulo' => 'zzz-marker']);
        Libro::where('fuente', 'standard_ebooks')->first()->update(['titulo' => 'zzz-marker']);

        $libros = Livewire::test(Libros::class)
            ->set('search', 'zzz-marker')
            ->set('filtroFuente', 'gutenberg')
            ->viewData('libros');

        $this->assertSame(['gutenberg'], $libros->pluck('fuente')->all());
    }

    public function test_search_respects_the_status_filter(): void
    {
        Libro::where('activo', true)->first()->update(['titulo' => 'zzz-marker']);
        Libro::where('activo', false)->first()->update(['titulo' => 'zzz-marker']);

        $libros = Livewire::test(Libros::class)
            ->set('search', 'zzz-marker')
            ->set('filtroActivo', '1')
            ->viewData('libros');

        $this->assertSame([true], $libros->pluck('activo')->all());
    }

    public function test_it_sorts_only_by_the_allowed_columns(): void
    {
        Livewire::test(Libros::class)
            ->call('sortBy', 'motivo_descarte')
            ->assertSet('sortBy', 'titulo')
            ->assertSet('sortDir', 'asc')
            ->call('sortBy', 'anio_publicacion')
            ->assertSet('sortBy', 'anio_publicacion')
            ->call('sortBy', 'anio_publicacion')
            ->assertSet('sortDir', 'desc');
    }

    public function test_the_browser_cannot_set_the_sort_directly(): void
    {
        foreach (['sortBy' => 'motivo_descarte', 'sortDir' => 'x'] as $property => $value) {
            try {
                Livewire::test(Libros::class)->set($property, $value);
                $this->fail("$property accepted a value from the browser");
            } catch (CannotUpdateLockedPropertyException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
