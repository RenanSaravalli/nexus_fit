<?php

require_once __DIR__
    . '/config/conexao.php';

require_once __DIR__
    . '/app/controllers/UsuarioController.php';


$pdo = conectarBanco();


$usuarioController =
    new UsuarioController($pdo);


$acao =
    $_GET['acao'] ?? 'listarUsuarios';


switch ($acao) {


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