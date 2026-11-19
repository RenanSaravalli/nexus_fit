<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Editar Usuário</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="public/css/estilo.css">
</head>


<body>

    <h1>Editar Usuário</h1>


    <form
        action="index.php?acao=editarUsuario"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= $usuario['id']; ?>"
        >


        <label>Nome:</label>

        <br>

        <input
            type="text"
            name="nome"
            value="<?= htmlspecialchars(
                $usuario['nome']
            ); ?>"
            required
        >

        <br><br>


        <label>E-mail:</label>

        <br>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars(
                $usuario['email']
            ); ?>"
            required
        >

        <br><br>


        <label>CPF:</label>

        <br>

        <input
            type="text"
            name="cpf"
            value="<?= htmlspecialchars(
                $usuario['cpf']
            ); ?>"
            required
        >

        <br><br>


        <label>Telefone:</label>

        <br>

        <input
            type="text"
            name="telefone"
            value="<?= htmlspecialchars(
                $usuario['telefone']
            ); ?>"
        >

        <br><br>


        <label>Tipo:</label>

        <br>


        <select name="tipo">


            <option
                value="professor"
                <?= $usuario['tipo'] == 'professor'
                    ? 'selected'
                    : ''; ?>
            >
                Professor
            </option>

            <option
    value="pendente"
    <?= $usuario['tipo'] == 'pendente'
        ? 'selected'
        : ''; ?>
>
    Pendente
</option>


            <option
                value="aluno"
                <?= $usuario['tipo'] == 'aluno'
                    ? 'selected'
                    : ''; ?>
            >
                Aluno
            </option>


        </select>


        <br><br>


        <label>Nova senha:</label>

        <br>

        <input
            type="password"
            name="senha"
        >


        <p>
            Deixe a senha vazia caso não queira alterá-la.
        </p>


        <button type="submit">
            Salvar alterações
        </button>


    </form>


    <br>


    <a href="index.php?acao=listarUsuarios">

        Voltar

    </a>


</body>

</html>