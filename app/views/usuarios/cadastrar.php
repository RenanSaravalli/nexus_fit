<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Cadastrar Usuário</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="public/css/estilo.css">
</head>


<body>

    <h1>Cadastrar Usuário</h1>


    <?php if (isset($erro)): ?>

        <p>
            <?= htmlspecialchars($erro); ?>
        </p>

    <?php endif; ?>


    <form
        action="index.php?acao=cadastrarUsuario"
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
            maxlength="14"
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


        <label>Tipo:</label>

        <br>

        <select
            name="tipo"
            required
        >

            <option value="">
                Selecione
            </option>

            <option value="professor">
                Professor
            </option>

            <option value="aluno">
                Aluno
            </option>

        </select>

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


    <a href="index.php?acao=listarUsuarios">

        Voltar para usuários

    </a>

</body>

</html>