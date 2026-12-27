# Modelo de datos: propuesta

Borrador del 2026-12-27 para la tarjeta `DB-01`. No está aprobado ni implementado. Las cifras salen del SQLite versionado.

## Para quién es

Un profesor que lo usa en clase para que sus alumnos aprendan literatura. El modelo tiene que permitir este recorrido:

1. Elige una lista preparada o crea la suya, según el nivel del grupo.
2. Abre una sesión y proyecta un código.
3. Los alumnos entran con el código y un apodo, sin cuenta ni correo.
4. Cada ronda muestra un texto y una pregunta que se puede contestar sin haber leído el libro: época, movimiento, autor o título entre cuatro opciones. Escribir el título queda como modo experto.
5. Después de cada ronda se explica la respuesta: qué pistas del texto la delataban.
6. El profesor ve qué falló el grupo y qué repasar.

## Qué falla hoy

| Problema | Evidencia |
|---|---|
| La base de producción no aplica reglas | Ninguna clave foránea en ninguna tabla. Los datos están enteros: no hay referencias rotas |
| `libros` mezcla la obra, su texto, su traducción y su procedencia | `titulo`/`titulo_es`, `primer_parrafo`/`primer_parrafo_es`, `fuente` y `portada_url` en la misma fila |
| El movimiento se guarda dos veces y no coincide | En 817 de los 1.277 libros activos, el del libro es distinto del de su autor |
| Autores repetidos | 10 parejas, como "Charles Dickens" y "Dickens, Charles" |
| Obras repetidas o partidas en tomos | 4 parejas, como "Gloria (primera parte)" y "(segunda parte)" |
| Un solo autor por libro | No admite coautores. 11 libros no tienen autor |
| `corriente` es texto libre | 376 valores distintos; 104 aparecen en más de un movimiento |
| El canon está en dos sitios | `libros.es_canon` tiene 436 libros; las tablas `canon` y `canon_libro` están vacías |
| Las categorías están en dos sitios | `temas` tiene 18; `Tema::CATEGORIAS`, 14. Cuatro no se pueden elegir y "No ficción" no tiene libros |
| Las pistas de tema y autor están previstas en `pistas`, pero el juego las calcula | Solo hay filas de tipo `ia` |
| `obras_clave` es una lista de texto escrita por una IA y sin relación con los libros | En Ilustración figura "Cien años de soledad" |
| No hay dónde guardar partidas | No existe ninguna tabla |

## Propuesta

La idea central: lo que se adivina es una **obra**. Un texto en un idioma, con su procedencia, es una **edición** de esa obra.

```mermaid
erDiagram
    movimientos ||--o{ obras : clasifica
    obras ||--|{ ediciones : "se lee en"
    obras ||--|{ titulos : "se acepta como"
    obras ||--o{ autor_obra : ""
    autores ||--o{ autor_obra : ""
    obras ||--o{ obra_tema : ""
    temas ||--o{ obra_tema : ""
    obras ||--o{ pistas : tiene
    obras ||--o{ preguntas : tiene
    listas ||--o{ lista_obra : ""
    obras ||--o{ lista_obra : ""
    users ||--o{ listas : crea
    users |o--o{ partidas : juega
    listas |o--o{ partidas : "se juega con"
    listas ||--o{ sesiones : "se usa en"
    users ||--o{ sesiones : abre
    sesiones |o--o{ partidas : agrupa
    partidas ||--|{ rondas : tiene
    obras ||--o{ rondas : "se adivina en"

    obras {
        int id
        int movimiento_id
        string idioma_original
        int anio
        int dificultad
        bool activa
        string motivo_descarte
    }
    ediciones {
        int obra_id
        string idioma
        text primer_parrafo
        string origen "original o traduccion"
        string fuente
        string fuente_id
        string portada
    }
    titulos {
        int obra_id
        string idioma
        string titulo
        bool principal
    }
    autores {
        string nombre
        string nombre_orden
        int nacimiento
        int fallecimiento
    }
    listas {
        int user_id
        string tipo "canon o clase"
        string nombre
        string nivel
    }
    sesiones {
        int user_id
        int lista_id
        string codigo
        datetime caduca
    }
    partidas {
        int user_id
        int sesion_id
        int lista_id
        string apodo
        string estado
        int vidas
    }
    rondas {
        int partida_id
        int obra_id
        string pregunta "epoca, movimiento, autor o titulo"
        string respuesta
        string resultado
        int pistas_usadas
    }
```

## Decisiones

1. **El movimiento es de la obra.** El de un autor se deduce de sus obras: 51 autores tienen obras de varios movimientos.
2. **`titulos` alimenta al juego.** Acepta el título original, el español y los alternativos sin columnas nuevas.
3. **Canon y colecciones son lo mismo:** una lista ordenada de obras. `es_canon` pasa a ser la primera lista.
4. **`temas` es la única lista de categorías.** Desaparece la constante de PHP.
5. **`corriente` no se migra como tabla.** Se conserva como texto hasta depurarla.
6. **`obras_clave` no se publica** hasta revisarla; después se enlaza con obras reales.
7. **El siglo se calcula por rango de años** (1801 a 1900), que usa índices y funciona igual en cualquier base.
8. **Las partidas viven en el servidor.** Esto elimina también las trampas con vidas y aciertos.
9. **Los alumnos no tienen cuenta.** Una sesión guarda apodos y caduca. Aun así, un apodo puede identificar a un menor: hay que decidir cuánto tiempo se conserva.
10. **Los datos que se enseñan se revisan.** Lo que escribió una IA no llega a una clase sin que lo apruebe una persona.

Reglas en la base: claves foráneas siempre activas; `unique` en `(fuente, fuente_id)`, en el `codigo` de sesión y en las tablas de relación; índices en `obras.activa`, `anio`, `dificultad` y `movimiento_id`.

## Cómo se cambia

1. Migraciones nuevas y limpias en lugar de las 21 actuales. No hay usuarios ni partidas que conservar.
2. Un comando lee la base vieja y crea la nueva, sin modificar la vieja.
3. Une los autores repetidos con una lista revisada a mano, nunca de forma automática.
4. Comprueba que no se pierde nada: obras, textos, temas y pistas antes y después.
5. Juego, catálogo, fichas y admin pasan al modelo nuevo, con tests.
6. El mismo motor en local, tests y producción. Cuál es depende de `DEP-01`.
