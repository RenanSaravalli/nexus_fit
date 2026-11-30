<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NexusFit</title>
<link rel="stylesheet" href="public/css/estilo.css">
</head>
<body>
<header>
<a class="marca" href="index.php?acao=<?= isset($_SESSION['usuario']) ? 'home' : 'login'; ?>">NexusFit</a>
<?php if (isset($_SESSION['usuario'])): ?>
<span class="perfil-menu"><?= escapar($_SESSION['usuario']['tipo']); ?></span>
<form action="index.php?acao=logout" method="post" class="form-sair">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<button class="secundario">Sair</button>
</form>
<?php endif; ?>
</header>
<?php if (isset($_SESSION['usuario'])):
    $paginaAtual = $_GET['acao'] ?? 'home';
    $professor = $_SESSION['usuario']['tipo'] === 'professor';
    $links = $professor
        ? ['home' => 'Perfil', 'listarTreinos' => 'Controlar treinos']
        : ['home' => 'Perfil', 'meusTreinos' => 'Meus treinos', 'historico' => 'Histórico'];
    $paginaAtiva = $paginaAtual;
    if ($professor && $paginaAtual !== 'home') $paginaAtiva = 'listarTreinos';
    if (in_array($paginaAtual, ['visualizarTreino', 'executarTreino'])) $paginaAtiva = 'meusTreinos';
?>
<nav class="navegacao" aria-label="Navegação principal">
<?php foreach ($links as $destino => $rotulo): ?>
<a href="index.php?acao=<?= $destino; ?>" <?= $paginaAtiva === $destino ? 'aria-current="page"' : ''; ?>><?= $rotulo; ?></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
<main>
<?php if (isset($_SESSION['usuario']) && !in_array($paginaAtual, ['home', 'meusTreinos', 'historico', 'listarTreinos'])):
    $voltar = 'home';
    if ($professor && $paginaAtual !== 'listarTreinos') $voltar = 'listarTreinos';
    if ($paginaAtual === 'visualizarTreino') $voltar = 'meusTreinos';
    if ($paginaAtual === 'executarTreino') $voltar = 'historico';
?>
<a class="voltar" href="index.php?acao=<?= $voltar; ?>">← <?= $voltar === 'home' ? 'Voltar ao perfil' : ($voltar === 'historico' ? 'Voltar ao histórico' : 'Voltar aos treinos'); ?></a>
<?php endif; ?>
<?php if (isset($professor) && $professor && in_array($paginaAtual, ['formTreino', 'gerenciarExercicios', 'exerciciosProfessor', 'vincularAluno'])):
    $etapaAtual = $paginaAtual === 'formTreino' ? 1 : ($paginaAtual === 'vincularAluno' ? 3 : 2);
?>
<ol class="etapas" aria-label="Etapas do treino">
<?php foreach ([1 => 'Treino', 2 => 'Exercícios', 3 => 'Aluno'] as $numero => $titulo): ?>
<li <?= $numero === $etapaAtual ? 'aria-current="step"' : ''; ?>><span><?= $numero; ?></span> <?= $titulo; ?></li>
<?php endforeach; ?>
</ol>
<?php endif; ?>
<?php if (isset($_SESSION['mensagem'])): ?>
<p role="status">
<?= escapar($_SESSION['mensagem']); ?>
</p>
<?php unset($_SESSION['mensagem']); endif; ?>
<?php if (isset($erro)): ?>
<p class="erro" role="alert">
<?= escapar($erro); ?>
</p>
<?php endif; ?>
