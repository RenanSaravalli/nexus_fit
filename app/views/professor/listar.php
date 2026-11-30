<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<div class="titulo-com-acao"><h1>Controlar treinos</h1>
<a class="botao" href="index.php?acao=formTreino">Criar treino</a></div>
<p>Crie um treino, escolha os exercícios e vincule os alunos.</p>
<?php if (!$treinos): ?>
    <p>Você ainda não cadastrou treinos. Clique em Criar treino para começar.</p>
<?php endif; ?>
<?php foreach ($treinos as $treino): ?>
    <section class="cartao">
        <div class="cabecalho-card-treino">
        <h2>
<?= htmlspecialchars($treino['nome']); ?>
</h2>
    <form method="post" action="index.php?acao=excluirTreino" onsubmit="return confirm('Excluir este treino?');">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<input type="hidden" name="id" value="<?= (int) $treino['id']; ?>">
<button class="botao-icone" aria-label="Excluir treino <?= escapar($treino['nome']); ?>" title="Excluir treino"><img src="public/assets/lixeira-de-reciclagem.png" alt="" width="24" height="24"></button>
</form>
</div>
        <p>
<?= htmlspecialchars($treino['objetivo']); ?>
</p>
        <p>Dificuldade: <?= htmlspecialchars($treino['dificuldade']); ?> · Criado em <?= date('d/m/Y', strtotime($treino['data_criacao'])); ?>
</p>
        <div class="acoes-direita acoes-card-treino">
<a class="botao" href="index.php?acao=formTreino&id=<?= (int) $treino['id']; ?>">Editar Treino</a>
        <a class="botao botao-azul-claro" href="index.php?acao=vincularAluno&id=<?= (int) $treino['id']; ?>">Vincular Alunos</a>

</div>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/../components/rodape.php'; ?>
