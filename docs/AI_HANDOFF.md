# Whatbookis: AI handoff

What is true for every task. Task status lives only in `odd/tasks/`.

## Product

An educational web game for teachers and their students in Spain, from 3rd year of ESO to Bachillerato (ages 14 to 18; owner's decision, 2026-12-27): read the first paragraph of a book and guess its title. Around it, a catalogue and pages for books, authors and literary movements.

- Game rules: 10 lives, 5 correct answers win, 3 hints per book, fuzzy title matching.
- The interface is in Spanish. Code identifiers follow the existing Spanish domain names (`Libro`, `Autor`, `esCorrecta`).
- Production: https://whatbookis-t3nw.onrender.com/ (Render, Docker). The GitHub repository is **public**.

## Stack

Laravel 13, Livewire 3 (class components; Volt only in the Breeze auth pages), Alpine.js, Blade, Tailwind 3, Vite, PHPUnit 12, PHP 8.3.

| Where | Database |
|---|---|
| Local | MySQL (Laragon) |
| Tests | SQLite in memory |
| Production | `database/database.sqlite`, committed to the repository and copied into the image |

Code and migrations must therefore work on both MySQL and SQLite. The committed SQLite file was not created by the migrations: it has no foreign keys and none of the indexes or unique rules that they declare on `libros` and `autores`.

`render.yaml` uses the free plan and mounts no disk, so anything written in production (accounts, sessions in the database, games) is lost on a restart or a deploy.

## Code map

| Path | What |
|---|---|
| `app/Livewire/Juego.php` | The game: state, filters, fuzzy matching |
| `app/Livewire/{Catalogo,LibroShow,AutorShow,MovimientoShow}.php` | Public pages |
| `app/Livewire/Admin/Libros.php` | Admin, behind `auth` + `admin` |
| `app/Console/Commands/` | Data pipeline: import, translate, enrich (Ollama, Groq, DeepL) |
| `resources/views/components/layouts/app.blade.php` | Public layout |
| `docs/ARQUITECTURA.md` | Diagrams: routes, data model, pipeline |

## Hot spots (one owner at a time)

- `app/Livewire/Juego.php` and `resources/views/livewire/juego/`
- `resources/views/components/layouts/app.blade.php`
- `database/migrations/`
- `database/database.sqlite` (binary: two branches can never be merged)
- `composer.lock`, `package-lock.json`

## Commands

The `php` on the PATH of this PC is not 8.3. In Git Bash, first:

```bash
export PATH="/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64:$PATH"
```

| Goal | Command |
|---|---|
| All tests | `php artisan test` |
| One test | `php artisan test --filter=<Name>` |
| Build assets | `npm run build` |
| Check the cards | `node tools/factory-check.mjs` |
| Dependency alerts | `npm audit`, `php /c/laragon/bin/composer/composer.phar audit` |

A worktree needs its own `vendor/`, `node_modules/` and `.env`.

Tests that need books use the `Tests\UsesCatalogue` trait: it runs them on a throwaway copy of the committed catalogue.

## Rules

- No migration, import or enrichment command runs against the real database without the owner's OK. Work on a copy.
- Look for an existing Artisan command before writing a new one.
- Show covers with `<x-portada :libro="$libro" />`. Standard Ebooks blocks its images on other sites, so its covers are served from `storage/app/public/covers/<id>.jpg`.
- `env()` only inside `config/`. Never read, print or commit `.env` files.
- Colours and type: cream, wine and gold; Cormorant Garamond and Figtree. Dark mode uses the `.dark` class, never `prefers-color-scheme`. No emojis in the interface.
- Qwen through Ollama needs `/no_think` and a timeout of 120 s or more. Groq works in batches of 15 to 20 books.

## Data, measured on the committed SQLite (2026-12-27)

1,277 active books (870 Standard Ebooks, 407 Gutenberg in Spanish), 594 authors, 34 movements, 18 themes. Every active book has a difficulty; 436 are marked as canon.

Already complete, do not run again: movement expansion (old PQ-01) and difficulty (old PQ-03).

## History

`docs/archive/` is local only (ignored by git): the retired canvas workflow and the work of August and September 2026 that never reached this repository.
