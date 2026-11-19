<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Cadastrar exercício</h1>
<p>Monte seu catálogo antes de criar um treino. Você poderá reutilizar os exercícios em vários treinos.</p>
<form action="index.php?acao=exerciciosProfessor" method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']); ?>">
    <label for="nome">Nome do exercício</label>
    <input id="nome" name="nome" maxlength="100" required value="<?= htmlspecialchars($dados['nome']); ?>">
    <label for="grupo">Grupo muscular</label>
    <input id="grupo" name="grupo_muscular" maxlength="100" value="<?= htmlspecialchars($dados['grupo_muscular']); ?>">
    <label for="series">Séries sugeridas</label>
    <input id="series" name="series" type="number" min="1" max="999" required value="<?= htmlspecialchars((string) $dados['series']); ?>">
    <label for="repeticoes">Repetições sugeridas</label>
    <input id="repeticoes" name="repeticoes" type="number" min="1" max="999" required value="<?= htmlspecialchars((string) $dados['repeticoes']); ?>">
    <label for="observacao">Observação (opcional)</label>
    <textarea id="observacao" name="observacao" maxlength="255"><?= htmlspecialchars($dados['observacao']); ?></textarea>
    <button type="submit">Cadastrar exercício</button>
</form>
<h2>Meu catálogo</h2>
<?php if (!$exercicios): ?>
    <p>Nenhum exercício cadastrado ainda.</p>
<?php else: ?>
    <ul class="lista">
    <?php foreach ($exercicios as $exercicio): ?>
        <li><strong><?= htmlspecialchars($exercicio['nome']); ?></strong>
            — <?= (int) $exercicio['series']; ?> séries de <?= (int) $exercicio['repeticoes']; ?> repetições
            <br><?= htmlspecialchars($exercicio['grupo_muscular'] ?? ''); ?>
            <br><?= htmlspecialchars($exercicio['observacao'] ?? ''); ?></li>
    <?php endforeach; ?>
    </ul>
    <a class="botao" href="index.php?acao=formTreino">Próximo: criar treino</a>
<?php endif; ?>
<?php require __DIR__ . '/../components/rodape.php'; ?>
