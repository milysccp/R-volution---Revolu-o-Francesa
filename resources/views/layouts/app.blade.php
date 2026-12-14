<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', View::yieldContent('title', 'RÉVOLUTION')) - Revolução Francesa</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CSS Customizado -->
    <link rel="stylesheet" href="{{ asset('css/ruptura.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    <div id="progresso-leitura"></div>

    <!-- Header -->
    <header class="topo sticky-top">
        <nav class="navbar navbar-expand-xl navbar-dark p-0">
            <div class="container">
                <a class="navbar-brand brand text-decoration-none" href="{{ route('inicio') }}">
                    <h1 class="mb-0">RÉVOLUTION</h1>
                    <small>A Revolução Francesa • 1789–1799</small>
                </a>

                <button class="navbar-toggler border-dourado" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto menu-nav">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Início</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contexto') ? 'active' : '' }}" href="{{ route('contexto') }}">Contexto</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('causas') ? 'active' : '' }}" href="{{ route('causas') }}">Causas</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('acontecimentos') ? 'active' : '' }}" href="{{ route('acontecimentos') }}">Acontecimentos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('personagens') ? 'active' : '' }}" href="{{ route('personagens') }}">Personagens</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('ideais') ? 'active' : '' }}" href="{{ route('ideais') }}">Ideais</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('consequencias') ? 'active' : '' }}" href="{{ route('consequencias') }}">Consequências</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('curiosidades') ? 'active' : '' }}" href="{{ route('curiosidades') }}">Curiosidades</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('linha_tempo') ? 'active' : '' }}" href="{{ route('linha_tempo') }}">Linha do Tempo</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Conteúdo Principal -->
    <main class="flex-grow-1">
        @yield('conteudo')
        @yield('content')
    </main>

    <!-- Rodapé -->
    <footer class="rodape text-center mt-5">
        <div class="container">
            <span class="badge-institucional mb-2">LIBERTÉ • ÉGALITÉ • FRATERNITÉ</span>
            <h3 class="mt-2">RÉVOLUTION — A Revolução Francesa</h3>
            <div class="devs col-md-6">
                <small class="text-dourado text-uppercase d-block mb-1" style="letter-spacing: 1.5px; font-size: 10px;">Desenvolvido por:</small>
                <p class="text-white small mb-0">Erika Jamily Oliveira Nunes</p>
            </div>
            <p class="copy mb-0">&copy; {{ date('Y') }} RÉVOLUTION — Revolução Francesa.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interatividade.js') }}"></script>
</body>
</html>