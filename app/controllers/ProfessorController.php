<?php

require_once __DIR__ . '/../models/Exercicio.php';
require_once __DIR__ . '/../models/Treino.php';

class ProfessorController
{
    private $exercicioModel;
    private $treinoModel;
    private $professorId;

    public function __construct($pdo)
    {
        exigirPerfil('professor');
        $this->professorId = $_SESSION['usuario']['id'];
        $this->exercicioModel = new Exercicio($pdo);
        $this->treinoModel = new Treino($pdo);
    }

    private function conferirFormulario()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Envie os dados pelo formulário.');
        }
        if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) {
            http_response_code(403);
            exit('Formulário expirado. Recarregue a página e tente novamente.');
        }
    }

    private function buscarTreino($id)
    {
        $treino = $this->treinoModel->buscarDoProfessor($id, $this->professorId);
        if (!$treino) {
            http_response_code(404);
            exit('Treino não encontrado para este professor.');
        }
        return $treino;
    }

    public function exercicios()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $this->buscarTreino($id ?: 0);
        $dados = ['nome' => '', 'grupo_muscular' => '', 'series' => 3, 'repeticoes' => 12, 'observacao' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->conferirFormulario();
            foreach ($dados as $campo => $valor) {
                $dados[$campo] = campo($campo);
            }
            if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 100
                || mb_strlen($dados['grupo_muscular']) > 100 || mb_strlen($dados['observacao']) > 255) {
                $erro = 'Informe o nome (até 100 caracteres) e respeite o tamanho dos demais campos.';
            } elseif (!$this->numeroValido($dados['series']) || !$this->numeroValido($dados['repeticoes'])) {
                $erro = 'Séries e repetições devem ser números inteiros de 1 a 999.';
            } else {
                $this->exercicioModel->cadastrar($this->professorId, $dados);
                $_SESSION['mensagem'] = 'Exercício cadastrado no catálogo.';
                header('Location: index.php?acao=gerenciarExercicios&id=' . $id);
                exit;
            }
        }
        $exercicios = $this->exercicioModel->listarDoProfessor($this->professorId);
        require __DIR__ . '/../views/professor/exercicios.php';
    }

    private function numeroValido($numero)
    {
        return filter_var($numero, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]) !== false;
    }

    public function listar()
    {
        $treinos = $this->treinoModel->listarDoProfessor($this->professorId);
        require __DIR__ . '/../views/professor/listar.php';
    }

    public function formulario()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        if (isset($_GET['id']) && (!$id || $id < 1)) {
            http_response_code(404);
            exit('Treino inválido.');
        }
        $treino = $id ? $this->buscarTreino($id) : [
            'nome' => '', 'objetivo' => '', 'grupo_muscular' => '', 'enfase' => '', 'dificuldade' => 'iniciante'
        ];
        $atuais = $id ? $this->treinoModel->listarExercicios($id) : [];
        $catalogo = $this->exercicioModel->listarDoProfessor($this->professorId);
        // Chaves diferentes separam exercícios já salvos de novos itens do catálogo.
        $opcoes = [];
        foreach ($atuais as $exercicio) {
            $opcoes['atual_' . $exercicio['id']] = $exercicio;
        }
        // O treino guarda uma cópia do exercício. Não repetir o mesmo nome no catálogo.
        $nomesDisponiveis = [];
        foreach ($atuais as $exercicio) {
            $nomesDisponiveis[] = mb_strtolower(trim($exercicio['nome']));
        }
        foreach ($catalogo as $exercicio) {
            $nome = mb_strtolower(trim($exercicio['nome']));
            if (!in_array($nome, $nomesDisponiveis, true)) {
                $opcoes['catalogo_' . $exercicio['id']] = $exercicio;
                $nomesDisponiveis[] = $nome;
            }
        }
        $selecionados = [];
        foreach ($atuais as $exercicio) {
            $selecionados[] = 'atual_' . $exercicio['id'];
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->conferirFormulario();
            foreach (['nome', 'objetivo', 'grupo_muscular', 'enfase', 'dificuldade'] as $campo) {
                $treino[$campo] = $_GET['acao'] === 'gerenciarExercicios' ? $treino[$campo] : campo($campo);
            }
            $selecionados = is_array($_POST['selecionados'] ?? null) ? $_POST['selecionados'] : [];
            $selecionados = array_unique($selecionados, SORT_REGULAR);
            $exercicios = [];
            foreach ($selecionados as $chave) {
                if (!is_string($chave) || !isset($opcoes[$chave])) {
                    $erro = 'Selecione somente exercícios do seu catálogo ou deste treino.';
                    break;
                }
                $opcoes[$chave]['series'] = $_POST['series'][$chave] ?? '';
                $opcoes[$chave]['repeticoes'] = $_POST['repeticoes'][$chave] ?? '';
                if (!$this->numeroValido($opcoes[$chave]['series']) || !$this->numeroValido($opcoes[$chave]['repeticoes'])) {
                    $erro = 'Séries e repetições devem ser números inteiros de 1 a 999.';
                }
                $exercicios[] = $opcoes[$chave];
            }
            if ($treino['nome'] === '' || mb_strlen($treino['nome']) > 100
                || $treino['objetivo'] === '' || mb_strlen($treino['objetivo']) > 150
                || mb_strlen($treino['grupo_muscular']) > 100 || mb_strlen($treino['enfase']) > 100) {
                $erro = 'Preencha nome e objetivo e respeite o tamanho dos campos.';
            } elseif (!in_array($treino['dificuldade'], ['iniciante', 'intermediario', 'avancado'], true)) {
                $erro = 'Selecione uma dificuldade válida.';
            } elseif (!$selecionados && $_GET['acao'] === 'gerenciarExercicios') {
                $erro = 'Selecione pelo menos um exercício para o treino.';
            }
            if (!isset($erro)) {
                if ($_GET['acao'] === 'formTreino') $exercicios = $atuais;
                $id = $this->treinoModel->salvar($id, $this->professorId, $treino, $exercicios);
                $_SESSION['mensagem'] = 'Treino salvo. Continue para a próxima etapa.';
                header('Location: index.php?acao=' . ($_GET['acao'] === 'formTreino' ? 'gerenciarExercicios' : 'vincularAluno') . '&id=' . $id);
                exit;
            }
        }
        require __DIR__ . '/../views/professor/' . ($_GET['acao'] === 'gerenciarExercicios' ? 'gerenciar.php' : 'formulario.php');
    }

    public function vincular()
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
        $treino = $this->buscarTreino($id ?: 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->conferirFormulario();
            $alunoId = filter_var($_POST['aluno_id'] ?? '', FILTER_VALIDATE_INT);
            if (!$alunoId || !$this->treinoModel->vincularAluno($id, $alunoId)) {
                $erro = 'Selecione um aluno válido que ainda não esteja vinculado.';
            } else {
                $_SESSION['mensagem'] = 'Aluno vinculado ao treino.';
                header('Location: index.php?acao=vincularAluno&id=' . $id);
                exit;
            }
        }
        $alunos = $this->treinoModel->listarAlunos();
        $vinculados = $this->treinoModel->listarAlunosVinculados($id);
        $idsVinculados = array_column($vinculados, 'id');
        $exercicios = $this->treinoModel->listarExercicios($id);
        require __DIR__ . '/../views/professor/vincular.php';
    }
    public function excluir()
    {
        conferirPost();
        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $this->buscarTreino($id ?: 0);
        $this->treinoModel->excluir($id, $this->professorId);
        redirecionar('listarTreinos');
    }
}
