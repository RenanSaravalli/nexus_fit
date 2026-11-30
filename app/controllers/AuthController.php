<?php
require_once __DIR__ . '/../models/Usuario.php';
class AuthController
{
    private $usuarioModel;
    public function __construct($pdo) { $this->usuarioModel = new Usuario($pdo); }
    public function login() { require __DIR__ . '/../views/auth/login.php'; }
    public function cadastro() { require __DIR__ . '/../views/auth/cadastro.php'; }
    public function autenticar()
    {
        conferirPost();
        $cpf = preg_replace('/[^0-9]/', '', campo('cpf'));
        $usuario = $this->usuarioModel->buscarPorCpf($cpf);
        if (!$usuario || !password_verify(campo('senha'), $usuario['senha'])) {
            $erro = 'CPF ou senha incorretos.';
        } elseif (!in_array($usuario['tipo'], ['aluno', 'professor'])) {
            $erro = 'Este cadastro antigo ainda não possui perfil aluno ou professor.';
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'cpf' => $usuario['cpf'],
                'tipo' => $usuario['tipo']
            ];
            $_SESSION['ultimo_acesso'] = time();
            redirecionar('home');
        }
        require __DIR__ . '/../views/auth/login.php';
    }
    public function realizarCadastro()
    {
        conferirPost();
        $nome = campo('nome');
        $email = campo('email');
        $tipo = campo('tipo');
        $cpf = preg_replace('/[^0-9]/', '', campo('cpf'));
        $telefone = preg_replace('/[^0-9]/', '', campo('telefone'));
        $senha = campo('senha');
        if (!$nome || mb_strlen($nome) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100
            || strlen($cpf) !== 11 || strlen($telefone) > 15) {
            $erro = 'Confira nome, e-mail, CPF com 11 números e telefone.';
        } elseif (strlen($senha) < 6 || $senha !== campo('confirmacao')) {
            $erro = 'A senha deve ter pelo menos 6 caracteres e ser igual à confirmação.';
        } elseif (!in_array($tipo, ['professor', 'aluno'], true)) {
            $erro = 'Selecione aluno ou professor.';
        } else {
            try {
                $this->usuarioModel->cadastrar($nome, $email, $cpf, password_hash($senha, PASSWORD_DEFAULT), $telefone, $tipo);
                $_SESSION['mensagem'] = 'Cadastro realizado. Entre com seu CPF e senha.';
                redirecionar('login');
            } catch (PDOException $erroBanco) {
                $erro = 'Não foi possível cadastrar. Confira se CPF ou e-mail já estão cadastrados.';
            }
        }
        require __DIR__ . '/../views/auth/cadastro.php';
    }
    public function logout()
    {
        conferirPost();
        $_SESSION = [];
        session_destroy();
        redirecionar('login');
    }
}
