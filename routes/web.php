<?php

use App\Livewire\Juego;
use App\Livewire\AutorShow;
use App\Livewire\MovimientoShow;
use App\Livewire\LibroShow;
use App\Livewire\Catalogo;
use App\Livewire\Admin\Libros as AdminLibros;
use App\Models\Autor;
use App\Models\Libro;
use App\Models\MovimientoLiterario;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'totalLibros'      => Libro::where('activo', true)->count(),
        'totalAutores'     => Autor::count(),
        'totalMovimientos' => MovimientoLiterario::count(),
    ]);
})->name('inicio');
Route::get('/juego', Juego::class)->name('juego');
Route::get('/catalogo', Catalogo::class)->name('catalogo');
Route::get('/libros/{libro}', LibroShow::class)->name('libros.show');
Route::get('/autores/{autor}', AutorShow::class)->name('autores.show');
Route::get('/movimientos/{movimiento}', MovimientoShow::class)->name('movimientos.show');

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/libros', AdminLibros::class)->name('libros.index');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
