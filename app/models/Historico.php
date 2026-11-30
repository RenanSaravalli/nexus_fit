<?php
class Historico
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function meusTreinos($alunoId)
    {
        $consulta = $this->pdo->prepare('SELECT DISTINCT t.* FROM treinos t JOIN aluno_treino a ON a.treino_id = t.id WHERE a.aluno_id = ? AND t.excluido = 0 ORDER BY t.nome');
        $consulta->execute([$alunoId]);
        return $consulta->fetchAll();
    }
    public function buscarTreino($id, $alunoId)
    {
        foreach ($this->meusTreinos($alunoId) as $treino) if ($treino['id'] == $id) return $treino;
        return false;
    }
    public function buscar($id, $alunoId)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM historico_treinos WHERE id = ? AND aluno_id = ?');
        $consulta->execute([$id, $alunoId]);
        return $consulta->fetch();
    }
    public function exercicios($id)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM historico_exercicios WHERE historico_id = ? ORDER BY id');
        $consulta->execute([$id]);
        return $consulta->fetchAll();
    }
    public function listar($alunoId)
    {
        $consulta = $this->pdo->prepare('SELECT h.*, COALESCE(h.nome_treino, t.nome) AS nome FROM historico_treinos h JOIN treinos t ON t.id = h.treino_id WHERE aluno_id = ? ORDER BY h.id DESC');
        $consulta->execute([$alunoId]);
        return $consulta->fetchAll();
    }
    public function iniciar($treino, $alunoId)
    {
        $this->pdo->beginTransaction();
        try {
            // Serializa cliques repetidos do mesmo aluno para não iniciar duas execuções.
            $consulta = $this->pdo->prepare('SELECT id FROM usuarios WHERE id = ? FOR UPDATE');
            $consulta->execute([$alunoId]);
            $consulta = $this->pdo->prepare("SELECT id FROM historico_treinos WHERE aluno_id = ? AND status = 'iniciado' LIMIT 1");
            $consulta->execute([$alunoId]);
            $id = $consulta->fetchColumn();
            if (!$id) {
                $consulta = $this->pdo->prepare("INSERT INTO historico_treinos (aluno_id, treino_id, data_inicio, nome_treino) VALUES (?, ?, NOW(), ?)");
                $consulta->execute([$alunoId, $treino['id'], $treino['nome']]);
                $id = $this->pdo->lastInsertId();
                // A cópia mantém a execução e o histórico iguais mesmo se o treino for editado.
                $consulta = $this->pdo->prepare('INSERT INTO historico_exercicios (historico_id, nome, series, repeticoes, observacao)
                    SELECT ?, nome, series, repeticoes, observacao FROM exercicios WHERE treino_id = ?');
                $consulta->execute([$id, $treino['id']]);
            }
            $this->pdo->commit();
            return $id;
        } catch (Exception $erro) { $this->pdo->rollBack(); throw $erro; }
    }
    public function atualizar($id, $alunoId, $marcados, $acao)
    {
        $this->pdo->beginTransaction();
        try {
            $consulta = $this->pdo->prepare('SELECT status FROM historico_treinos WHERE id = ? AND aluno_id = ? FOR UPDATE');
            $consulta->execute([$id, $alunoId]);
            if ($consulta->fetchColumn() !== 'iniciado') throw new RuntimeException('Este treino já foi encerrado.');
            $exercicios = $this->exercicios($id);
            $quantidade = 0;
            $consulta = $this->pdo->prepare('UPDATE historico_exercicios SET concluido = ? WHERE id = ? AND historico_id = ?');
            foreach ($exercicios as $exercicio) {
                $feito = in_array((string) $exercicio['id'], $marcados, true);
                $quantidade += (int) $feito;
                $consulta->execute([(int) $feito, $exercicio['id'], $id]);
            }
            if ($acao === 'concluir' && (!$exercicios || $quantidade !== count($exercicios))) {
                throw new RuntimeException('Marque todos os exercícios antes de concluir ou use Encerrar.');
            }
            if ($acao === 'concluir' || $acao === 'encerrar') {
                $consulta = $this->pdo->prepare('UPDATE historico_treinos SET status = ?, data_fim = NOW() WHERE id = ?');
                $consulta->execute([$acao === 'concluir' ? 'concluido' : 'encerrado', $id]);
            }
            $this->pdo->commit();
        } catch (Exception $erro) { $this->pdo->rollBack(); throw $erro; }
    }
}
