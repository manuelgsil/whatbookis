<?php

namespace Tests\Feature;

use App\Livewire\Catalogo;
use App\Livewire\Juego;
use App\Models\Libro;
use Livewire\Livewire;
use Tests\TestCase;
use Tests\UsesCatalogue;

class SiglosTest extends TestCase
{
    use UsesCatalogue;

    public function test_the_catalogue_filters_by_century(): void
    {
        $esperados = Libro::where('activo', true)->whereBetween('anio_publicacion', [1801, 1900])->count();

        $libros = Livewire::test(Catalogo::class)->set('filtroSiglo', '19')->viewData('libros');

        $this->assertGreaterThan(0, $esperados);
        $this->assertSame($esperados, $libros->total());
    }

    public function test_a_century_ends_in_its_round_year(): void
    {
        $libro = Libro::where('activo', true)->first();

        foreach ([1800 => 18, 1801 => 19, 1900 => 19, 1901 => 20] as $anio => $siglo) {
            $libro->update(['anio_publicacion' => $anio]);

            $this->assertTrue(Libro::delSiglo($siglo)->whereKey($libro->id)->exists(), "$anio belongs to century $siglo");
        }
    }

    public function test_the_game_offers_each_century_with_its_number_of_books(): void
    {
        $epocas = Livewire::test(Juego::class)->set('filtroTipo', 'epoca')->viewData('epocas');

        $this->assertSame(Libro::where('activo', true)->whereNotNull('anio_publicacion')->count(), array_sum($epocas));
        foreach ($epocas as $siglo => $total) {
            $this->assertSame($total, Libro::where('activo', true)->delSiglo($siglo)->count());
        }
    }

    public function test_the_game_starts_with_a_book_of_the_chosen_century(): void
    {
        $juego = Livewire::test(Juego::class)
            ->set('filtroTipo', 'epoca')
            ->set('filtroValor', '19')
            ->call('iniciarPartida')
            ->assertSet('estado', 'jugando');

        $this->assertThat($juego->get('libro')->anio_publicacion, $this->logicalAnd(
            $this->greaterThan(1800),
            $this->lessThanOrEqual(1900),
        ));
    }

    public function test_a_match_without_books_does_not_start(): void
    {
        Livewire::test(Juego::class)
            ->set('filtroTipo', 'categoria')
            ->set('filtroValor', 'no_ficcion')
            ->call('iniciarPartida')
            ->assertSet('estado', 'configurando')
            ->assertSee('No hay libros para esta selección');
    }

    public function test_free_and_category_matches_still_start(): void
    {
        Livewire::test(Juego::class)->call('iniciarPartida')->assertSet('estado', 'jugando');

        Livewire::test(Juego::class)
            ->set('filtroTipo', 'categoria')
            ->set('filtroValor', 'aventura')
            ->call('iniciarPartida')
            ->assertSet('estado', 'jugando');
    }

    public function test_changing_the_mode_clears_the_choice_and_the_message(): void
    {
        Livewire::test(Juego::class)
            ->set('filtroTipo', 'categoria')
            ->set('filtroValor', 'no_ficcion')
            ->call('iniciarPartida')
            ->set('filtroTipo', 'epoca')
            ->assertSet('filtroValor', null)
            ->assertDontSee('No hay libros para esta selección');
    }

    public function test_choosing_again_clears_the_message(): void
    {
        Livewire::test(Juego::class)
            ->set('filtroTipo', 'categoria')
            ->set('filtroValor', 'no_ficcion')
            ->call('iniciarPartida')
            ->set('filtroValor', 'aventura')
            ->assertDontSee('No hay libros para esta selección')
            ->call('iniciarPartida')
            ->assertSet('estado', 'jugando');
    }
}
