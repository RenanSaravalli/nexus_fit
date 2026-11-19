<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Usuários</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="public/css/estilo.css">
</head>


<body>

    <h1>Usuários cadastrados</h1>


    <a href="index.php?acao=formCadastrarUsuario">

        Cadastrar novo usuário

    </a>


    <br><br>


    <?php if (empty($usuarios)): ?>

        <p>Nenhum usuário cadastrado.</p>

    <?php else: ?>


        <table border="1">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>Tipo</th>
                    <th>Ações</th>

                </tr>

            </thead>


            <tbody>


                <?php foreach ($usuarios as $usuario): ?>


                    <tr>

                        <td>
                            <?= $usuario['id']; ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                $usuario['nome']
                            ); ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                $usuario['email']
                            ); ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                $usuario['cpf']
                            ); ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                $usuario['telefone']
                            ); ?>
                        </td>


                        <td>
                            <?= htmlspecialchars(
                                $usuario['tipo']
                            ); ?>
                        </td>


                        <td>

                            <a
                                href="index.php?acao=formEditarUsuario&id=<?= $usuario['id']; ?>"
                            >
                                Editar
                            </a>


                            <br><br>


                            <form
                                action="index.php?acao=excluirUsuario"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $usuario['id']; ?>"
                                >

                                <button type="submit">
                                    Excluir
                                </button>

                            </form>

                        </td>

                    </tr>


                <?php endforeach; ?>


            </tbody>

        </table>


    <?php endif; ?>


</body>

</html>