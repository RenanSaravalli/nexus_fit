<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NexusFit — Início</title>
    <link rel="stylesheet" href="public/css/estilo.css">
</head>
<body>
<main>
    <h1>Bem-vindo ao NexusFit</h1>
    <p>Usuário: <?= htmlspecialchars($_SESSION['usuario']['nome']); ?></p>
    <p>Tipo: <?= htmlspecialchars($_SESSION['usuario']['tipo']); ?></p>
    <?php if ($_SESSION['usuario']['tipo'] === 'professor'): ?>
        <section class="cartao">
            <h2>Área do professor</h2>
            <p>1. Cadastre exercícios no catálogo.<br>2. Crie um treino com esses exercícios.<br>3. Vincule os alunos ao treino.</p>
            <a class="botao" href="index.php?acao=exerciciosProfessor">Cadastrar exercícios</a>
            <a class="botao" href="index.php?acao=listarTreinos">Controlar treinos</a>
        </section>
    <?php else: ?>
        <p>A área de execução de treinos do aluno ainda está em desenvolvimento.</p>
    <?php endif; ?>
    <a href="index.php?acao=logout">Sair</a>
</main>
</body>
</html>
