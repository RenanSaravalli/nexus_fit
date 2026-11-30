<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');
require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/app/controllers/autorizacao.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/ProfessorController.php';
require_once __DIR__ . '/app/controllers/AlunoController.php';
verificarInatividade();
if (!isset($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(32));
$pdo = conectarBanco();
$pdo->exec("SET time_zone = '-03:00'");
$acao = $_GET['acao'] ?? 'login';
$authController = new AuthController($pdo);
$acoesProfessor = ['listarTreinos', 'formTreino', 'gerenciarExercicios', 'exerciciosProfessor', 'vincularAluno', 'excluirTreino'];
$acoesAluno = ['meusTreinos', 'visualizarTreino', 'executarTreino', 'historico'];
if (in_array($acao, $acoesProfessor, true)) $professorController = new ProfessorController($pdo);
if (in_array($acao, $acoesAluno, true)) $alunoController = new AlunoController($pdo);
switch ($acao) {
    case 'login': $authController->login(); break;
    case 'cadastro': $authController->cadastro(); break;
    case 'autenticar': $authController->autenticar(); break;
    case 'realizarCadastro': $authController->realizarCadastro(); break;
    case 'logout': $authController->logout(); break;
    case 'home':
        exigirLogin();
        $treinoModel = new Treino($pdo);
        if ($_SESSION['usuario']['tipo'] === 'professor') {
            $quantidadeTreinos = count($treinoModel->listarDoProfessor($_SESSION['usuario']['id']));
            $quantidadeAlunos = $treinoModel->contarAlunos($_SESSION['usuario']['id']);
        } else {
            $historicoModel = new Historico($pdo);
            $quantidadeTreinos = count($historicoModel->meusTreinos($_SESSION['usuario']['id']));
        }
        require __DIR__ . '/app/views/home.php'; break;
    case 'listarTreinos': $professorController->listar(); break;
    case 'formTreino':
    case 'gerenciarExercicios': $professorController->formulario(); break;
    case 'exerciciosProfessor': $professorController->exercicios(); break;
    case 'vincularAluno': $professorController->vincular(); break;
    case 'excluirTreino': $professorController->excluir(); break;
    case 'meusTreinos': $alunoController->listar(); break;
    case 'visualizarTreino': $alunoController->visualizar(); break;
    case 'executarTreino': $alunoController->executar(); break;
    case 'historico': $alunoController->historico(); break;
    default: http_response_code(404); echo 'Página não encontrada.';
}
