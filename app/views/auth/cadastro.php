<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>NexusFit - Cadastro</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="public/css/estilo.css">
</head>


<body>


<h1>Cadastre-se</h1>


<?php if (isset($erro)): ?>

    <p>
        <?= htmlspecialchars($erro); ?>
    </p>

<?php endif; ?>


<form
    action="index.php?acao=realizarCadastro"
    method="POST"
>

    <label>Nome:</label>

    <br>

    <input
        type="text"
        name="nome"
        required
    >

    <br><br>


    <label>E-mail:</label>

    <br>

    <input
        type="email"
        name="email"
        required
    >

    <br><br>


    <label>CPF:</label>

    <br>

    <input
        type="text"
        name="cpf"
        required
    >

    <br><br>


    <label>Telefone:</label>

    <br>

    <input
        type="text"
        name="telefone"
    >

    <br><br>


    <label>Senha:</label>

    <br>

    <input
        type="password"
        name="senha"
        required
    >

    <br><br>


    <button type="submit">
        Cadastrar
    </button>

</form>


<br>


<a href="index.php?acao=login">

    Voltar para o login

</a>


</body>

</html>v