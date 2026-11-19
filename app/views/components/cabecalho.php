<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NexusFit — Professor</title>
    <link rel="stylesheet" href="public/css/estilo.css">
</head>
<body>
<main>
    <nav>
        <a href="index.php?acao=home">Início</a>
        <a href="index.php?acao=exerciciosProfessor">Exercícios</a>
        <a href="index.php?acao=listarTreinos">Meus treinos</a>
        <a href="index.php?acao=logout">Sair</a>
    </nav>
    <?php if (isset($_SESSION['mensagem'])): ?>
        <p class="sucesso" role="status"><?= htmlspecialchars($_SESSION['mensagem']); ?></p>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>
    <?php if (isset($erro)): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erro); ?></p>
    <?php endif; ?>
