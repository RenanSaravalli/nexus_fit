<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>
<?= escapar($historico['nome_treino']); ?> — Em andamento</h1>
<p>Tempo: <strong id="cronometro" data-inicio="<?= strtotime($historico['data_inicio']) * 1000; ?>">00:00:00</strong>
</p>
<form method="post">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<?php foreach ($exercicios as $exercicio): ?>
<label class="cartao selecao">
<input type="checkbox" name="concluidos[]" value="<?= (int) $exercicio['id']; ?>" <?= $exercicio['concluido'] ? 'checked' : ''; ?> onchange="this.form.requestSubmit();">
<?= escapar($exercicio['nome']); ?> — <?= (int) $exercicio['series']; ?> × <?= (int) $exercicio['repeticoes']; ?>
</label>
<?php endforeach; ?>
<noscript>
<button name="operacao" value="salvar">Salvar exercícios marcados</button>
</noscript>
<button name="operacao" value="concluir">Concluir</button>
<button name="operacao" value="encerrar">Encerrar</button>
</form>
<a href="index.php?acao=historico">Histórico de treinos</a>
<script src="public/js/cronometro.js">
</script>
<?php require __DIR__ . '/../components/rodape.php'; ?>
