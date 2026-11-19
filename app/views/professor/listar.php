<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Meus treinos</h1>
<p>Crie um treino, escolha os exercícios e vincule os alunos.</p>
<a class="botao" href="index.php?acao=formTreino">Criar treino</a>
<?php if (!$treinos): ?>
    <p>Você ainda não cadastrou treinos. Comece pelo <a href="index.php?acao=exerciciosProfessor">catálogo de exercícios</a>.</p>
<?php endif; ?>
<?php foreach ($treinos as $treino): ?>
    <section class="cartao">
        <h2><?= htmlspecialchars($treino['nome']); ?></h2>
        <p><?= htmlspecialchars($treino['objetivo']); ?></p>
        <p>Dificuldade: <?= htmlspecialchars($treino['dificuldade']); ?> · Criado em <?= date('d/m/Y', strtotime($treino['data_criacao'])); ?></p>
        <a href="index.php?acao=formTreino&id=<?= (int) $treino['id']; ?>">Editar treino e exercícios</a>
        <a href="index.php?acao=vincularAluno&id=<?= (int) $treino['id']; ?>">Ver treino e vincular alunos</a>
    </section>
<?php endforeach; ?>
<?php require __DIR__ . '/../components/rodape.php'; ?>
