# Whatbookis

Juego web para aprender literatura en clase: lees el primer párrafo de una obra y adivinas cuál es. Pensado para profesores y alumnos de 3.º y 4.º de ESO y Bachillerato.

**[Probar la web](https://whatbookis-t3nw.onrender.com/)** (el servidor gratuito puede tardar cerca de medio minuto en despertar)

> En desarrollo. El modo para dar clase con un grupo todavía no existe.

## Qué hace

- **Juego** (`/juego`): 10 vidas, 5 aciertos para ganar y 3 pistas por libro. Modo libre, por categoría o por siglo.
- **Catálogo** (`/catalogo`): 1.277 libros, con búsqueda y filtros por movimiento, siglo y género.
- **Fichas** de libro, autor y movimiento literario, con su contexto histórico.
- **Administración** (`/admin/libros`): revisar, editar y descartar libros.

Los libros vienen de [Standard Ebooks](https://standardebooks.org/) y [Project Gutenberg](https://www.gutenberg.org/). Parte de las traducciones, clasificaciones y pistas se generó con DeepL e inteligencia artificial y está pendiente de revisión.

## Tecnología

Laravel 13, Livewire 3, Alpine.js y Tailwind CSS, sobre PHP 8.3. En producción usa el catálogo SQLite incluido en el repositorio y se despliega con Docker en Render.

## Desarrollo

Necesita PHP 8.3 con `pdo_sqlite`, Composer y Node 22.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
npm run build
php artisan serve
```

Para usar el catálogo incluido, pon `DB_CONNECTION=sqlite` en `.env` y quita `DB_DATABASE`.

```bash
php artisan test
```

## Documentación

- [Protocolo de trabajo](AGENTS.md)
- [Contexto técnico](docs/AI_HANDOFF.md)
- [Arquitectura](docs/ARQUITECTURA.md)
- [Tareas](odd/tasks/)
