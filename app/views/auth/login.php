<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>NexusFit - Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="public/css/estilo.css">
</head>


<body>


<div>

    <div>

        <h1>NexusFit</h1>

        <h2>Login</h2>


        <?php if (isset($erro)): ?>

            <p>
                <?= htmlspecialchars($erro); ?>
            </p>

        <?php endif; ?>


        <form
            action="index.php?acao=autenticar"
            method="POST"
        >

            <label>CPF:</label>

            <br>

            <input
                type="text"
                name="cpf"
                required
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
                Entrar
            </button>

        </form>


        <br>


        <a href="index.php?acao=cadastro">

            Cadastre-se

        </a>

    </div>

</div>


</body>

</html>