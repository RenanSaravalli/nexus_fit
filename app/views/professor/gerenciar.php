<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Exercícios do treino</h1>
<p><?= escapar($treino['nome']); ?></p>
<form id="form-exercicios" method="post" action="index.php?acao=gerenciarExercicios&id=<?= (int) $id; ?>">
    <input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
    <div id="adicionar-exercicio" hidden>
        <label for="escolher-exercicio">Adicionar exercício</label>
        <select id="escolher-exercicio">
            <option value="">Selecione um exercício</option>
        </select>
        <button type="button" id="botao-adicionar">Adicionar ao treino</button>
        <p id="aviso-exercicio" role="status" hidden></p>
    </div>
    <a href="index.php?acao=exerciciosProfessor&id=<?= (int) $id; ?>">Cadastrar novo exercício</a>
    <p>Selecione os exercícios e ajuste séries e repetições. Salve antes de sair da tela.</p>
    <h2>Selecionados <span id="quantidade-exercicios"></span></h2>
    <p id="lista-vazia" hidden>Nenhum exercício adicionado ainda.</p>
    <div id="exercicios-selecionados">
    <?php foreach ($opcoes as $chave => $exercicio): ?>
        <fieldset data-exercicio="<?= escapar($chave); ?>" data-nome="<?= escapar($exercicio['nome']); ?>">
            <legend><?= escapar($exercicio['nome']); ?></legend>
            <label class="selecao controle-selecao">
                <input type="checkbox" name="selecionados[]" value="<?= escapar($chave); ?>" <?= in_array($chave, $selecionados, true) ? 'checked' : ''; ?>>
                Incluir no treino
            </label>
            <div class="colunas">
                <label>Séries
                    <input type="number" name="series[<?= escapar($chave); ?>]" min="1" max="999" required value="<?= escapar($exercicio['series']); ?>">
                </label>
                <label>Repetições
                    <input type="number" name="repeticoes[<?= escapar($chave); ?>]" min="1" max="999" required value="<?= escapar($exercicio['repeticoes']); ?>">
                </label>
            </div>
            <?php if ($exercicio['observacao']): ?><p><?= escapar($exercicio['observacao']); ?></p><?php endif; ?>
            <button type="button" class="remover-exercicio" hidden>Remover</button>
        </fieldset>
    <?php endforeach; ?>
    </div>
    <div class="acoes-exercicios">
        <button type="submit">Salvar e vincular aluno</button>
    </div>
</form>
<a href="index.php?acao=formTreino&id=<?= (int) $id; ?>">Voltar aos dados do treino</a>
<script src="public/js/selecionar-exercicios.js"></script>
<?php require __DIR__ . '/../components/rodape.php'; ?>
