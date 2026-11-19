<?php

function conectarBanco()
{
    $host = "localhost";
    $banco = "nexusfit";
    $usuario = "renan";
    $senha = "123456";

    try {

        $pdo = new PDO(
            "mysql:host=$host;dbname=$banco;charset=utf8mb4",
            $usuario,
            $senha
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );

        return $pdo;

    } catch (PDOException $erro) {

        die(
            "Erro ao conectar com o banco de dados: "
            . $erro->getMessage()
        );
    }
}