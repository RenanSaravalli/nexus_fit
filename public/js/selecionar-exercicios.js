// O catálogo fica no seletor; somente os exercícios escolhidos ocupam a tela.
const seletor = document.getElementById('escolher-exercicio');
const exercicios = Array.from(document.querySelectorAll('[data-exercicio]'));
const aviso = document.getElementById('aviso-exercicio');

function atualizarSelecao() {
    seletor.replaceChildren(new Option('Selecione um exercício', ''));
    let quantidade = 0;
    exercicios.forEach(exercicio => {
        const marcado = exercicio.querySelector('[type="checkbox"]').checked;
        exercicio.hidden = !marcado;
        exercicio.querySelectorAll('[type="number"]').forEach(campo => {
            campo.disabled = !marcado;
        });
        if (marcado) quantidade++;
        else seletor.add(new Option(exercicio.dataset.nome, exercicio.dataset.exercicio));
    });
    document.getElementById('quantidade-exercicios').textContent = `(${quantidade})`;
    document.getElementById('lista-vazia').hidden = quantidade > 0;
    seletor.disabled = seletor.options.length === 1;
    document.getElementById('botao-adicionar').disabled = seletor.disabled;
    if (seletor.disabled) seletor.options[0].textContent = 'Nenhum outro exercício disponível';
}

exercicios.forEach(exercicio => {
    exercicio.querySelector('.controle-selecao').hidden = true;
    const remover = exercicio.querySelector('.remover-exercicio');
    remover.hidden = false;
    remover.addEventListener('click', () => {
        exercicio.querySelector('[type="checkbox"]').checked = false;
        atualizarSelecao();
        seletor.focus();
    });
});
document.getElementById('botao-adicionar').addEventListener('click', () => {
    const exercicio = exercicios.find(item => item.dataset.exercicio === seletor.value);
    aviso.hidden = Boolean(exercicio);
    if (!exercicio) {
        aviso.textContent = 'Escolha um exercício na lista.';
        seletor.focus();
        return;
    }
    exercicio.querySelector('[type="checkbox"]').checked = true;
    atualizarSelecao();
});
document.getElementById('adicionar-exercicio').hidden = false;
atualizarSelecao();
