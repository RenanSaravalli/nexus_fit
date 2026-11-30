<?php
// Verificações simples, executadas antes de chamar os Models.
function verificarInatividade()
{
    if (isset($_SESSION['ultimo_acesso']) && time() - $_SESSION['ultimo_acesso'] > 900) {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?acao=login&expirou=1');
        exit;
    }
    if (isset($_SESSION['usuario'])) $_SESSION['ultimo_acesso'] = time();
}
function exigirLogin()
{
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php?acao=login');
        exit;
    }
}
function exigirPerfil($perfil)
{
    exigirLogin();
    if ($_SESSION['usuario']['tipo'] !== $perfil) {
        http_response_code(403);
        require __DIR__ . '/../views/auth/acesso_negado.php';
        exit;
    }
}
function conferirPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Envie os dados pelo formulário.');
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) {
        http_response_code(403);
        exit('Formulário expirado. Recarregue a página.');
    }
}
function escapar($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }
function campo($nome) { return is_string($_POST[$nome] ?? null) ? trim($_POST[$nome]) : ''; }
function redirecionar($acao) { header('Location: index.php?acao=' . $acao); exit; }
