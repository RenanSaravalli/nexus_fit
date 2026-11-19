<?php

require_once __DIR__ . '/../models/Usuario.php';


class AuthController
{
    private $usuarioModel;


    public function __construct($pdo)
    {
        $this->usuarioModel = new Usuario($pdo);
    }


    public function login()
    {
        require __DIR__ . '/../views/auth/login.php';
    }


    public function autenticar()
    {
        $cpf = trim($_POST['cpf'] ?? '');
        $senha = $_POST['senha'] ?? '';


        $cpf = preg_replace(
            '/[^0-9]/',
            '',
            $cpf
        );


        if (empty($cpf) || empty($senha)) {

            $erro = "Informe CPF e senha.";

            require __DIR__
                . '/../views/auth/login.php';

            return;
        }


        $usuario =
            $this->usuarioModel->buscarPorCpf($cpf);


        if (!$usuario) {

            $erro = "CPF ou senha incorretos.";

            require __DIR__
                . '/../views/auth/login.php';

            return;
        }


        if (!password_verify(
            $senha,
            $usuario['senha']
        )) {

            $erro = "CPF ou senha incorretos.";

            require __DIR__
                . '/../views/auth/login.php';

            return;
        }

        if ($usuario['tipo'] == 'pendente') {

    $erro =
        "Seu cadastro ainda está aguardando aprovação.";

    require __DIR__
        . '/../views/auth/login.php';

    return;
}


        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'cpf' => $usuario['cpf'],
            'tipo' => $usuario['tipo']
        ];


        header(
            "Location: index.php?acao=home"
        );

        exit;
    }


    public function logout()
    {
        session_destroy();

        header(
            "Location: index.php?acao=login"
        );

        exit;
    }

    public function cadastro()
{
    require __DIR__
        . '/../views/auth/cadastro.php';
}

public function realizarCadastro()
{
    $nome = trim($_POST['nome'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $cpf = trim($_POST['cpf'] ?? '');

    $telefone =
        trim($_POST['telefone'] ?? '');

    $senha =
        $_POST['senha'] ?? '';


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
        empty($nome) ||
        empty($email) ||
        empty($cpf) ||
        empty($senha)
    ) {

        $erro =
            "Preencha todos os campos obrigatórios.";

        require __DIR__
            . '/../views/auth/cadastro.php';

        return;
    }


    if (!filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )) {

        $erro =
            "Informe um e-mail válido.";

        require __DIR__
            . '/../views/auth/cadastro.php';

        return;
    }


    if (strlen($cpf) != 11) {

        $erro =
            "O CPF deve possuir 11 números.";

        require __DIR__
            . '/../views/auth/cadastro.php';

        return;
    }


    if (strlen($senha) < 6) {

        $erro =
            "A senha deve possuir pelo menos 6 caracteres.";

        require __DIR__
            . '/../views/auth/cadastro.php';

        return;
    }


    $senhaCriptografada =
        password_hash(
            $senha,
            PASSWORD_DEFAULT
        );


    $tipo = "pendente";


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
            "Location: index.php?acao=login"
        );

        exit;


    } catch (PDOException $erroBanco) {

        $erro =
            "Não foi possível realizar o cadastro. "
            . "CPF ou e-mail já cadastrado.";

        require __DIR__
            . '/../views/auth/cadastro.php';
    }
}
}