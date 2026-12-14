@extends('layouts.app')
@section('titulo', 'Acontecimentos — Os momentos que mudaram a França | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 4</span>
        <h1 class="display-5">Acontecimentos</h1>
        <p class="lead opacity-75 col-lg-8">A Revolução Francesa foi marcada por diferentes fases, disputas políticas e transformações. Ao longo de dez anos, o país passou da monarquia absolutista para a monarquia constitucional, depois para a república e, finalmente, para o governo do Consulado.</p>
    </div>
</header>

<section class="container my-5">
    <div class="row g-4">
        @foreach($acontecimentos as $index => $acontecimento)
            <div class="col-12 reveal">
                <div class="card-ruptura p-4 {{ $index % 2 != 0 ? 'card-destaque-vermelho' : '' }}">
                    <div class="row align-items-center g-4 {{ $index % 2 != 0 ? 'flex-row-reverse' : '' }}">
                        <div class="col-md-5">
                            <div class="image-slot" style="min-height: 240px;">
                                <img src="{{ asset('img/' . $acontecimento['imagem']) }}" alt="{{ $acontecimento['titulo'] }}">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="p-2 {{ $index % 2 != 0 ? 'text-md-end' : '' }}">
                                <span class="badge-pilar d-inline-block mb-2">{{ $acontecimento['data'] }}</span>
                                <h3 class="mb-3">{{ $acontecimento['titulo'] }}</h3>
                                <p class="mb-0 fonte-editorial">{{ $acontecimento['texto'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('causas') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Causas</a>
        <a href="{{ route('personagens') }}" class="btn btn-carmesim">Próximo: Personagens <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection