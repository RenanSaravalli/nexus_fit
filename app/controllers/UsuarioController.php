<?php

require_once __DIR__ . '/../models/Usuario.php';


class UsuarioController
{
    private $usuarioModel;


    public function __construct($pdo)
    {
        $this->usuarioModel = new Usuario($pdo);
    }


    public function listar()
    {
        $usuarios = $this->usuarioModel->listarTodos();

        require __DIR__ . '/../views/usuarios/listar.php';
    }


    public function formCadastrar()
    {
        require __DIR__ . '/../views/usuarios/cadastrar.php';
    }


    public function cadastrar()
    {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $telefone = trim($_POST['telefone'] ?? '');
        $tipo = $_POST['tipo'] ?? '';


        // Remove caracteres que não sejam números
        $cpf = preg_replace('/[^0-9]/', '', $cpf);

        $telefone = preg_replace(
            '/[^0-9]/',
            '',
            $telefone
        );


        if (
            empty($nome) ||
            empty($email) ||
            empty($cpf) ||
            empty($senha) ||
            empty($tipo)
        ) {

            $erro = "Preencha todos os campos obrigatórios.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';

            return;
        }


        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $erro = "Informe um e-mail válido.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';

            return;
        }


        if (strlen($cpf) != 11) {

            $erro = "O CPF deve possuir 11 números.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';

            return;
        }


        if (strlen($senha) < 6) {

            $erro =
                "A senha deve possuir pelo menos 6 caracteres.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';

            return;
        }


        if (
                $tipo != 'pendente' &&
    $tipo != 'professor' &&
    $tipo != 'aluno'
        ) {

            $erro = "Tipo de usuário inválido.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';

            return;
        }


        $senhaCriptografada =
            password_hash($senha, PASSWORD_DEFAULT);


        try {

            $this->usuarioModel->cadastrar(
                $nome,
                $email,
                $cpf,
                $senhaCriptografada,
                $telefone,
                $tipo
            );


            header(
                "Location: index.php?acao=listarUsuarios"
            );

            exit;


        } catch (PDOException $erroBanco) {

            $erro =
                "Não foi possível cadastrar o usuário. "
                . "Verifique se o CPF ou e-mail já está cadastrado.";

            require __DIR__
                . '/../views/usuarios/cadastrar.php';
        }
    }


    public function formEditar()
    {
        $id = $_GET['id'] ?? null;


        if (!$id) {
            die("Usuário não informado.");
        }


        $usuario =
            $this->usuarioModel->buscarPorId($id);


        if (!$usuario) {
            die("Usuário não encontrado.");
        }


        require __DIR__
            . '/../views/usuarios/editar.php';
    }


    public function editar()
    {
        $id = $_POST['id'] ?? null;

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        $senha = $_POST['senha'] ?? '';


        $cpf = preg_replace(
            '/[^0-9]/',
            '',
            $cpf
        );


        $telefone = preg_replace(
            '/[^0-9]/',
            '',
            $telefone
        );


        if (
            !$id ||
            empty($nome) ||
            empty($email) ||
            empty($cpf) ||
            empty($tipo)
        ) {

            die("Dados inválidos.");
        }


        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("E-mail inválido.");
        }


        if (strlen($cpf) != 11) {
            die("CPF inválido.");
        }


        $senhaCriptografada = null;


        if (!empty($senha)) {

            if (strlen($senha) < 6) {

                die(
                    "A nova senha deve possuir "
                    . "pelo menos 6 caracteres."
                );
            }


            $senhaCriptografada =
                password_hash(
                    $senha,
                    PASSWORD_DEFAULT
                );
        }


        try {

            $this->usuarioModel->atualizar(
                $id,
                $nome,
                $email,
                $cpf,
                $telefone,
                $tipo,
                $senhaCriptografada
            );


            header(
                "Location: index.php?acao=listarUsuarios"
            );

            exit;


        } catch (PDOException $erroBanco) {

            die(
                "Não foi possível atualizar o usuário. "
                . "Verifique se CPF ou e-mail já existem."
            );
        }
    }


    public function excluir()
    {
        $id = $_POST['id'] ?? null;


        if (!$id) {
            die("Usuário não informado.");
        }


        $this->usuarioModel->excluir($id);


        header(
            "Location: index.php?acao=listarUsuarios"
        );

        exit;
    }
}