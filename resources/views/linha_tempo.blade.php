@extends('layouts.app')
@section('titulo', 'Linha do Tempo — Dez anos que mudaram a História | RUPTURA')

@section('conteudo')
<header class="page-header">
    <div class="container">
        <span class="tag-capitulo">Capítulo 9 • Cronologia Completa</span>
        <h1 class="display-5">Linha do Tempo </h1>
        <p class="lead opacity-75 col-lg-9">A Revolução Francesa aconteceu entre 1789 e 1799, mas suas origens estão relacionadas a problemas que se desenvolveram durante os anos anteriores. Ao longo desse período, a França passou por transformações políticas e sociais que alteraram profundamente sua organização.</p>
    </div>
</header>

<section class="container my-5">
    <!-- Botões de Filtro Interativos (JS) -->
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
        <button class="btn btn-carmesim active" data-filtro-fase="todos">Todos os Períodos</button>
        <button class="btn btn-outline-dark" data-filtro-fase="antes">Antes da Revolução</button>
        <button class="btn btn-outline-dark" data-filtro-fase="1789">1789</button>
        <button class="btn btn-outline-dark" data-filtro-fase="1790-1791">1790–1791</button>
        <button class="btn btn-outline-dark" data-filtro-fase="1792">1792</button>
        <button class="btn btn-outline-dark" data-filtro-fase="1793-1794">1793–1794</button>
        <button class="btn btn-outline-dark" data-filtro-fase="1795-1799">1795–1799</button>
    </div>

    @php
        $fases = [
            [
                'id' => 'antes',
                'titulo' => 'Antes da Revolução',
                'itens' => [
                    ['data' => '1774 — Início do reinado de Luís XVI', 'desc' => 'Luís XVI assume o trono francês. Seu governo enfrentaria dificuldades financeiras, conflitos políticos e crescente insatisfação popular.'],
                    ['data' => '1776 — Independência dos Estados Unidos', 'desc' => 'As Treze Colônias conquistam sua independência da Inglaterra. O movimento fortalece ideias de liberdade e representação política que também influenciariam os revolucionários franceses.'],
                    ['data' => '1788 — Agravamento da crise francesa', 'desc' => 'A crise financeira, as más colheitas e o aumento do preço dos alimentos intensificam os problemas enfrentados pela população.']
                ]
            ],
            [
                'id' => '1789',
                'titulo' => '1789 — O início da Revolução',
                'itens' => [
                    ['data' => '5 de maio — Convocação dos Estados Gerais', 'desc' => 'Luís XVI convoca representantes dos três estados para discutir a crise financeira.'],
                    ['data' => '17 de junho — Formação da Assembleia Nacional', 'desc' => 'Representantes do Terceiro Estado se declaram Assembleia Nacional, afirmando representar a nação francesa.'],
                    ['data' => '20 de junho — Juramento do Jogo da Péla', 'desc' => 'Os representantes prometem não se separar até que uma Constituição seja elaborada.'],
                    ['data' => '14 de julho — Queda da Bastilha', 'desc' => 'A população de Paris invade a Bastilha, símbolo do absolutismo. O acontecimento torna-se um marco da Revolução.'],
                    ['data' => 'Agosto — Fim de diversos privilégios feudais', 'desc' => 'A Assembleia aprova medidas que enfraquecem os privilégios tradicionais da nobreza e do clero.'],
                    ['data' => '26 de agosto — Declaração dos Direitos do Homem e do Cidadão', 'desc' => 'É aprovado um documento que defende princípios como liberdade e igualdade perante a lei.'],
                    ['data' => 'Outubro — Marcha sobre Versalhes', 'desc' => 'Mulheres e outros manifestantes marcham até Versalhes e pressionam a família real a retornar a Paris.']
                ]
            ],
            [
                'id' => '1790-1791',
                'titulo' => '1790–1791 — A monarquia constitucional',
                'itens' => [
                    ['data' => '1790 — Constituição Civil do Clero', 'desc' => 'A Igreja Católica na França passa por uma reorganização que subordina sua estrutura ao Estado.'],
                    ['data' => 'Junho de 1791 — Fuga de Varennes', 'desc' => 'Luís XVI tenta fugir da França com sua família, mas é reconhecido e detido. O episódio aumenta a desconfiança em relação ao rei.'],
                    ['data' => 'Setembro de 1791 — Constituição francesa', 'desc' => 'É estabelecida uma monarquia constitucional, limitando os poderes do rei.'],
                    ['data' => 'Setembro de 1791 — Declaração dos Direitos da Mulher e da Cidadã', 'desc' => 'Olympe de Gouges publica um documento que reivindica igualdade de direitos entre homens e mulheres.']
                ]
            ],
            [
                'id' => '1792',
                'titulo' => '1792 — O fim da monarquia',
                'itens' => [
                    ['data' => 'Abril — Início da guerra contra a Áustria', 'desc' => 'A França entra em guerra contra a Áustria, ampliando os conflitos internos e externos.'],
                    ['data' => '10 de agosto — Queda da monarquia', 'desc' => 'Uma insurreição em Paris enfraquece definitivamente o poder de Luís XVI.'],
                    ['data' => 'Setembro — Proclamação da República', 'desc' => 'A monarquia é abolida e a França passa a ser uma república.']
                ]
            ],
            [
                'id' => '1793-1794',
                'titulo' => '1793–1794 — Radicalização e Terror',
                'itens' => [
                    ['data' => '21 de janeiro de 1793 — Execução de Luís XVI', 'desc' => 'O antigo rei é condenado por traição e executado na guilhotina.'],
                    ['data' => '1793 — Início do Período do Terror', 'desc' => 'Os jacobinos assumem o controle político e intensificam a repressão contra aqueles considerados inimigos da Revolução.'],
                    ['data' => '1793 — Aprovação da Constituição do Ano I', 'desc' => 'É aprovada uma Constituição republicana, que não chega a ser efetivamente aplicada.'],
                    ['data' => '1793 — Execução de Maria Antonieta', 'desc' => 'A antiga rainha da França é executada na guilhotina.'],
                    ['data' => '1794 — Abolição da escravidão nas colônias francesas', 'desc' => 'A Convenção Nacional decreta o fim da escravidão nas colônias francesas.'],
                    ['data' => '27 de julho de 1794 — Reação Termidoriana', 'desc' => 'Robespierre é derrubado por seus adversários políticos.'],
                    ['data' => '28 de julho de 1794 — Execução de Robespierre', 'desc' => 'Sua execução simboliza o fim do governo jacobino e do Período do Terror.']
                ]
            ],
            [
                'id' => '1795-1799',
                'titulo' => '1795–1799 — O Diretório e o fim da Revolução',
                'itens' => [
                    ['data' => '1795 — Constituição do Ano III', 'desc' => 'É aprovada uma nova Constituição, estabelecendo a organização política do Diretório.'],
                    ['data' => '1795 — Início do Diretório', 'desc' => 'Cinco diretores passam a governar a França em um período marcado por instabilidade política e dificuldades econômicas.'],
                    ['data' => '1796–1797 — Campanha de Napoleão na Itália', 'desc' => 'Napoleão conquista importantes vitórias militares e aumenta sua influência política.'],
                    ['data' => '1798 — Campanha do Egito', 'desc' => 'Napoleão lidera uma expedição militar ao Egito, ampliando sua projeção como comandante.'],
                    ['data' => '9 de novembro de 1799 — Golpe do 18 de Brumário', 'desc' => 'Napoleão lidera um golpe de Estado que derruba o Diretório e estabelece o Consulado.'],
                    ['data' => '1799 — Fim da Revolução Francesa', 'desc' => 'O golpe do 18 de Brumário marca o encerramento do processo revolucionário e o início de uma nova fase política na França, sob a liderança de Napoleão Bonaparte.']
                ]
            ]
        ];
    @endphp

    @foreach($fases as $fase)
        <div class="bloco-fase mb-5 reveal" data-fase="{{ $fase['id'] }}">
            <div class="p-3 mb-4 rounded text-white shadow-sm" style="background-color: var(--cor-vinho); border-left: 5px solid var(--cor-dourado);">
                <span class="small text-dourado text-uppercase fw-bold d-block" style="letter-spacing: 1.5px; font-size: 10px;">Período Histórico</span>
                <h2 class="mb-0 fs-3">{{ $fase['titulo'] }}</h2>
            </div>

            <div class="timeline-wrapper ms-2">
                @foreach($fase['itens'] as $item)
                    <div class="timeline-item">
                        <div class="card-ruptura p-4">
                            <span class="ano-badge mb-2 d-inline-block">{{ $item['data'] }}</span>
                            <p class="fonte-editorial mb-0 mt-1">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-between mt-5">
        <a href="{{ route('curiosidades') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-2"></i>Curiosidades</a>
        <a href="{{ route('inicio') }}" class="btn btn-carmesim"><i class="bi bi-house-door me-2"></i>Voltar ao Início</a>
    </div>
</section>
@endsection