<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Meus treinos</h1>
<?php if (!$treinos): ?>
<p>Nenhum treino vinculado pelo professor.</p>
<?php endif; ?>
<?php foreach ($treinos as $treino): ?>
<section class="cartao">
<strong>
<?= escapar($treino['nome']); ?>
</strong>
<a class="botao" href="index.php?acao=visualizarTreino&id=<?= (int) $treino['id']; ?>">Visualizar</a>
</section>
<?php endforeach; ?>
<a href="index.php?acao=home">Voltar</a>
<?php require __DIR__ . '/../components/rodape.php'; ?>
