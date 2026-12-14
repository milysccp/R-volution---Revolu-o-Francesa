<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RevolucaoController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function contexto()
    {
        $contexto = [
            'titulo' => 'Contexto — A França antes da Revolução',
            'texto' => 'Para compreender a Revolução Francesa, é necessário conhecer a situação da França antes de 1789. Naquele período, o país vivia sob o Antigo Regime, sistema caracterizado pela monarquia absolutista, pela sociedade dividida em grupos com diferentes privilégios e pela forte influência da Igreja Católica.',
            'imagem' => 'contexto-versalhes.jpg',
            'absolutismo' => [
                'A França era governada por uma monarquia absolutista, na qual o rei concentrava grande parte do poder político. Luís XVI ocupava o trono desde 1774 e enfrentava dificuldades para administrar o país, especialmente por causa da crise financeira e da insatisfação popular.',
                'O governo era marcado pela concentração de decisões nas mãos da monarquia, enquanto grande parte da população tinha pouca participação nas decisões políticas.'
            ],
            'estados' => [
                [
                    'numero' => '1º',
                    'titulo' => 'Primeiro Estado — Clero',
                    'imagem' => 'clero.jpg',
                    'texto' => 'Era formado pelos membros da Igreja Católica. Possuía grande influência religiosa, política e social, além de propriedades e privilégios, como a isenção de diversos impostos.'
                ],
                [
                    'numero' => '2º',
                    'titulo' => 'Segundo Estado — Nobreza',
                    'imagem' => 'nobreza.jpg',
                    'texto' => 'Reunia os nobres, que ocupavam posições importantes na sociedade e tinham acesso a privilégios políticos, econômicos e sociais. Muitos possuíam terras e recebiam direitos e benefícios que não estavam disponíveis para a maioria da população.'
                ],
                [
                    'numero' => '3º',
                    'titulo' => 'Terceiro Estado — Povo',
                    'imagem' => 'terceiro-estado.jpg',
                    'texto' => 'Era composto pela maior parte da população francesa, incluindo burgueses, trabalhadores urbanos e camponeses. Apesar de representar a maioria, possuía poucos privilégios e suportava grande parte dos impostos cobrados pelo Estado.'
                ]
            ],
            'desigualdade' => [
                'A divisão em estados contribuía para manter uma sociedade profundamente desigual. Enquanto o clero e a nobreza desfrutavam de privilégios, o Terceiro Estado enfrentava impostos elevados, dificuldades econômicas e pouca participação política.',
                'Essa situação gerava insatisfação, principalmente entre a burguesia, que possuía importância econômica, mas desejava maior influência política, e entre os trabalhadores e camponeses, que sofriam diretamente com a pobreza e o aumento do custo de vida.',
                'A organização do Antigo Regime, portanto, tornou-se cada vez mais questionada, preparando o caminho para as transformações revolucionárias.'
            ]
        ];

        return view('contexto', compact('contexto'));
    }

    public function causas()
    {
        $causas = [
            [
                'badge' => 'Fator Econômico',
                'titulo' => 'A crise econômica',
                'texto' => 'A França enfrentava uma grave crise financeira. Os gastos elevados da monarquia, as despesas com guerras e o endividamento do Estado contribuíram para o desequilíbrio das contas públicas. Entre os fatores que agravaram a situação estava o apoio francês à Independência dos Estados Unidos, que aumentou as despesas do governo. Para tentar resolver a crise, a monarquia buscou ampliar a arrecadação de impostos, mas encontrou resistência dos grupos privilegiados.'
            ],
            [
                'badge' => 'Fator Social',
                'titulo' => 'A desigualdade social',
                'texto' => 'A sociedade francesa era marcada por grandes diferenças entre os estados. O clero e a nobreza possuíam privilégios, enquanto o Terceiro Estado concentrava a maior parte das obrigações tributárias. A burguesia, embora tivesse importância econômica, desejava maior participação política. Os camponeses e trabalhadores urbanos, por sua vez, enfrentavam dificuldades para sobreviver e estavam insatisfeitos com a exploração e a desigualdade.'
            ],
            [
                'badge' => 'Fator Agrícola',
                'titulo' => 'A crise de abastecimento',
                'texto' => 'As más colheitas ocorridas nos anos anteriores à Revolução prejudicaram a produção agrícola e provocaram o aumento do preço dos alimentos, principalmente do pão, que era essencial na alimentação da população. Com a elevação dos preços e a redução do poder de compra, muitas famílias passaram a enfrentar a fome. A situação aumentou a revolta popular contra a monarquia e os grupos privilegiados.'
            ],
            [
                'badge' => 'Fator Intelectual',
                'titulo' => 'A influência do Iluminismo',
                'texto' => 'O Iluminismo foi um movimento intelectual que defendia o uso da razão e questionava as estruturas tradicionais de poder. Seus pensadores criticavam o absolutismo, os privilégios sociais e a intolerância religiosa. Ideias como liberdade individual, igualdade perante a lei, separação dos poderes e soberania popular contribuíram para fortalecer a oposição ao Antigo Regime.'
            ],
            [
                'badge' => 'Inspiração Externa',
                'titulo' => 'A influência da Independência dos Estados Unidos',
                'texto' => 'A Independência dos Estados Unidos, em 1776, também serviu de inspiração. O movimento demonstrou que era possível questionar o domínio de uma monarquia e construir uma organização política baseada em princípios de liberdade e representação. A combinação desses fatores aumentou a insatisfação da população e enfraqueceu a autoridade de Luís XVI, contribuindo para o início da Revolução em 1789.'
            ]
        ];

        return view('causas', compact('causas'));
    }

    public function acontecimentos()
    {
        $acontecimentos = [
            [
                'data' => 'Maio de 1789',
                'titulo' => 'A convocação dos Estados Gerais (1789)',
                'imagem' => 'gerais.webp',
                'texto' => 'Diante da crise financeira, Luís XVI convocou os Estados Gerais, uma assembleia que reunia representantes dos três estados da sociedade francesa. O objetivo era discutir medidas para solucionar os problemas econômicos. Entretanto, o sistema de votação favorecia o clero e a nobreza, pois cada estado possuía um voto. O Terceiro Estado defendia que a votação fosse realizada por representante, já que representava a maioria da população. A falta de acordo aumentou os conflitos e levou os representantes do Terceiro Estado a tomar uma atitude decisiva.'
            ],
            [
                'data' => 'Junho de 1789',
                'titulo' => 'A Assembleia Nacional e o Juramento do Jogo da Péla',
                'imagem' => 'pela.jpg',
                'texto' => 'Em junho de 1789, os representantes do Terceiro Estado se declararam Assembleia Nacional, afirmando representar a nação francesa. Em 20 de junho, realizaram o Juramento do Jogo da Péla, comprometendo-se a não se separar até que uma Constituição fosse elaborada. Esse episódio demonstrou o fortalecimento da oposição ao absolutismo e o desejo de limitar o poder do rei.'
            ],
            [
                'data' => '14 de julho de 1789',
                'titulo' => 'A Queda da Bastilha (14 de julho de 1789)',
                'imagem' => 'bastilha.jpg',
                'texto' => 'A Bastilha era uma fortaleza utilizada como prisão e representava o poder absolutista. Em 14 de julho de 1789, a população de Paris invadiu o local em busca de armas e munições. A queda da Bastilha tornou-se um símbolo da Revolução e da resistência popular contra a monarquia. Até hoje, o dia 14 de julho é comemorado como a Festa Nacional da França.'
            ],
            [
                'data' => 'Julho – Agosto de 1789',
                'titulo' => 'O Grande Medo e o fim dos privilégios feudais',
                'imagem' => 'grandemedo.jpg',
                'texto' => 'Após a Queda da Bastilha, revoltas camponesas se espalharam pelo interior da França. Esse período ficou conhecido como Grande Medo. Os camponeses atacaram propriedades senhoriais e questionaram os direitos feudais. Diante da pressão popular, a Assembleia Nacional aprovou medidas que eliminaram diversos privilégios feudais e contribuíram para enfraquecer a estrutura social do Antigo Regime.'
            ],
            [
                'data' => '26 de agosto de 1789',
                'titulo' => 'A Declaração dos Direitos do Homem e do Cidadão (1789)',
                'imagem' => 'direito.jfif',
                'texto' => 'Em 26 de agosto de 1789, foi aprovada a Declaração dos Direitos do Homem e do Cidadão, documento que defendia princípios como liberdade, igualdade perante a lei, propriedade e soberania nacional. A Declaração representou uma importante mudança na compreensão dos direitos e da organização política. Entretanto, esses direitos não foram aplicados igualmente a todos os grupos sociais.'
            ],
            [
                'data' => 'Setembro de 1791',
                'titulo' => 'A Constituição de 1791',
                'imagem' => 'const.jpg',
                'texto' => 'Em 1791, foi aprovada a primeira Constituição francesa, que estabeleceu uma monarquia constitucional. O poder do rei passou a ser limitado por leis e instituições, e a França deixou de funcionar como uma monarquia absolutista. Apesar disso, os conflitos continuaram, pois parte da população considerava que as mudanças ainda eram insuficientes.'
            ],
            [
                'data' => 'Setembro de 1792',
                'titulo' => 'A Proclamação da República (1792)',
                'imagem' => 'republica.jpeg',
                'texto' => 'A tensão entre a monarquia e os revolucionários aumentou, especialmente após a tentativa de fuga de Luís XVI e o início da guerra contra outras monarquias europeias. Em setembro de 1792, a monarquia foi abolida e a República foi proclamada. A mudança representou o fim do governo monárquico e o início de uma nova fase da Revolução.'
            ],
            [
                'data' => 'Janeiro e Outubro de 1793',
                'titulo' => 'A execução de Luís XVI (1793)',
                'imagem' => 'exec2.png',
                'texto' => 'Em janeiro de 1793, Luís XVI foi condenado por traição e executado na guilhotina. A execução demonstrou o rompimento definitivo com a antiga monarquia e aumentou as tensões entre a França e outros países europeus. Maria Antonieta, antiga rainha, também foi executada em outubro do mesmo ano.'
            ],
            [
                'data' => '1793 – 1794',
                'titulo' => 'O Período do Terror (1793–1794)',
                'imagem' => 'terror2.webp',
                'texto' => 'Durante essa fase, os jacobinos assumiram o controle político da França. Liderado principalmente por Maximilien Robespierre, o governo adotou medidas radicais para combater os considerados inimigos da Revolução. O período foi marcado por perseguições, prisões, julgamentos e execuções. Embora seus líderes afirmassem defender a República e proteger a Revolução, a violência política provocou medo e aumentou a oposição ao governo.'
            ],
            [
                'data' => 'Julho de 1794',
                'titulo' => 'A Reação Termidoriana (1794)',
                'imagem' => 'reacao2.jpg',
                'texto' => 'Em julho de 1794, Robespierre foi derrubado por seus adversários políticos e executado no dia seguinte. Esse acontecimento ficou conhecido como Reação Termidoriana e marcou o fim do governo jacobino e do Período do Terror.'
            ],
            [
                'data' => '1795 – 1799',
                'titulo' => 'O Diretório (1795–1799)',
                'imagem' => 'diret.jfif',
                'texto' => 'Após a queda dos jacobinos, foi estabelecido o Diretório, um governo formado por cinco diretores. O período foi marcado por instabilidade política, dificuldades econômicas, corrupção e conflitos internos. Nesse contexto, o Exército ganhou cada vez mais importância, e Napoleão Bonaparte conquistou destaque por suas vitórias militares.'
            ],
            [
                'data' => '9 de novembro de 1799',
                'titulo' => 'O Golpe do 18 de Brumário (1799)',
                'imagem' => 'golpe.jfif',
                'texto' => 'Em 9 de novembro de 1799, correspondente ao dia 18 de Brumário no calendário revolucionário francês, Napoleão Bonaparte liderou um golpe de Estado que derrubou o Diretório. Foi estabelecido o Consulado, com Napoleão como principal figura do governo. Esse acontecimento marcou o encerramento da Revolução Francesa e o início de uma nova fase da história do país.'
            ]
        ];

        return view('acontecimentos', compact('acontecimentos'));
    }

    public function personagens()
    {
        $personagens = [
            [
                'nome' => 'Luís XVI',
                'papel' => 'Rei da França (Antigo Regime)',
                'imagem' => 'luis.jpg',
                'bio' => 'Luís XVI foi o rei da França durante o início da Revolução. Seu governo enfrentou uma grave crise financeira, dificuldades políticas e crescente insatisfação popular. Sua resistência às mudanças e a tentativa de fuga do país contribuíram para o enfraquecimento da monarquia. Em 1793, foi condenado por traição e executado na guilhotina.'
            ],
            [
                'nome' => 'Maria Antonieta',
                'papel' => 'Rainha Consorte da França',
                'imagem' => 'maria.jpg',
                'bio' => 'Maria Antonieta era esposa de Luís XVI e rainha da França. Tornou-se símbolo da monarquia e dos privilégios da corte, sendo alvo de críticas populares durante a crise econômica. Foi executada em outubro de 1793, durante a Revolução.'
            ],
            [
                'nome' => 'Maximilien Robespierre',
                'papel' => 'Líder Jacobino • O Período do Terror',
                'imagem' => 'max.jfif',
                'bio' => 'Robespierre foi um dos principais líderes dos jacobinos e uma figura central durante o Período do Terror. Defendia medidas radicais para proteger a República e combater os inimigos da Revolução. Seu governo ficou marcado pela repressão política e pelas execuções. Em 1794, foi derrubado e executado.'
            ],
            [
                'nome' => 'Georges Danton',
                'papel' => 'Orador e Líder Revolucionário',
                'imagem' => 'george.jpg',
                'bio' => 'Danton foi um importante líder revolucionário, conhecido por sua capacidade de mobilização e seus discursos. Participou da queda da monarquia e da consolidação da República. Durante o Período do Terror, passou a defender uma redução da violência política, entrando em conflito com os setores mais radicais. Foi executado em 1794.'
            ],
            [
                'nome' => 'Jean-Paul Marat',
                'papel' => 'Jornalista • O Amigo do Povo',
                'imagem' => 'jean.jfif',
                'bio' => 'Marat foi jornalista, médico e político revolucionário. Por meio de seu jornal, O Amigo do Povo, criticava os adversários da Revolução e defendia medidas radicais. Foi assassinado em 1793 por Charlotte Corday, que o considerava responsável pela violência política.'
            ],
            [
                'nome' => 'Napoleão Bonaparte',
                'papel' => 'General e Primeiro Cônsul',
                'imagem' => 'napo.jpg',
                'bio' => 'Napoleão foi um militar que ganhou destaque durante a Revolução graças às suas conquistas militares. Aproveitando a instabilidade política do Diretório, liderou o golpe do 18 de Brumário, em 1799, encerrando a Revolução Francesa e iniciando o Consulado.'
            ],
            [
                'nome' => 'Olympe de Gouges',
                'papel' => 'Escritora e Defensora dos Direitos das Mulheres',
                'imagem' => 'oly.jfif',
                'bio' => 'Olympe de Gouges foi escritora, dramaturga e defensora dos direitos das mulheres. Em 1791, publicou a Declaração dos Direitos da Mulher e da Cidadã, criticando a exclusão feminina dos direitos políticos defendidos pela Revolução. Foi executada em 1793.'
            ],
            [
                'nome' => 'Marquês de Lafayette',
                'papel' => 'Militar e Político Constitucionalista',
                'imagem' => 'marq.jpg',
                'bio' => 'Lafayette foi militar e político francês que participou da Revolução Americana e, posteriormente, da Revolução Francesa. Defendia uma monarquia constitucional e participou da Guarda Nacional. Também esteve ligado à elaboração da Declaração dos Direitos do Homem e do Cidadão.'
            ]
        ];

        return view('personagens', compact('personagens'));
    }

    public function ideais()
    {
        $ideais = [
            [
                'icone' => 'bi-fire', // Tocha da Liberdade (ou 'bi-feather' / 'bi-unlock')
                'titulo' => 'Liberdade',
                'texto' => 'Defesa dos direitos individuais, da liberdade de expressão e da possibilidade de participar da vida política.'
            ],
            [
                'icone' => 'bi-shield-check', // Justiça / Igualdade perante a lei (ou 'bi-bank')
                'titulo' => 'Igualdade',
                'texto' => 'Questionamento dos privilégios sociais e defesa da igualdade perante a lei.'
            ],
            [
                'icone' => 'bi-people-fill', // União / Fraternidade
                'titulo' => 'Fraternidade',
                'texto' => 'Valorização da união, da solidariedade e da responsabilidade entre os cidadãos.'
            ]
        ];

        $pensadores = [
            [
                'nome' => 'John Locke',
                'texto' => 'Defendia que todos os indivíduos possuíam direitos naturais, como vida, liberdade e propriedade. Para ele, o governo deveria respeitar esses direitos.'
            ],
            [
                'nome' => 'Montesquieu',
                'texto' => 'Defendia a separação dos poderes em Executivo, Legislativo e Judiciário, evitando que toda a autoridade ficasse concentrada em uma única pessoa ou instituição.'
            ],
            [
                'nome' => 'Voltaire',
                'texto' => 'Criticava o absolutismo e a intolerância religiosa. Defendia a liberdade de pensamento e de expressão.'
            ],
            [
                'nome' => 'Jean-Jacques Rousseau',
                'texto' => 'Defendia a soberania popular, ou seja, a ideia de que o poder político deveria ter origem na vontade do povo.'
            ]
        ];

        return view('ideais', compact('ideais', 'pensadores'));
    }

    public function consequencias()
    {
        $consequencias = [
            'titulo' => 'Consequências',
            'texto' => 'A Revolução Francesa provocou transformações profundas na França e influenciou a organização política e social de outros países. Seus efeitos ultrapassaram o período de 1789 a 1799 e contribuíram para modificar a maneira como as sociedades compreendiam o poder, os direitos e a cidadania.',
            'blocos' => [
                [
                    'titulo' => 'Consequências políticas',
                    'icone' => 'bi-bank2',
                    'paragrafos' => [
                        'Uma das principais consequências foi o enfraquecimento do absolutismo monárquico. A Revolução demonstrou que o poder do rei poderia ser questionado e substituído por outras formas de governo.',
                        'A experiência revolucionária fortaleceu as ideias republicanas, constitucionais e de soberania popular. Também contribuiu para a valorização da participação política e da existência de leis que limitassem o poder dos governantes.',
                        'Entretanto, o processo não estabeleceu imediatamente uma democracia estável. A França passou por diferentes governos até a ascensão de Napoleão Bonaparte.'
                    ]
                ],
                [
                    'titulo' => 'Consequências sociais',
                    'icone' => 'bi-people',
                    'paragrafos' => [
                        'A Revolução enfraqueceu os privilégios tradicionais da nobreza e do clero, contribuindo para o fim de diversas estruturas feudais.',
                        'A burguesia ganhou maior influência política e econômica, enquanto os princípios de igualdade jurídica passaram a ter maior importância na organização da sociedade.',
                        'Apesar dessas mudanças, a desigualdade social não desapareceu. Mulheres, trabalhadores pobres e pessoas escravizadas continuaram enfrentando exclusões e limitações de direitos.'
                    ]
                ],
                [
                    'titulo' => 'Consequências econômicas',
                    'icone' => 'bi-graph-up-arrow',
                    'paragrafos' => [
                        'O fim de diversos privilégios feudais modificou as relações econômicas e sociais na França. A propriedade privada ganhou importância, e a burguesia fortaleceu sua posição na sociedade.',
                        'As transformações contribuíram para o desenvolvimento de uma organização econômica mais próxima dos interesses burgueses, embora os problemas financeiros e as dificuldades econômicas não tenham desaparecido imediatamente.'
                    ]
                ]
            ],
            'itens' => [
                'Fortalecimento dos ideais de liberdade e igualdade jurídica.',
                'Influência sobre movimentos de independência na América.',
                'Difusão de ideias republicanas e constitucionais.',
                'Questionamento das monarquias absolutistas.',
                'Fortalecimento dos debates sobre cidadania e direitos individuais.'
            ]
        ];

        return view('consequencias', compact('consequencias'));
    }

    public function curiosidades()
    {
        $curiosidades = [
            [
                'titulo' => 'A Bastilha tinha poucos prisioneiros',
                'img' => 'curiosidade-bastilha.jpg',
                'texto' => 'Quando foi tomada em 14 de julho de 1789, a Bastilha abrigava apenas sete prisioneiros. Apesar disso, sua queda tornou-se um símbolo da luta contra o absolutismo e da participação popular na Revolução.'
            ],
            [
                'titulo' => 'O calendário revolucionário tinha nomes diferentes',
                'img' => 'curiosidade-calendario.jpg',
                'texto' => 'Durante a Revolução, foi criado um novo calendário para substituir o calendário gregoriano. Os meses receberam nomes relacionados às características da natureza e às estações do ano, como Vendémiaire, relacionado à colheita da uva, e Thermidor, associado ao calor. O calendário foi utilizado durante alguns anos e posteriormente abandonado.'
            ],
            [
                'titulo' => 'A guilhotina era considerada um método mais igualitário',
                'img' => 'curiosidade-guilhotina.jpg',
                'texto' => 'A guilhotina foi utilizada durante a Revolução como método de execução. Na época, era defendida por alguns como uma forma mais rápida e padronizada de aplicar a pena de morte, independentemente da posição social do condenado. Entretanto, acabou se tornando um dos principais símbolos da violência revolucionária.'
            ],
            [
                'titulo' => 'As mulheres participaram ativamente da Revolução',
                'img' => 'curiosidade-mulheres.jpg',
                'texto' => 'As mulheres estiveram presentes em manifestações, protestos e mobilizações populares. Um exemplo importante foi a Marcha sobre Versalhes, em outubro de 1789, quando milhares de mulheres participaram de uma manifestação motivada pela falta de alimentos e pelo aumento do preço do pão. Mesmo com essa participação, elas continuaram excluídas de diversos direitos políticos.'
            ],
            [
                'titulo' => 'A bandeira francesa está ligada à Revolução',
                'img' => 'curiosidade-bandeira.jpg',
                'texto' => 'A bandeira tricolor da França, formada pelas cores azul, branca e vermelha, tornou-se um dos símbolos associados ao movimento revolucionário. As cores passaram a representar a nação francesa e continuam presentes na bandeira oficial do país.'
            ],
            [
                'titulo' => 'A Revolução influenciou outros movimentos',
                'img' => 'curiosidade-influencia.jpg',
                'texto' => 'Os acontecimentos na França inspiraram movimentos políticos em diferentes partes do mundo. Seus princípios contribuíram para fortalecer debates sobre independência, direitos individuais, igualdade jurídica e participação popular.'
            ],
            [
                'titulo' => 'O 14 de julho continua sendo comemorado',
                'img' => 'curiosidade-14-julho.jpg',
                'texto' => 'O dia 14 de julho é a Festa Nacional da França. A data recorda a Queda da Bastilha, em 1789, e também está associada à celebração da união nacional francesa.'
            ]
        ];

        return view('curiosidades', compact('curiosidades'));
    }

    public function linhaTempo()
    {
        return view('linha_tempo');
    }
}
