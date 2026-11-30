<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>
<?= htmlspecialchars($treino['nome']); ?>
</h1>
<p>
<?= htmlspecialchars($treino['objetivo']); ?>
</p>
<p>Grupo muscular: <?= htmlspecialchars($treino['grupo_muscular'] ?? ''); ?> · Ênfase: <?= htmlspecialchars($treino['enfase'] ?? ''); ?>
</p>
<p>Dificuldade: <?= htmlspecialchars($treino['dificuldade']); ?> · Criado em <?= date('d/m/Y', strtotime($treino['data_criacao'])); ?>
</p>
<a href="index.php?acao=formTreino&id=<?= (int) $id; ?>">Editar treino e exercícios</a>
<h2>Exercícios</h2>
<ul class="lista">
<?php foreach ($exercicios as $exercicio): ?>
    <li>
<strong>
<?= htmlspecialchars($exercicio['nome']); ?>
</strong> — <?= (int) $exercicio['series']; ?> séries de <?= (int) $exercicio['repeticoes']; ?> repetições
        <br>
<?= htmlspecialchars($exercicio['observacao'] ?? ''); ?>
</li>
<?php endforeach; ?>
</ul>
<h2>Vincular aluno</h2>
<?php if (count($alunos) === count($vinculados)): ?>
    <p>Não há alunos disponíveis. Cadastre e aprove um aluno no gerenciamento de usuários ou confira os vínculos abaixo.</p>
<?php else: ?>
<form action="index.php?acao=vincularAluno&id=<?= (int) $id; ?>" method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']); ?>">
    <label for="aluno">Aluno</label>
    <select id="aluno" name="aluno_id" required>
        <option value="">Selecione um aluno</option>
        <?php foreach ($alunos as $aluno): ?>
            <?php if (!in_array($aluno['id'], $idsVinculados)): ?>
            <option value="<?= (int) $aluno['id']; ?>">
<?= htmlspecialchars($aluno['nome'] . ' — ' . $aluno['email']); ?>
</option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>
    <button type="submit">Vincular aluno ao treino</button>
</form>
<?php endif; ?>
<h2>Alunos vinculados</h2>
<?php if (!$vinculados): ?>
<p>Nenhum aluno vinculado ainda.</p>
<?php endif; ?>
<ul class="lista">
<?php foreach ($vinculados as $aluno): ?>
    <li>
<?= htmlspecialchars($aluno['nome'] . ' — ' . $aluno['email']); ?>
</li>
<?php endforeach; ?>
</ul>
<a href="index.php?acao=listarTreinos">Voltar aos meus treinos</a>
<?php require __DIR__ . '/../components/rodape.php'; ?>
