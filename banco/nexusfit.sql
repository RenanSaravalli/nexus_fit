-- NexusFit: único arquivo de instalação do banco.
-- No phpMyAdmin, abra Importar e selecione este arquivo completo.
-- Cria o banco nexusfit e as sete tabelas. Cadastre as contas pelo aplicativo.
-- Não apaga registros. Tabelas existentes são mantidas, não atualizadas.
-- Para instalar em outro computador, use um banco novo ou já compatível.

CREATE DATABASE IF NOT EXISTS nexusfit
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE nexusfit;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(11) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(15),
    tipo ENUM('professor', 'aluno') NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    objetivo VARCHAR(150) NOT NULL,
    grupo_muscular VARCHAR(100),
    enfase VARCHAR(100),
    dificuldade ENUM('iniciante', 'intermediario', 'avancado') NOT NULL,
    data_criacao DATE NOT NULL,
    professor_id INT NOT NULL,
    excluido TINYINT NOT NULL DEFAULT 0,

    FOREIGN KEY (professor_id)
        REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS exercicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    treino_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    series INT NOT NULL,
    repeticoes INT NOT NULL,
    observacao VARCHAR(255),

    FOREIGN KEY (treino_id)
        REFERENCES treinos(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aluno_treino (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    treino_id INT NOT NULL,
    data_vinculo DATE NOT NULL,

    FOREIGN KEY (aluno_id)
        REFERENCES usuarios(id),

    FOREIGN KEY (treino_id)
        REFERENCES treinos(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS historico_treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    treino_id INT NOT NULL,
    nome_treino VARCHAR(100),
    data_inicio DATETIME NOT NULL,
    data_fim DATETIME,
    status ENUM('iniciado', 'concluido', 'encerrado')
        DEFAULT 'iniciado',

    FOREIGN KEY (aluno_id)
        REFERENCES usuarios(id),

    FOREIGN KEY (treino_id)
        REFERENCES treinos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS catalogo_exercicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    professor_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    grupo_muscular VARCHAR(100),
    series INT NOT NULL,
    repeticoes INT NOT NULL,
    observacao VARCHAR(255),
    FOREIGN KEY (professor_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS historico_exercicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    historico_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    series INT NOT NULL,
    repeticoes INT NOT NULL,
    observacao VARCHAR(255),
    concluido TINYINT NOT NULL DEFAULT 0,
    FOREIGN KEY (historico_id) REFERENCES historico_treinos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
