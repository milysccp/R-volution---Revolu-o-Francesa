@extends('layouts.app')
@section('titulo', 'Causas — Por que a França entrou em revolução? | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 3</span>
        <h1 class="display-5">Causas</h1>
        <p class="lead opacity-75 col-lg-8">A Revolução não aconteceu por um único motivo. Ela foi resultado de uma combinação de problemas econômicos, desigualdades sociais, dificuldades políticas e novas ideias que questionavam a organização da sociedade francesa.</p>
    </div>
</header>

<section class="container my-5">
    <div class="row g-4">
        @foreach($causas as $i => $causa)
            <div class="{{ $loop->last ? 'col-12' : 'col-md-6' }} reveal">
                <div class="card-ruptura h-100 card-destaque-vermelho p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="numero">0{{ $i + 1 }}</span>
                        <span class="badge-pilar">{{ $causa['badge'] }}</span>
                    </div>
                    <h4 class="mb-3">{{ $causa['titulo'] }}</h4>
                    <p class="mb-0 fonte-editorial">{{ $causa['texto'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('contexto') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Contexto</a>
        <a href="{{ route('acontecimentos') }}" class="btn btn-carmesim">Próximo: Acontecimentos <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection