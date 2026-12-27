<!DOCTYPE html>
<html lang="es"
      x-data="{ dark: JSON.parse(localStorage.getItem('darkMode') ?? 'false') }"
      x-init="
        document.documentElement.classList.toggle('dark', dark);
        $watch('dark', v => {
            localStorage.setItem('darkMode', v);
            document.documentElement.classList.toggle('dark', v);
        })
      "
      class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Whatbookis') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,600,700,700i&family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full font-sans antialiased bg-background text-foreground transition-colors duration-300">

    <div class="min-h-full flex flex-col">

        {{-- Nav ────────────────────────────────────────── --}}
        <nav class="sticky top-0 z-40 bg-background/90 backdrop-blur-md border-b border-border">
            <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">

                <a href="{{ route('inicio') }}"
                   class="font-serif font-bold text-2xl text-foreground tracking-tight hover:text-accent transition-colors"
                   style="font-family: 'Cormorant Garamond', Georgia, serif; letter-spacing: -0.01em;">
                    whatbookis
                </a>

                <div class="flex items-center gap-1">
                    <a href="{{ route('juego') }}"
                       class="text-sm font-medium px-3 py-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                       style="font-family: 'Figtree', system-ui, sans-serif;">
                        Jugar
                    </a>
                    <a href="{{ route('catalogo') }}"
                       class="text-sm font-medium px-3 py-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                       style="font-family: 'Figtree', system-ui, sans-serif;">
                        Catálogo
                    </a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.libros.index') }}"
                               class="text-sm font-medium px-3 py-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                               style="font-family: 'Figtree', system-ui, sans-serif;">
                                Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-medium px-3 py-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                                    style="font-family: 'Figtree', system-ui, sans-serif;">
                                Salir
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium px-3 py-1.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                           style="font-family: 'Figtree', system-ui, sans-serif;">
                            Entrar
                        </a>
                    @endauth

                    <button @click="dark = !dark"
                            class="relative ml-2 flex w-12 h-6 items-center rounded-full border border-border bg-muted p-0.5 transition-colors duration-300"
                            aria-label="Cambiar tema">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-card shadow transition-transform duration-300"
                              :style="dark ? 'transform: translateX(1.5rem)' : 'transform: translateX(0)'">
                            <svg x-show="!dark" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <svg x-show="dark" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            {{ $slot }}
        </main>

        {{-- Footer ─────────────────────────────────────── --}}
        <footer class="border-t border-border">
            <div class="max-w-5xl mx-auto px-4 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-lg font-bold text-foreground" style="font-family: 'Cormorant Garamond', Georgia, serif;">whatbookis</p>
                <p class="text-xs text-muted-foreground text-center" style="font-family: 'Figtree', system-ui, sans-serif;">
                    Plataforma de educación literaria ·
                    <a href="https://www.linkedin.com/in/manuelguillensilva/" target="_blank"
                       class="underline underline-offset-2 hover:text-foreground transition-colors">
                        manuel guillén
                    </a>
                </p>
            </div>
        </footer>

    </div>

    @livewireScripts
</body>
</html>
