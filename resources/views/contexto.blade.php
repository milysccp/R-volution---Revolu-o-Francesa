@extends('layouts.app')
@section('titulo', 'Contexto — A França antes da Revolução | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 2</span>
        <h1 class="display-5">{{ $contexto['titulo'] }}</h1>
        <p class="lead opacity-75 col-lg-8">{{ $contexto['texto'] }}</p>
    </div>
</header>

<section class="container my-5">
    <!-- Absolutismo + Imagem -->
    <div class="row align-items-center g-4 mb-5 reveal">
        <div class="col-lg-7">
            <div class="card-pilar p-4 p-md-5 h-100">
                <span class="subtitulo-secao">Poder Centralizado</span>
                <h3 class="text-vinho mb-3">O absolutismo monárquico</h3>
                @foreach($contexto['absolutismo'] as $paragrafo)
                    <p class="fonte-editorial {{ $loop->last ? 'mb-0' : '' }}">{{ $paragrafo }}</p>
                @endforeach
            </div>
        </div>
        <div class="col-lg-5">
            <div class="image-slot" style="min-height: 270px;">
                <i class="bi bi-bank fs-1 text-vinho mb-2"></i>
                <strong>Espaço para Imagem: Corte de Versalhes</strong>
                <img src="{{ asset('img/reirainha.jpg') }}" class="d-block w-100" alt="Capa">
            </div>
        </div>
    </div>

    <!-- Sociedade Estamental -->
    <div class="text-center mb-4">
        <span class="subtitulo-secao">Divisão Social</span>
        <h3 class="titulo-principal">A sociedade estamental</h3>
        <p class="text-muted">A sociedade francesa era dividida em três estados, organizados de acordo com a posição social e os privilégios de cada grupo.</p>
        <div class="divisor-artistico mx-auto"></div>
    </div>

    <div class="row g-4 mb-5">
        @foreach($contexto['estados'] as $estado)
            <div class="col-md-4 reveal">
                <div class="card-ruptura h-100 overflow-hidden d-flex flex-column">
                    
                    <div class="p-4 flex-grow-1">
                        <span class="badge-pilar d-inline-block mb-2">{{ $estado['numero'] }} Estado</span>
                        <h4>{{ $estado['titulo'] }}</h4>
                        <p class="fonte-editorial mb-0">{{ $estado['texto'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desigualdade Social -->
    <div class="card-pilar bg-vinho-suave p-4 p-md-5 reveal">
        <span class="subtitulo-secao">Tensão Estrutural</span>
        <h3 class="text-vinho mb-3">A desigualdade social</h3>
        @foreach($contexto['desigualdade'] as $paragrafo)
            <p class="fonte-editorial {{ $loop->last ? 'fw-semibold text-dark mb-0' : '' }}">{{ $paragrafo }}</p>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('inicio') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Início</a>
        <a href="{{ route('causas') }}" class="btn btn-carmesim">Próximo: As Causas <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection