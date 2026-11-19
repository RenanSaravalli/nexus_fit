<?php

class Usuario
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    public function listarTodos()
    {
        $sql = "
            SELECT *
            FROM usuarios
            ORDER BY id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    public function buscarPorId($id)
    {
        $sql = "
            SELECT *
            FROM usuarios
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id);

        $stmt->execute();

        return $stmt->fetch();
    }

    public function buscarPorCpf($cpf)
{
    $sql = "
        SELECT *
        FROM usuarios
        WHERE cpf = :cpf
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->bindValue(':cpf', $cpf);

    $stmt->execute();

    return $stmt->fetch();
}


    public function cadastrar(
        $nome,
        $email,
        $cpf,
        $senha,
        $telefone,
        $tipo
    ) {

        $sql = "
            INSERT INTO usuarios
            (
                nome,
                email,
                cpf,
                senha,
                telefone,
                tipo
            )
            VALUES
            (
                :nome,
                :email,
                :cpf,
                :senha,
                :telefone,
                :tipo
            )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':senha', $senha);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':tipo', $tipo);

        return $stmt->execute();
    }


    public function atualizar(
        $id,
        $nome,
        $email,
        $cpf,
        $telefone,
        $tipo,
        $senha = null
    ) {

        if ($senha) {

            $sql = "
                UPDATE usuarios
                SET
                    nome = :nome,
                    email = :email,
                    cpf = :cpf,
                    telefone = :telefone,
                    tipo = :tipo,
                    senha = :senha
                WHERE id = :id
            ";

        } else {

            $sql = "
                UPDATE usuarios
                SET
                    nome = :nome,
                    email = :email,
                    cpf = :cpf,
                    telefone = :telefone,
                    tipo = :tipo
                WHERE id = :id
            ";
        }


        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':cpf', $cpf);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':tipo', $tipo);


        if ($senha) {
            $stmt->bindValue(':senha', $senha);
        }


        return $stmt->execute();
    }


    public function excluir($id)
    {
        $sql = "
            DELETE FROM usuarios
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }
}