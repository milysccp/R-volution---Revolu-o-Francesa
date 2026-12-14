document.addEventListener('DOMContentLoaded', () => {
    // Barra de progresso de leitura
    const barra = document.getElementById('progresso-leitura');
    window.addEventListener('scroll', () => {
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (docHeight > 0 && barra) {
            barra.style.width = ((window.scrollY / docHeight) * 100) + '%';
        }
    });

    // Animação Reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('ativo');
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Filtro na Linha do Tempo
    const botoesFiltro = document.querySelectorAll('[data-filtro-fase]');
    const blocosFase = document.querySelectorAll('.bloco-fase');
    botoesFiltro.forEach(btn => {
        btn.addEventListener('click', () => {
            botoesFiltro.forEach(b => {
                b.classList.remove('active', 'btn-carmesim');
                b.classList.add('btn-outline-dark');
            });
            btn.classList.remove('btn-outline-dark');
            btn.classList.add('active', 'btn-carmesim');

            const fase = btn.getAttribute('data-filtro-fase');
            blocosFase.forEach(bloco => {
                bloco.style.display = (fase === 'todos' || bloco.getAttribute('data-fase') === fase) ? 'block' : 'none';
            });
        });
    });

    // Busca na página Personagens
    const campoBusca = document.getElementById('busca-personagem');
    if (campoBusca) {
        campoBusca.addEventListener('input', (e) => {
            const termo = e.target.value.toLowerCase();
            document.querySelectorAll('.card-personagem-item').forEach(card => {
                card.style.display = card.innerText.toLowerCase().includes(termo) ? 'flex' : 'none';
            });
        });
    }
});