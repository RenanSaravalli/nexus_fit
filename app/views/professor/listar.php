<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Controlar treinos</h1>
<p>Crie um treino, escolha os exercícios e vincule os alunos.</p>
<a class="botao" href="index.php?acao=formTreino">Criar treino</a>
<?php if (!$treinos): ?>
    <p>Você ainda não cadastrou treinos. Clique em Criar treino para começar.</p>
<?php endif; ?>
<?php foreach ($treinos as $treino): ?>
    <section class="cartao">
        <h2>
<?= htmlspecialchars($treino['nome']); ?>
</h2>
        <p>
<?= htmlspecialchars($treino['objetivo']); ?>
</p>
        <p>Dificuldade: <?= htmlspecialchars($treino['dificuldade']); ?> · Criado em <?= date('d/m/Y', strtotime($treino['data_criacao'])); ?>
</p>
        <a href="index.php?acao=formTreino&id=<?= (int) $treino['id']; ?>">Editar treino e exercícios</a>
        <a href="index.php?acao=vincularAluno&id=<?= (int) $treino['id']; ?>">Ver treino e vincular alunos</a>
    <form method="post" action="index.php?acao=excluirTreino" onsubmit="return confirm('Excluir este treino?');">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<input type="hidden" name="id" value="<?= (int) $treino['id']; ?>">
<button>Excluir</button>
</form>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/../components/rodape.php'; ?>
