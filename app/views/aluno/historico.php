<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Histórico de treinos</h1>
<?php if (!$historicos): ?>
<p>Você ainda não iniciou nenhum treino.</p>
<?php endif; ?>
<?php foreach ($historicos as $historico): ?>
<section class="cartao">
<strong>
<?= escapar($historico['nome']); ?>
</strong>
<p>
<?= date('d/m/Y H:i', strtotime($historico['data_inicio'])); ?> · <?= escapar($historico['status']); ?>
</p>
<?php if ($historico['status'] === 'iniciado'): ?>
<a href="index.php?acao=executarTreino&id=<?= (int) $historico['id']; ?>">Continuar treino</a>
<?php else: ?>
<p>Duração: <?= (int) floor((strtotime($historico['data_fim']) - strtotime($historico['data_inicio'])) / 60); ?> min</p>
<?php endif; ?>
</section>
<?php endforeach; ?>
<a href="index.php?acao=home">Voltar ao perfil</a>
<?php require __DIR__ . '/../components/rodape.php'; ?>
