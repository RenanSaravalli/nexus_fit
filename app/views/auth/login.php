<?php require __DIR__ . '/../components/cabecalho.php'; ?>
<h1>Login</h1>
<?php if (isset($_GET['expirou'])): ?>
<p>Sessão expirada por inatividade. Entre novamente.</p>
<?php endif; ?>
<form method="post" action="index.php?acao=autenticar">
<input type="hidden" name="token" value="<?= escapar($_SESSION['token']); ?>">
<label>CPF<input name="cpf" inputmode="numeric" maxlength="14" required autocomplete="username">
</label>
<label>Senha<input name="senha" type="password" required autocomplete="current-password">
</label>
<button>Entrar</button>
</form>
<a href="index.php?acao=cadastro">Cadastre-se</a>
<?php require __DIR__ . '/../components/rodape.php'; ?>
