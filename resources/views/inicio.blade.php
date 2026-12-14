@extends('layouts.app')
@section('titulo', 'Révolution — A Revolução Francesa')

@section('conteudo')
<section class="page-header py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="tag-capitulo">Révolution — A Revolução Francesa</span>
                <h1 class="display-4 fw-bold mb-3">1. O nascimento da revolução</h1>
                <p class="lead text-dourado fst-italic mb-4"></p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ route('contexto') }}" class="btn btn-carmesim">Iniciar Leitura: Contexto <i class="bi bi-arrow-right ms-2"></i></a>
                    <a href="{{ route('linha_tempo') }}" class="btn btn-outline-light">Ver Linha do Tempo</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="image-slot shadow-lg" style="min-height: 320px;">
                    <i class="bi bi-image fs-1 text-vinho mb-2"></i>
                    <strong>Imagem Principal</strong>
                    <img src="{{ asset('img/capa.jpg') }}" class="d-block w-100" alt="Capa">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container my-5">
    <div class="text-center mb-5">
        <span class="subtitulo-secao">Capítulo 01 • Apresentação</span>
        <h2 class="titulo-principal">A Transformação da França Moderna</h2>
        <div class="divisor-artistico mx-auto"></div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4 reveal">
            <div class="card-pilar p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="numero">01</span>
                    <span class="badge-pilar">1789</span>
                </div>
                <h4 class="mb-3">O Fim do Antigo Regime</h4>
                <p class="fonte-editorial mb-0">A Revolução Francesa foi um dos acontecimentos mais importantes da História Moderna. Iniciada em 1789, na França, ela representou uma transformação profunda na organização política, social e econômica do país, questionando o absolutismo, os privilégios da nobreza e do clero e as desigualdades do Antigo Regime.</p>
            </div>
        </div>

        <div class="col-md-4 reveal">
            <div class="card-pilar p-4 h-100 card-destaque-ouro">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="numero">02</span>
                    <span class="badge-pilar">10 Anos</span>
                </div>
                <h4 class="mb-3">Novos Ideais Sociais</h4>
                <p class="fonte-editorial mb-0">Durante aproximadamente dez anos, a França passou por revoltas populares, disputas políticas, mudanças de governo e conflitos que alteraram o rumo da sua sociedade. Nesse processo, ideias como liberdade, igualdade e soberania popular ganharam força e ultrapassaram as fronteiras francesas.</p>
            </div>
        </div>

        <div class="col-md-4 reveal">
            <div class="card-pilar p-4 h-100 card-destaque-azul">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="numero">03</span>
                    <span class="badge-pilar">Legado</span>
                </div>
                <h4 class="mb-3">Impacto Mundial</h4>
                <p class="fonte-editorial mb-0"> A Revolução Francesa modificou a maneira como o poder político e os direitos dos cidadãos eram compreendidos. Seus acontecimentos influenciaram movimentos políticos em diversas partes do mundo e contribuíram para a construção de novas formas de organização social.</p>
            </div>
        </div>
    </div>

    <!-- Reflexão de Entrada -->
    <div class="card-pilar bg-vinho-suave p-4 p-md-5 text-center mb-5 reveal">
        <h3 class="text-vinho mb-3">O Ponto de ruptura</h3>
        <p class="fs-5 text-dark mb-4">O que levou uma sociedade marcada por tantos privilégios e desigualdades a se rebelar contra o sistema?</p>
        <a href="{{ route('contexto') }}" class="btn btn-carmesim">Explorar o Capítulo 2: Contexto <i class="bi bi-arrow-right ms-2"></i></a>
    </div>

    <!-- Atalhos para os Demais Capítulos -->
    <div class="text-center mb-4 reveal">
        <span class="subtitulo-secao">Navegação Rápida</span>
        <h3 class="titulo-principal">Explore Todos os Capítulos</h3>
        <div class="divisor-artistico mx-auto"></div>
    </div>

    <div class="row g-3 reveal">
        <div class="col-md-4">
            <a href="{{ route('contexto') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 02</span>
                    <h5>Contexto</h5>
                    <p class="small text-muted mb-0">A França antes da Revolução, o absolutismo e os Três Estados.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('causas') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura card-destaque-vermelho p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 03</span>
                    <h5>Causas</h5>
                    <p class="small text-muted mb-0">Crise econômica, fome, Iluminismo e a Independência dos EUA.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('acontecimentos') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura card-destaque-ouro p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 04</span>
                    <h5>Acontecimentos</h5>
                    <p class="small text-muted mb-0">Da Queda da Bastilha ao Golpe do 18 de Brumário.</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('personagens') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 05</span>
                    <h5>Personagens</h5>
                    <p class="small text-muted mb-0">Os protagonistas da Revolução.</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('ideais') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura card-destaque-azul p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 06</span>
                    <h5>Ideais</h5>
                    <p class="small text-muted mb-0">Liberdade, igualdade e fraternidade.</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('consequencias') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura card-destaque-vermelho p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 07</span>
                    <h5>Consequências</h5>
                    <p class="small text-muted mb-0">O que mudou na França e no mundo.</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('curiosidades') }}" class="text-decoration-none text-dark">
                <div class="card-ruptura card-destaque-ouro p-4 h-100">
                    <span class="badge-pilar d-inline-block mb-2">Capítulo 08</span>
                    <h5>Curiosidades</h5>
                    <p class="small text-muted mb-0">Fatos além dos livros.</p>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection