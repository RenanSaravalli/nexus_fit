<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1><?= $id ? 'Editar treino' : 'Criar treino'; ?></h1>
<p>A data de criação é registrada automaticamente.</p>
<form action="index.php?acao=formTreino<?= $id ? '&id=' . (int) $id : ''; ?>" method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']); ?>">
    <label for="nome">Nome do treino</label>
    <input id="nome" name="nome" maxlength="100" required value="<?= htmlspecialchars($treino['nome']); ?>">
    <label for="objetivo">Objetivo</label>
    <input id="objetivo" name="objetivo" maxlength="150" required value="<?= htmlspecialchars($treino['objetivo']); ?>">
    <label for="grupo">Grupo muscular</label>
    <input id="grupo" name="grupo_muscular" maxlength="100" value="<?= htmlspecialchars($treino['grupo_muscular'] ?? ''); ?>">
    <label for="enfase">Ênfase (força, hipertrofia, emagrecimento...)</label>
    <input id="enfase" name="enfase" maxlength="100" value="<?= htmlspecialchars($treino['enfase'] ?? ''); ?>">
    <label for="dificuldade">Dificuldade</label>
    <select id="dificuldade" name="dificuldade" required>
        <?php foreach (['iniciante' => 'Iniciante', 'intermediario' => 'Intermediário', 'avancado' => 'Avançado'] as $valor => $rotulo): ?>
        <option value="<?= $valor; ?>" <?= $treino['dificuldade'] === $valor ? 'selected' : ''; ?>><?= $rotulo; ?></option>
        <?php endforeach; ?>
    </select>
    <h2>Exercícios do treino</h2>
    <p>Marque os exercícios que deseja manter ou adicionar. Desmarque para remover. Ajuste as séries e repetições para este treino.</p>
    <?php if (!$opcoes): ?>
        <p>Primeiro, <a href="index.php?acao=exerciciosProfessor">cadastre um exercício</a>.</p>
    <?php endif; ?>
    <?php foreach ($opcoes as $chave => $exercicio): ?>
        <fieldset>
            <legend><?= str_starts_with($chave, 'atual_') ? 'Neste treino' : 'Adicionar do catálogo'; ?></legend>
            <label class="selecao">
                <input type="checkbox" name="selecionados[]" value="<?= $chave; ?>" <?= in_array($chave, $selecionados, true) ? 'checked' : ''; ?>>
                <?= htmlspecialchars($exercicio['nome']); ?>
            </label>
            <div class="colunas">
                <label>Séries
                    <input type="number" name="series[<?= $chave; ?>]" min="1" max="999" value="<?= htmlspecialchars((string) $exercicio['series']); ?>">
                </label>
                <label>Repetições
                    <input type="number" name="repeticoes[<?= $chave; ?>]" min="1" max="999" value="<?= htmlspecialchars((string) $exercicio['repeticoes']); ?>">
                </label>
            </div>
            <?php if ($exercicio['observacao']): ?><p><?= htmlspecialchars($exercicio['observacao']); ?></p><?php endif; ?>
        </fieldset>
    <?php endforeach; ?>
    <button type="submit" <?= !$opcoes ? 'disabled' : ''; ?>>Salvar treino e continuar</button>
    <a href="index.php?acao=listarTreinos">Cancelar</a>
</form>
<?php require __DIR__ . '/../components/rodape.php'; ?>
