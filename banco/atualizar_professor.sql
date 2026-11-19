-- Execute uma vez no banco existente. Não apaga os dados atuais.
USE nexusfit;

CREATE TABLE IF NOT EXISTS treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    objetivo VARCHAR(150) NOT NULL,
    grupo_muscular VARCHAR(100),
    enfase VARCHAR(100),
    dificuldade ENUM('iniciante', 'intermediario', 'avancado') NOT NULL,
    data_criacao DATE NOT NULL,
    professor_id INT NOT NULL,

    FOREIGN KEY (professor_id)
        REFERENCES usuarios(id)
);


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
);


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
);


CREATE TABLE IF NOT EXISTS historico_treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    treino_id INT NOT NULL,
    data_inicio DATETIME NOT NULL,
    data_fim DATETIME,
    status ENUM('iniciado', 'concluido', 'encerrado')
        DEFAULT 'iniciado',

    FOREIGN KEY (aluno_id)
        REFERENCES usuarios(id),

    FOREIGN KEY (treino_id)
        REFERENCES treinos(id)
);



CREATE TABLE IF NOT EXISTS catalogo_exercicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    professor_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    grupo_muscular VARCHAR(100),
    series INT NOT NULL,
    repeticoes INT NOT NULL,
    observacao VARCHAR(255),
    FOREIGN KEY (professor_id) REFERENCES usuarios(id)
);
