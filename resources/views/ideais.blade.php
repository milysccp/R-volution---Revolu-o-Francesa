@extends('layouts.app')
@section('titulo', 'Ideais — Liberdade, igualdade e fraternidade | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 6</span>
        <h1 class="display-5">Ideais — Liberdade, igualdade e fraternidade</h1>
        <p class="lead opacity-75 col-lg-8">A Revolução Francesa foi influenciada por ideias que questionavam as estruturas políticas e sociais do Antigo Regime. Entre elas, destacavam-se os princípios do Iluminismo, movimento intelectual que defendia a razão, a liberdade e a transformação da sociedade.</p>
    </div>
</header>

<section class="container my-5">
    <!-- O Iluminismo -->
    <div class="card-pilar p-4 p-md-5 mb-5 reveal">
        <span class="subtitulo-secao">Base Filosófica</span>
        <h3 class="text-vinho mb-3">O Iluminismo</h3>
        <p class="fonte-editorial">O Iluminismo ganhou força na Europa durante o século XVIII. Seus pensadores criticavam o absolutismo, os privilégios sociais e a influência excessiva da religião nas decisões políticas.</p>
        <p class="fonte-editorial mb-0">Eles defendiam que a sociedade deveria ser organizada com base na razão, na justiça e nos direitos individuais. Essas ideias contribuíram para fortalecer os questionamentos contra a monarquia absolutista francesa.</p>
    </div>

    <!-- Pensadores Iluministas -->
    <div class="text-center mb-4">
        <span class="subtitulo-secao">Filósofos</span>
        <h3 class="titulo-principal">Pensadores iluministas</h3>
        <div class="divisor-artistico mx-auto"></div>
    </div>

    <div class="row g-4 mb-5">
        @foreach($pensadores as $i => $pensador)
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-pilar p-4 h-100">
                    <span class="numero">0{{ $i + 1 }}</span>
                    <h4 class="mt-2 mb-3">{{ $pensador['nome'] }}</h4>
                    <p class="fonte-editorial mb-0">{{ $pensador['texto'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tríade Revolucionária -->
    <div class="text-center mb-4">
        <span class="subtitulo-secao">O Lema</span>
        <h3 class="titulo-principal">Liberdade, igualdade e fraternidade</h3>
        <p class="text-muted">A expressão Liberdade, Igualdade e Fraternidade tornou-se associada à Revolução Francesa e representa três princípios importantes do pensamento revolucionário.</p>
    </div>

    <div class="row g-4 justify-content-center mb-4">
        @foreach($ideais as $ideal)
            <div class="col-md-4 d-flex align-items-stretch reveal">
                <div class="card-ruptura h-100 w-100 text-center card-destaque-azul p-4 p-md-5">
                    <i class="bi {{ $ideal['icone'] }} display-4 text-vinho mb-3"></i>
                    <h3 class="mb-3">{{ $ideal['titulo'] }}</h3>
                    <p class="mb-0 fonte-editorial">{{ $ideal['texto'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <p class="text-center fw-semibold mb-5">Esses princípios representavam uma oposição à sociedade do Antigo Regime, marcada por privilégios e desigualdades.</p>

    <!-- Declaração & Limites -->
    <div class="row g-4">
        <div class="col-lg-6 reveal">
            <div class="card-ruptura h-100 overflow-hidden">
                
                <div class="p-4 fonte-editorial">
                    <h4>A Declaração dos Direitos do Homem e do Cidadão</h4>
                    <p>Aprovada em 26 de agosto de 1789, a Declaração dos Direitos do Homem e do Cidadão foi um dos documentos mais importantes da Revolução Francesa.</p>
                    <p>Ela estabelecia princípios como liberdade, propriedade, segurança, resistência à opressão e igualdade jurídica. Também afirmava que a soberania deveria estar na nação, e não exclusivamente nas mãos do rei.</p>
                    <p class="mb-0">O documento influenciou a elaboração de constituições e declarações de direitos em diferentes partes do mundo.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 reveal">
            <div class="card-ruptura h-100 overflow-hidden card-destaque-vermelho">
                
                <div class="p-4 fonte-editorial">
                    <h4>Os limites dos ideais revolucionários</h4>
                    <p>Apesar de defender a liberdade e a igualdade, a Revolução não garantiu os mesmos direitos a todos os grupos sociais.</p>
                    <p>As mulheres continuaram sem acesso à igualdade política e ao direito de votar. Olympe de Gouges denunciou essa contradição ao publicar a Declaração dos Direitos da Mulher e da Cidadã, em 1791.</p>
                    <p>A escravidão também demonstrou os limites dos ideais revolucionários. Embora tenha sido abolida nas colônias francesas em 1794, foi restabelecida por Napoleão em 1802.</p>
                    <p class="fw-semibold text-dark mb-0">Assim, a Revolução Francesa apresentou princípios que transformaram o pensamento político, mas sua aplicação foi marcada por contradições e exclusões.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('personagens') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Personagens</a>
        <a href="{{ route('consequencias') }}" class="btn btn-carmesim">Próximo: Consequências <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
</section>
@endsection