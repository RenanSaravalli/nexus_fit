<?php

session_start();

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


switch ($acao) {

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


        echo "<h1>Bem-vindo ao NexusFit</h1>";

        echo "<p>Usuário: "
            . htmlspecialchars(
                $_SESSION['usuario']['nome']
            )
            . "</p>";

        echo "<p>Tipo: "
            . htmlspecialchars(
                $_SESSION['usuario']['tipo']
            )
            . "</p>";

        echo '<a href="index.php?acao=logout">
                Sair
              </a>';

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