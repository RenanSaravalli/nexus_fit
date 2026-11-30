<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Meus treinos</h1>
<?php if (!$treinos): ?>
<p>Nenhum treino vinculado pelo professor.</p>
<?php endif; ?>
<?php foreach ($treinos as $treino): ?>
<section class="cartao treino-listado">
<strong>
<?= escapar($treino['nome']); ?>
</strong>
<a class="botao botao-visualizar" href="index.php?acao=visualizarTreino&id=<?= (int) $treino['id']; ?>" aria-label="Visualizar treino <?= escapar($treino['nome']); ?>" title="Visualizar treino"><img src="public/assets/olho-aberto.png" alt="" width="24" height="24"></a>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/../components/rodape.php'; ?>
