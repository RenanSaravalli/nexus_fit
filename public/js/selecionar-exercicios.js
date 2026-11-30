const exercicios = Array.from(document.querySelectorAll('[data-exercicio]'));
const busca = document.getElementById('buscar-exercicio');

function atualizarSelecao() {
    let quantidade = 0;
    exercicios.forEach(exercicio => {
        const marcado = exercicio.querySelector('[type="checkbox"]').checked;
        exercicio.classList.toggle('exercicio-selecionado', marcado);
        exercicio.querySelectorAll('[type="number"]').forEach(campo => { campo.disabled = !marcado; });
        const selecionar = exercicio.querySelector('.selecionar-exercicio');
        selecionar.textContent = marcado ? 'Selecionado' : 'Selecionar';
        selecionar.setAttribute('aria-pressed', String(marcado));
        exercicio.querySelector('.remover-exercicio').disabled = !marcado;
        if (marcado) quantidade++;
    });
    document.getElementById('quantidade-exercicios').textContent = `${quantidade} selecionado(s).`;
}
function normalizar(texto) {
    return texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}
busca.addEventListener('input', () => {
    const termo = normalizar(busca.value.trim());
    let visiveis = 0;
    exercicios.forEach(exercicio => {
        exercicio.hidden = !normalizar(exercicio.dataset.nome).includes(termo);
        if (!exercicio.hidden) visiveis++;
    });
    document.getElementById('busca-vazia').hidden = visiveis > 0;
});
exercicios.forEach(exercicio => {
    const marcado = exercicio.querySelector('[type="checkbox"]');
    const selecionar = exercicio.querySelector('.selecionar-exercicio');
    const remover = exercicio.querySelector('.remover-exercicio');
    exercicio.querySelector('.controle-selecao').hidden = true;
    selecionar.hidden = false;
    remover.hidden = false;
    selecionar.addEventListener('click', () => { marcado.checked = true; atualizarSelecao(); });
    remover.addEventListener('click', () => { marcado.checked = false; atualizarSelecao(); selecionar.focus(); });
});
document.getElementById('filtro-exercicios').hidden = false;
atualizarSelecao();
