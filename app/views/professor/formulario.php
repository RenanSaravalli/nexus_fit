<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>
<?= $id ? 'Editar treino' : 'Criar treino'; ?>
</h1>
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
        <option value="<?= $valor; ?>" <?= $treino['dificuldade'] === $valor ? 'selected' : ''; ?>>
<?= $rotulo; ?>
</option>
        <?php endforeach; ?>
    </select>
    <div class="acoes-direita">
<button type="submit">Salvar e adicionar exercícios</button>
<a class="botao botao-cinza" href="index.php?acao=listarTreinos">Cancelar</a>
</div>
</form>
<?php require __DIR__ . '/../components/rodape.php'; ?>
