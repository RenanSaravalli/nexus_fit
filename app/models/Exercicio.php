<?php

class Exercicio
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarDoProfessor($professorId)
    {
        $consulta = $this->pdo->prepare('SELECT * FROM catalogo_exercicios WHERE professor_id = ? ORDER BY nome');
        $consulta->execute([$professorId]);
        return $consulta->fetchAll();
    }

    public function cadastrar($professorId, $dados)
    {
        $consulta = $this->pdo->prepare('INSERT INTO catalogo_exercicios
            (professor_id, nome, grupo_muscular, series, repeticoes, observacao)
            VALUES (?, ?, ?, ?, ?, ?)');
        $consulta->execute([$professorId, $dados['nome'], $dados['grupo_muscular'],
            $dados['series'], $dados['repeticoes'], $dados['observacao']]);
    }
}
