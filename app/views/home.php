<?php require __DIR__ . '/components/cabecalho.php'; ?>
<h1>Perfil do <?= $_SESSION['usuario']['tipo'] === 'professor' ? 'professor' : 'aluno'; ?>
</h1>
<section class="cartao">
<strong>
<?= escapar($_SESSION['usuario']['nome']); ?>
</strong>
<p>
<?= escapar($_SESSION['usuario']['tipo']); ?>
</p>
</section>
<h2>Resumo</h2>
<div class="resumo">
<p>Treinos<br>
<strong>
<?= $quantidadeTreinos; ?>
</strong>
</p>
<?php if ($_SESSION['usuario']['tipo'] === 'professor'): ?>
<p>Alunos<br>
<strong>
<?= $quantidadeAlunos; ?>
</strong>
</p>
<?php endif; ?>
</div>
<?php if ($_SESSION['usuario']['tipo'] === 'professor'): ?>
<a class="botao" href="index.php?acao=listarTreinos">Controlar treinos</a>
<?php else: ?>
<a class="botao" href="index.php?acao=meusTreinos">Meus treinos</a>
<a class="botao" href="index.php?acao=historico">Histórico de treinos</a>
<?php endif; ?>
<?php require __DIR__ . '/components/rodape.php'; ?>
