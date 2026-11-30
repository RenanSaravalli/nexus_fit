<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>
<?= escapar($treino['nome']); ?>
</h1>
<p>Objetivo: <?= escapar($treino['objetivo']); ?>
</p>
<p>Grupo muscular: <?= escapar($treino['grupo_muscular']); ?>
</p>
<p>Ênfase: <?= escapar($treino['enfase']); ?> · <?= escapar($treino['dificuldade']); ?>
</p>
<h2>Exercícios</h2>
<ul class="lista">
<?php foreach ($exercicios as $exercicio): ?>
<li>
<?= escapar($exercicio['nome']); ?> — <?= (int) $exercicio['series']; ?> × <?= (int) $exercicio['repeticoes']; ?>
<p>
<?= escapar($exercicio['observacao']); ?>
</p>
</li>
<?php endforeach; ?>
</ul>
<form method="post">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<button <?= !$exercicios ? 'disabled' : ''; ?>>Iniciar treino</button>
<a href="index.php?acao=meusTreinos">Voltar</a>
</form>
<?php require __DIR__ . '/../components/rodape.php'; ?>
