<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Cadastro</h1>
<form method="post" action="index.php?acao=realizarCadastro">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<label>Nome<input name="nome" type="text" maxlength="100" required value="<?= escapar(campo('nome')); ?>">
</label>
<label>E-mail<input name="email" type="email" maxlength="100" required value="<?= escapar(campo('email')); ?>">
</label>
<label>CPF<input name="cpf" type="text" maxlength="14" required value="<?= escapar(campo('cpf')); ?>">
</label>
<label>Telefone (opcional)<input name="telefone" type="tel" maxlength="15" value="<?= escapar(campo('telefone')); ?>">
</label>
<label>Senha<input name="senha" type="password" maxlength="255" required minlength="6">
</label>
<label>Confirmar senha<input name="confirmacao" type="password" maxlength="255" required minlength="6">
</label>
<label>Perfil<select name="tipo" required>
<option value="">Selecione</option>
<?php foreach (['aluno' => 'Aluno', 'professor' => 'Professor'] as $valor => $rotulo): ?>
<option value="<?= $valor; ?>" <?= campo('tipo') === $valor ? 'selected' : ''; ?>>
<?= $rotulo; ?>
</option>
<?php endforeach; ?>
</select>
</label>
<button>Cadastrar</button>
</form>
<a href="index.php?acao=login">Voltar</a>
<?php require __DIR__ . '/../components/rodape.php'; ?>
