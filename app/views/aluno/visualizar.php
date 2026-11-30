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
<form method="post" class="formulario-acoes">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<div class="acoes-direita">
<button <?= !$exercicios ? 'disabled' : ''; ?>>Iniciar treino</button>
<a class="botao botao-cinza" href="index.php?acao=meusTreinos">Voltar</a>
</div>
</form>
<?php require __DIR__ . '/../components/rodape.php'; ?>
