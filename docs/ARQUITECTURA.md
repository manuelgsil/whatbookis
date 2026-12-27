# Arquitectura — Whatbookis

> Diagramas de arquitectura. El estado de las tareas está en `odd/tasks/` y los comandos y
> reglas en `docs/AI_HANDOFF.md`. En local se usa MySQL; en producción, el SQLite versionado.
> Los estados "PENDIENTE" o "EN CURSO" de los diagramas son de marzo de 2026 y ya no valen.

---

## Modelo de datos

```mermaid
erDiagram
    movimientos_literarios {
        int id
        string nombre
        string periodo
        int periodo_inicio
        int periodo_fin
        string ambito
        json obras_clave
        json autores_clave
        text descripcion
        text contexto_historico
    }

    autores {
        int id
        string nombre
        int nacimiento
        int fallecimiento
        string nacionalidad
        text biografia_corta
        int movimiento_literario_id
    }

    libros {
        int id
        string titulo
        string titulo_es
        text primer_parrafo
        text primer_parrafo_es
        int anio_publicacion
        string portada_url
        string fuente
        string fuente_id
        string idioma_original
        tinyint dificultad
        bool es_canon
        string corriente
        bool activo
        string motivo_descarte
        int autor_id
        int movimiento_literario_id
    }

    pistas {
        int id
        int libro_id
        string tipo
        text contenido
    }

    temas {
        int id
        string nombre
        string categoria
    }

    canon {
        int id
        string nombre
        string slug
        text descripcion
        string ambito
        bool publico
    }

    preguntas_reflexion {
        int id
        int libro_id
        text pregunta
        string nivel
    }

    users {
        int id
        string name
        string email
        bool is_admin
    }

    movimientos_literarios ||--o{ autores : "tiene"
    autores ||--o{ libros : "escribe"
    movimientos_literarios ||--o{ libros : "clasifica"
    libros ||--o{ pistas : "tiene"
    libros }o--o{ temas : "libro_tema"
    libros }o--o{ canon : "canon_libro"
    libros ||--o{ preguntas_reflexion : "tiene"
```

---

## Componentes Livewire (lógica + vista)

```mermaid
flowchart LR
    subgraph Livewire["⚡ Livewire Components"]
        direction TB

        subgraph Publico["Público"]
            J["Juego.php\napp/Livewire/Juego.php\n─────────────────\nEstados: configurando │ jugando\ncontexto │ victoria │ derrota\n10 vidas, 5 aciertos\nFuzzy matching\nFiltros: libre│categoría│época"]
            C["Catalogo.php\napp/Livewire/Catalogo.php\n─────────────────\nBúsqueda live\nFiltros fuente/movimiento\nPaginación"]
            LS["LibroShow.php\n─────────────\nDetalle libro\nPistas, autor, movimiento"]
            AS["AutorShow.php\n─────────────\nBio + obras del autor"]
            MS["MovimientoShow.php\n─────────────────\nContexto histórico\nLibros del movimiento"]
        end

        subgraph Admin["🔒 Admin (auth + is_admin)"]
            AL["Admin/Libros.php\n─────────────────\nTabla paginada\nModal edición completo\nToggle activo\nReactivar descartados\nFiltros fuente/estado"]
        end

        subgraph Auth2["Auth (Breeze)"]
            LF["Login, Register\nForgotPassword\nResetPassword\nVerifyEmail"]
        end
    end

    subgraph Views["🖼️ Vistas Blade"]
        JV["livewire/juego.blade.php"]
        CV["livewire/catalogo.blade.php"]
        LSV["livewire/libro-show.blade.php"]
        ASV["livewire/autor-show.blade.php"]
        MSV["livewire/movimiento-show.blade.php"]
        ALV["livewire/admin/libros.blade.php"]
        Layout["components/layouts/app.blade.php\n────────────────────────\nNav + footer\nDark mode toggle (Alpine)\nCormorant Garamond + Figtree"]
    end

    J --- JV
    C --- CV
    LS --- LSV
    AS --- ASV
    MS --- MSV
    AL --- ALV
```

---

## Comandos Artisan — Pipeline de datos

```mermaid
flowchart TD
    subgraph Importacion["📥 Importación"]
        SE["books:import-standard-ebooks\n873 libros, GitHub API + OPF XML"]
        GB["books:import-gutenberg\n426 libros, scripts/libros_es.json"]
    end

    subgraph Traduccion["🌍 Traducción"]
        TR["books:translate\nDeepL API EN→ES\n146 pendientes"]
    end

    subgraph EnriquecimientoBase["🔧 Enriquecimiento base"]
        DC["books:download-covers\nThumbnails → storage/public/covers/"]
        AE["autores:enrich\nOllama llama3.1\nbio + fechas + nacionalidad"]
        TC["temas:categorizar\nKeywords → tabla temas"]
        EY["books:enrich-year\nOllama llama3.1\ninfiere anio_publicacion"]
    end

    subgraph EnriquecimientoIA["🤖 Enriquecimiento IA"]
        GH["books:generate-hints\nOllama llama3.1\nPista críptica (tipo='ia')"]
        EA["books:enrich-ai\nGroq API\nmovimientos + categorías"]
    end

    subgraph PipelineQwen["⚡ Pipeline Qwen3.5:9b (en curso)"]
        ME["movimientos:expand --seed\n✅ HECHO — 34 movimientos sembrados"]
        MQ["movimientos:expand\n🔄 EN CURSO — obras_clave + autores_clave"]
        BC["books:classify --all --screen\n⏳ PENDIENTE\nScreening aptitud + clasificación\nen UNA sola llamada Qwen"]
        BD["books:difficulty --all\n⏳ PENDIENTE\nDificultad 1-5 por libro"]
        BRQ["books:reflection-questions --all\n⏳ PENDIENTE\n3 preguntas por libro (bachillerato)"]
    end

    SE --> TR
    GB --> TR
    TR --> DC
    TR --> AE
    TR --> TC
    TR --> EY
    EY --> GH
    AE --> EA
    ME --> MQ
    MQ --> BC
    BC --> BD
    BD --> BRQ
```

---

## Servicios externos y modelos IA

```mermaid
flowchart LR
    subgraph Local["💻 Local (Laragon)"]
        PHP["PHP 8.3\n/c/laragon/bin/php/..."]
        MySQL["MySQL\nbookrefactorlaravel"]
        Ollama["Ollama\nlocalhost:11434"]
        Ollama --> L31["llama3.1\nhints + autores + años"]
        Ollama --> Q35["qwen3.5:9b ⭐\nclasificación literaria\n/no_think + timeout 120s"]
        Ollama --> G34["gemma3:4b"]
        Ollama --> NE["nomic-embed-text"]
    end

    subgraph Cloud["☁️ APIs Cloud"]
        DeepL["DeepL Free\nEN→ES traducción"]
        Groq["Groq API\nbooks:enrich-ai"]
        BunnyFonts["fonts.bunny.net\nCormorant Garamond\nFigtree"]
        GitHubAPI["GitHub API\nStandard Ebooks\nimport"]
        Gutendex["Gutendex / scripts/\nlibros_es.json (ausente)"]
    end
```

---

## Estructura de archivos clave

```
bookRefactorLaravel/
│
├── app/
│   ├── Console/Commands/          ← 14 comandos Artisan
│   │   ├── ImportStandardEbooks.php
│   │   ├── ImportGutenberg.php
│   │   ├── TranslateBooks.php
│   │   ├── EnrichBooksAi.php      ← Groq
│   │   ├── GenerateHints.php      ← Ollama llama3.1
│   │   ├── EnrichBooksYear.php    ← Ollama llama3.1
│   │   ├── EnrichAutoresOllama.php
│   │   ├── DownloadCovers.php
│   │   ├── CategorizeTemas.php
│   │   ├── ExpandMovimientos.php  ← Qwen3.5 ⭐
│   │   ├── ClassifyBooks.php      ← Qwen3.5 ⭐ (--screen)
│   │   ├── EnrichBooksDifficulty.php ← Qwen3.5 ⭐
│   │   ├── EnrichBooksTituloEs.php ← Wikipedia (langlinks EN→ES)
│   │   └── GenerateReflectionQuestions.php ← Qwen3.5 ⭐
│   │
│   ├── Http/Middleware/
│   │   └── AdminMiddleware.php
│   │
│   ├── Livewire/
│   │   ├── Admin/Libros.php       ← Panel admin
│   │   ├── Juego.php              ← Juego principal
│   │   ├── Catalogo.php
│   │   ├── LibroShow.php
│   │   ├── AutorShow.php
│   │   └── MovimientoShow.php
│   │
│   ├── Models/
│   │   ├── Libro.php              ← fillable incluye dificultad, es_canon, corriente, motivo_descarte
│   │   ├── Autor.php
│   │   ├── MovimientoLiterario.php
│   │   ├── Pista.php
│   │   ├── Tema.php
│   │   ├── Coleccion.php
│   │   ├── PreguntaReflexion.php
│   │   └── User.php
│   │
│   └── helpers.php                ← función roman() para siglos romanos
│
├── database/migrations/           ← 17 migraciones
│   └── (ver diagrama de BD)
│
├── resources/
│   ├── css/app.css                ← Variables CSS Opción A (crema/vino/dorado)
│   ├── js/app.js
│   └── views/
│       ├── inicio.blade.php       ← Stats dinámicas, SVG Don Quijote, dark mode .dark
│       ├── components/layouts/
│       │   └── app.blade.php      ← Layout global, nav, dark toggle Alpine
│       └── livewire/
│           ├── juego.blade.php
│           ├── catalogo.blade.php
│           ├── libro-show.blade.php
│           ├── autor-show.blade.php
│           ├── movimiento-show.blade.php
│           └── admin/libros.blade.php
│
├── routes/web.php                 ← 7 rutas públicas + admin + auth
├── scripts/                       ← ⚠️ VACÍO. books:import-gutenberg espera
│                                     scripts/libros_es.json (--file), que no
│                                     existe: ese comando no puede correr hoy.
├── AGENTS.md                      ← Protocolo de agentes
├── odd/tasks/                     ← Una tarjeta por tarea
└── ARQUITECTURA.md                ← Este archivo
```

---

## Paleta y tipografía (Opción A)

```
Cormorant Garamond ─── Display / Títulos / Headings
Figtree            ─── Cuerpo / UI / Párrafos

#F5F0E8  crema     ── fondo principal
#1C1410  tinta     ── texto
#7B2D3E  vino      ── primario / botones / acentos
#B8860B  dorado    ── acento decorativo / separadores
#EDE8DC  cálido    ── fondo secundario / secciones
#C8BFB0  borde     ── líneas y separadores

Dark mode: clase .dark en <html> (Alpine toggle)
NO usar @media (prefers-color-scheme: dark)
```
