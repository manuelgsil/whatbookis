<?php

namespace Tests\Feature;

use App\Models\Libro;
use Tests\TestCase;
use Tests\UsesCatalogue;

class PublicPagesTest extends TestCase
{
    use UsesCatalogue;

    public function test_the_landing_page_includes_its_own_styles(): void
    {
        $this->get('/')->assertOk()->assertSee('.wbi-btn-primary {', false);
    }

    public function test_an_active_book_has_a_public_page(): void
    {
        $this->get(route('libros.show', Libro::where('activo', true)->first()))->assertOk();
    }

    public function test_a_discarded_book_has_no_public_page(): void
    {
        $this->get(route('libros.show', Libro::where('activo', false)->first()))->assertNotFound();
    }
}
