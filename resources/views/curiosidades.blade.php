@extends('layouts.app')
@section('titulo', 'Curiosidades — Além dos livros de História | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 8</span>
        <h1 class="display-5">Curiosidades</h1>
        <p class="lead opacity-75 col-lg-8">A Revolução Francesa deixou marcas não apenas na política e na sociedade, mas também na cultura, nos costumes e nos símbolos que continuam presentes até hoje.</p>
    </div>
</header>

<section class="container my-5">
    <div class="row g-4">
        @foreach($curiosidades as $i => $c)
            <div class="{{ $loop->last ? 'col-12' : 'col-md-6' }} reveal">
                <div class="card-ruptura h-100 overflow-hidden d-flex flex-column {{ $i % 2 != 0 ? 'card-destaque-vermelho' : 'card-destaque-ouro' }}">
                    
                    <div class="p-4 flex-grow-1 fonte-editorial">
                        <span class="badge-pilar d-inline-block mb-2">Você Sabia? • #0{{ $i + 1 }}</span>
                        <h4 class="mb-3">{{ $c['titulo'] }}</h4>
                        <p class="mb-0">{{ $c['texto'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('consequencias') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Consequências</a>
        <a href="{{ route('linha_tempo') }}" class="btn btn-carmesim">Ver Linha do Tempo Completa <i class="bi bi-hourglass-split ms-2"></i></a>
    </div>
</section>
@endsection