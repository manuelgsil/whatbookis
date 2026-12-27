<?php

namespace Tests\Feature;

use App\Livewire\Catalogo;
use App\Livewire\Juego;
use App\Models\Libro;
use Livewire\Livewire;
use Tests\TestCase;
use Tests\UsesCatalogue;

class PortadasTest extends TestCase
{
    use UsesCatalogue;

    public function test_every_standard_ebooks_cover_is_served_from_this_site(): void
    {
        $libros = Libro::where('activo', true)->where('fuente', 'standard_ebooks')->whereNotNull('portada_url')->get();

        $this->assertNotEmpty($libros);
        foreach ($libros as $libro) {
            $this->assertStringStartsWith('/storage/covers/', $libro->portada);
            $this->assertFileExists(storage_path('app/public/covers/' . basename($libro->portada)));
        }
    }

    public function test_other_covers_keep_their_address(): void
    {
        foreach (['/storage/covers/1.jpg', 'https://www.gutenberg.org/cache/epub/1/pg1.cover.medium.jpg', null] as $url) {
            $this->assertSame($url, (new Libro(['fuente' => 'gutenberg', 'portada_url' => $url]))->portada);
        }
    }

    public function test_the_catalogue_shows_title_and_author_behind_every_cover(): void
    {
        $libro = Libro::where('activo', true)->whereNotNull('autor_id')->first();
        $libro->update(['titulo' => 'zzz-marker', 'portada_url' => null]);

        Livewire::test(Catalogo::class)
            ->set('busqueda', 'zzz-marker')
            ->assertSeeHtml('data-portada-texto')
            ->assertDontSeeHtml('<img');
    }

    public function test_pages_with_covers_render(): void
    {
        $libro = Libro::where('activo', true)->whereNotNull('autor_id')->whereNotNull('movimiento_literario_id')->first();

        $this->get(route('libros.show', $libro))->assertOk()->assertSee('data-portada-texto', false);
        $this->get(route('autores.show', $libro->autor_id))->assertOk()->assertSee('data-portada-texto', false);
        $this->get(route('movimientos.show', $libro->movimiento_literario_id))->assertOk()->assertSee('data-portada-texto', false);
    }

    public function test_the_game_shows_the_cover_after_each_book(): void
    {
        Livewire::test(Juego::class)
            ->call('iniciarPartida')
            ->assertDontSeeHtml('data-portada-texto')
            ->call('rendirse')
            ->assertSet('estado', 'contexto')
            ->assertSeeHtml('data-portada-texto');
    }
}
