@extends('layouts.app')
@section('titulo', 'Personagens — Quem participou da Revolução? | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 5</span>
        <h1 class="display-5">Personagens</h1>
        <p class="lead opacity-75 col-lg-8">A Revolução Francesa contou com a participação de diferentes personagens, que possuíam interesses, ideias e objetivos muitas vezes opostos. Alguns defendiam a manutenção da monarquia, enquanto outros lutavam pela criação de uma república e por mudanças na sociedade.</p>
    </div>
</header>

<section class="container my-5">
    <div class="row justify-content-center mb-5">
       
    </div>

    <div class="row g-4">
        @foreach($personagens as $personagem)
            <div class="col-md-6 col-lg-3 d-flex align-items-stretch card-personagem-item reveal">
                <div class="card-ruptura h-100 w-100 text-center d-flex flex-column">
                    <div class="p-4 flex-grow-1">
                        <div class="image-slot mx-auto mb-3 rounded-circle border-solid" style="width: 135px; height: 135px; min-height: 135px; padding: 0; border-style: solid; border-width: 3px;">
                            <img src="{{ asset('img/' . $personagem['imagem']) }}" alt="{{ $personagem['nome'] }}" style="object-position: top;">
                        </div>
                        <h4 class="mb-1">{{ $personagem['nome'] }}</h4>
                        <span class="badge-pilar d-inline-block mb-3">{{ $personagem['papel'] }}</span>
                        <p class="mb-0 fonte-editorial text-start">{{ $personagem['bio'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('acontecimentos') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Acontecimentos</a>
        <a href="{{ route('ideais') }}" class="btn btn-carmesim">Próximo: Ideais <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection