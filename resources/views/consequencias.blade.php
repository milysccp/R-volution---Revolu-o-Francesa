@extends('layouts.app')
@section('titulo', 'Consequências — O que mudou depois da Revolução? | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 7</span>
        <h1 class="display-5">{{ $consequencias['titulo'] }}</h1>
        <p class="lead opacity-75 col-lg-8">{{ $consequencias['texto'] }}</p>
    </div>
</header>

<section class="container my-5">
    <!-- 3 Eixos de Consequências -->
    <div class="row g-4 mb-5">
        @foreach($consequencias['blocos'] as $bloco)
            <div class="col-md-4 reveal">
                <div class="card-pilar p-4 h-100">
                    <i class="bi {{ $bloco['icone'] }} fs-2 text-vinho mb-3 d-block"></i>
                    <h4 class="mb-3">{{ $bloco['titulo'] }}</h4>
                    @foreach($bloco['paragrafos'] as $p)
                        <p class="fonte-editorial {{ $loop->last ? 'mb-0' : '' }}">{{ $p }}</p>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Consequências para o Mundo -->
    <div class="card-pilar p-4 p-md-5 mb-4 reveal">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="subtitulo-secao">Alcance Global</span>
                <h3 class="text-vinho mb-3">Consequências para o mundo</h3>
                <p class="fonte-editorial">As ideias revolucionárias ultrapassaram as fronteiras francesas e influenciaram movimentos políticos em diferentes regiões. Entre suas principais influências, destacam-se:</p>
                <ul class="list-group list-group-flush fonte-editorial">
                    @foreach($consequencias['itens'] as $item)
                        <li class="list-group-item bg-transparent px-0 py-2">
                            <i class="bi bi-check-circle-fill text-vinho me-2"></i>{{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-5">
               
            </div>
        </div>
    </div>

    <!-- Conquistas e Contradições -->
    <div class="card-pilar bg-vinho-suave p-4 p-md-5 reveal">
        <h4 class="text-vinho mb-3">Uma revolução de conquistas e contradições</h4>
        <p class="fonte-editorial">A Revolução Francesa representou um marco na luta contra os privilégios do Antigo Regime e na construção de novos princípios políticos. Entretanto, também foi marcada por violência, perseguições e exclusões.</p>
        <p class="fonte-editorial fw-semibold text-dark mb-0">Seus ideais não foram aplicados de maneira igualitária a toda a população. Por isso, compreender a Revolução exige reconhecer tanto suas conquistas quanto suas contradições.</p>
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('ideais') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Ideais</a>
        <a href="{{ route('curiosidades') }}" class="btn btn-carmesim">Próximo: Curiosidades <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection