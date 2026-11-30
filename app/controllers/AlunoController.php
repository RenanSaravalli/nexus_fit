<?php
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../models/Treino.php';
class AlunoController
{
    private $historicoModel;
    private $treinoModel;
    private $alunoId;
    public function __construct($pdo)
    {
        exigirPerfil('aluno');
        $this->alunoId = $_SESSION['usuario']['id'];
        $this->historicoModel = new Historico($pdo);
        $this->treinoModel = new Treino($pdo);
    }
    public function listar()
    {
        $treinos = $this->historicoModel->meusTreinos($this->alunoId);
        require __DIR__ . '/../views/aluno/listar.php';
    }
    public function visualizar()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $treino = $this->historicoModel->buscarTreino($id, $this->alunoId);
        if (!$treino) { http_response_code(404); exit('Treino não encontrado.'); }
        $exercicios = $this->treinoModel->listarExercicios($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            conferirPost();
            if (!$exercicios) $erro = 'Este treino ainda não possui exercícios.';
            else redirecionar('executarTreino&id=' . $this->historicoModel->iniciar($treino, $this->alunoId));
        }
        require __DIR__ . '/../views/aluno/visualizar.php';
    }
    public function executar()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $historico = $this->historicoModel->buscar($id, $this->alunoId);
        if (!$historico) { http_response_code(404); exit('Execução não encontrada.'); }
        if ($historico['status'] !== 'iniciado') redirecionar('historico');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            conferirPost();
            $marcados = is_array($_POST['concluidos'] ?? null) ? $_POST['concluidos'] : [];
            $acao = campo('operacao');
            try {
                $this->historicoModel->atualizar($id, $this->alunoId, $marcados, $acao);
                redirecionar(in_array($acao, ['concluir', 'encerrar']) ? 'historico' : 'executarTreino&id=' . $id);
            } catch (RuntimeException $erroExecucao) { $erro = $erroExecucao->getMessage(); }
        }
        $exercicios = $this->historicoModel->exercicios($id);
        require __DIR__ . '/../views/aluno/executar.php';
    }
    public function historico()
    {
        $historicos = $this->historicoModel->listar($this->alunoId);
        require __DIR__ . '/../views/aluno/historico.php';
    }
}
