<?php

session_start();

if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

require_once __DIR__
    . '/config/conexao.php';

require_once __DIR__
    . '/app/controllers/UsuarioController.php';

require_once __DIR__
    . '/app/controllers/AuthController.php';


$pdo = conectarBanco();


$usuarioController =
    new UsuarioController($pdo);

$authController =
    new AuthController($pdo);


$acao =
    $_GET['acao'] ?? 'login';


// Todas as telas do professor passam pela mesma verificação de acesso.
$acoesProfessor = ['exerciciosProfessor', 'listarTreinos', 'formTreino', 'vincularAluno'];
if (in_array($acao, $acoesProfessor, true)) {
    require_once __DIR__ . '/app/controllers/ProfessorController.php';
    $professorController = new ProfessorController($pdo);
}

switch ($acao) {
    case 'exerciciosProfessor':
        $professorController->exercicios();
        break;

    case 'listarTreinos':
        $professorController->listar();
        break;

    case 'formTreino':
        $professorController->formulario();
        break;

    case 'vincularAluno':
        $professorController->vincular();
        break;


    case 'login':

        $authController->login();

        break;


    case 'autenticar':

        $authController->autenticar();

        break;


    case 'cadastro':

        $authController->cadastro();

        break;


    case 'realizarCadastro':

        $authController->realizarCadastro();

        break;


    case 'home':

        if (!isset($_SESSION['usuario'])) {

            header(
                "Location: index.php?acao=login"
            );

            exit;
        }


        require __DIR__ . '/app/views/home.php';

        break;


    case 'logout':

        $authController->logout();

        break;


    // CRUD DE USUÁRIOS

    case 'listarUsuarios':

        $usuarioController->listar();

        break;


    case 'formCadastrarUsuario':

        $usuarioController->formCadastrar();

        break;


    case 'cadastrarUsuario':

        $usuarioController->cadastrar();

        break;


    case 'formEditarUsuario':

        $usuarioController->formEditar();

        break;


    case 'editarUsuario':

        $usuarioController->editar();

        break;


    case 'excluirUsuario':

        $usuarioController->excluir();

        break;


    default:

        echo "Página não encontrada.";

        break;
}