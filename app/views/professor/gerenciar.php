<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<div class="titulo-com-acao">
    <h1>Exercícios do treino</h1>
    <a class="botao" href="index.php?acao=exerciciosProfessor&id=<?= (int) $id; ?>">Cadastrar novo exercício</a>
</div>
<p><?= escapar($treino['nome']); ?></p>
<form id="form-exercicios" method="post" action="index.php?acao=gerenciarExercicios&id=<?= (int) $id; ?>">
    <input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
    <div id="filtro-exercicios" hidden>
        <label for="buscar-exercicio">Buscar exercício</label>
        <input type="search" id="buscar-exercicio" placeholder="Digite o nome do exercício">
    </div>
    <p>Selecione os exercícios e salve para confirmar. <span id="quantidade-exercicios" aria-live="polite"></span></p>
    <?php if (!$opcoes): ?><p>Nenhum exercício cadastrado.</p><?php endif; ?>
    <p id="busca-vazia" hidden>Nenhum exercício encontrado.</p>
    <?php foreach ($opcoes as $chave => $exercicio): ?>
    <div class="exercicio-compacto" data-exercicio="<?= escapar($chave); ?>" data-nome="<?= escapar($exercicio['nome']); ?>">
        <div class="dados-exercicio">
            <strong><?= escapar($exercicio['nome']); ?></strong>
            <div class="medidas-exercicio">
                <label>Séries<input type="number" name="series[<?= escapar($chave); ?>]" min="1" max="999" value="<?= escapar($exercicio['series']); ?>" required></label>
                <label>Repetições<input type="number" name="repeticoes[<?= escapar($chave); ?>]" min="1" max="999" value="<?= escapar($exercicio['repeticoes']); ?>" required></label>
            </div>
        </div>
        <div class="acoes-item-exercicio">
            <label class="controle-selecao"><input type="checkbox" name="selecionados[]" value="<?= escapar($chave); ?>" <?= in_array($chave, $selecionados, true) ? 'checked' : ''; ?>> Selecionar</label>
            <button type="button" class="selecionar-exercicio" hidden>Selecionar</button>
            <button type="button" class="botao-icone remover-exercicio" aria-label="Remover <?= escapar($exercicio['nome']); ?> do treino" title="Remover do treino" hidden><img src="public/assets/lixeira-de-reciclagem.png" alt="" width="22" height="22"></button>
        </div>
    </div>
    <?php endforeach; ?>
    <div class="acoes-exercicios"><button type="submit">Salvar e vincular aluno</button></div>
</form>
<script src="public/js/selecionar-exercicios.js"></script>
<?php require __DIR__ . '/../components/rodape.php'; ?>
