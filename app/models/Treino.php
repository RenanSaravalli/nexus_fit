<?php

class Treino
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarDoProfessor($professorId)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM treinos WHERE excluido = 0 AND professor_id = ? ORDER BY id DESC');
        $consulta->execute([$professorId]);
        return $consulta->fetchAll();
    }

    public function buscarDoProfessor($id, $professorId)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM treinos WHERE excluido = 0 AND id = ? AND professor_id = ?');
        $consulta->execute([$id, $professorId]);
        return $consulta->fetch();
    }

    public function listarExercicios($treinoId)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM exercicios WHERE treino_id = ? ORDER BY id');
        $consulta->execute([$treinoId]);
        return $consulta->fetchAll();
    }

    public function salvar($id, $professorId, $dados, $exercicios)
    {
        // O treino e seus exercícios são salvos juntos ou nenhuma alteração é feita.
        $this->pdo->beginTransaction();
        try {
            if ($id) {
                $consulta = $this->pdo->prepare('UPDATE treinos SET nome = ?, objetivo = ?,
                    grupo_muscular = ?, enfase = ?, dificuldade = ? WHERE excluido = 0 AND id = ? AND professor_id = ?');
                $consulta->execute([$dados['nome'], $dados['objetivo'], $dados['grupo_muscular'],
                    $dados['enfase'], $dados['dificuldade'], $id, $professorId]);
                $consulta = $this->pdo->prepare('DELETE FROM exercicios WHERE treino_id = ?');
                $consulta->execute([$id]);
            } else {
                $consulta = $this->pdo->prepare('INSERT INTO treinos
                    (nome, objetivo, grupo_muscular, enfase, dificuldade, data_criacao, professor_id)
                    VALUES (?, ?, ?, ?, ?, CURRENT_DATE, ?)');
                $consulta->execute([$dados['nome'], $dados['objetivo'], $dados['grupo_muscular'],
                    $dados['enfase'], $dados['dificuldade'], $professorId]);
                $id = $this->pdo->lastInsertId();
            }

            // Copiamos os exercícios para permitir uma prescrição própria em cada treino.
            $consulta = $this->pdo->prepare('INSERT INTO exercicios
                (treino_id, nome, series, repeticoes, observacao) VALUES (?, ?, ?, ?, ?)');
            foreach ($exercicios as $exercicio) {
                $consulta->execute([$id, $exercicio['nome'], $exercicio['series'],
                    $exercicio['repeticoes'], $exercicio['observacao']]);
            }
            $this->pdo->commit();
            return $id;
        } catch (Exception $erro) {
            $this->pdo->rollBack();
            throw $erro;
        }
    }

    public function listarAlunos()
    {
        return $this->pdo->query("SELECT id, nome, email FROM usuarios WHERE tipo = 'aluno' ORDER BY nome")->fetchAll();
    }

    public function listarAlunosVinculados($treinoId)
    {
        $consulta = $this->pdo->prepare('SELECT usuarios.id, usuarios.nome, usuarios.email
            FROM aluno_treino INNER JOIN usuarios ON usuarios.id = aluno_treino.aluno_id
            WHERE aluno_treino.treino_id = ? ORDER BY usuarios.nome');
        $consulta->execute([$treinoId]);
        return $consulta->fetchAll();
    }

    public function vincularAluno($treinoId, $alunoId)
    {
        // Não cria um segundo vínculo quando o mesmo formulário é enviado novamente.
        $consulta = $this->pdo->prepare('INSERT INTO aluno_treino (aluno_id, treino_id, data_vinculo)
            SELECT ?, ?, CURRENT_DATE FROM usuarios WHERE id = ? AND tipo = \'aluno\'
            AND NOT EXISTS (SELECT 1 FROM aluno_treino WHERE aluno_id = ? AND treino_id = ?)');
        $consulta->execute([$alunoId, $treinoId, $alunoId, $alunoId, $treinoId]);
        return $consulta->rowCount() > 0;
    }
    public function excluir($id, $professorId)
    {
        $consulta = $this->pdo->prepare('UPDATE treinos SET excluido = 1 WHERE id = ? AND professor_id = ?');
        $consulta->execute([$id, $professorId]);
    }
    public function contarAlunos($professorId)
    {
        $consulta = $this->pdo->prepare('SELECT COUNT(DISTINCT aluno_id) FROM aluno_treino
            JOIN treinos ON treinos.id = aluno_treino.treino_id WHERE professor_id = ? AND excluido = 0');
        $consulta->execute([$professorId]);
        return $consulta->fetchColumn();
    }
}
