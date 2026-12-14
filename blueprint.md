
# Blueprint do Projeto

## Visão Geral

O objetivo deste projeto é criar uma aplicação web full-stack utilizando o framework Laravel, com o tema da **Revolução Francesa**. A aplicação será desenvolvida no ambiente do Firebase Studio, aproveitando seus recursos para um desenvolvimento ágil e eficiente.

## Estilo e Design

*   **Estilo Visual:** Moderno e limpo, com foco na usabilidade e em um design visualmente atraente para apresentar informações históricas.
*   **Layout Base:** Foi criado um layout principal em `resources/views/layouts/app.blade.php` que serve como base para todas as páginas, garantindo consistência visual e de navegação.
*   **Navegação:** Uma barra de navegação principal está presente em todas as páginas, permitindo o acesso fácil a todas as secções da aplicação.
*   **Cores:** Paleta de cores que remete à bandeira da França e ao período da revolução.
*   **Tipografia:** Fontes expressivas para criar uma hierarquia visual clara, destacando títulos e informações importantes.

## Funcionalidades Implementadas

*   **Estrutura Multi-Página:** A aplicação foi reestruturada para um formato de múltiplas páginas, onde cada secção sobre a Revolução Francesa tem a sua própria página dedicada.
*   **Controlador:** O `RevolucaoController` (`app/Http/Controllers/RevolucaoController.php`) foi recriado para gerir a lógica de exibição de cada página.
*   **Rotas:** As rotas foram definidas no ficheiro `routes/web.php` para mapear os URLs às respetivas funções no controlador.
*   **Páginas Criadas:**
    *   `Início` (`/`)
    *   `Contexto` (`/contexto`)
    *   `Causas` (`/causas`)
    *   `Acontecimentos` (`/acontecimentos`)
    *   `Personagens` (`/personagens`)
    *   `Ideais` (`/ideais`)
    *   `Consequências` (`/consequencias`)
    *   `Curiosidades` (`/curiosidades`)
    *   `Linha do Tempo` (`/linha-do-tempo`)

## Plano de Alterações Atuais

*   **Data da Solicitação:** 2024-07-31
*   **Objetivo:** Restaurar a estrutura de múltiplas páginas, ajustar o layout e o controlador.
*   **Passos Executados:**
    1.  O `RevolucaoController.php` foi recriado para gerir as rotas das diferentes páginas.
    2.  Foi criado um layout base (`layouts/app.blade.php`) para garantir a consistência visual, incluindo uma barra de navegação.
    3.  A página `welcome.blade.php` foi atualizada para estender o novo layout.
    4.  Foram criadas novas views Blade para cada secção da aplicação (`contexto`, `causas`, etc.), todas estendendo o layout base.
    5.  O ficheiro de rotas (`routes/web.php`) foi restaurado para mapear todas as URLs ao `RevolucaoController`.
    6.  O `blueprint.md` foi atualizado para refletir a nova estrutura do projeto.
