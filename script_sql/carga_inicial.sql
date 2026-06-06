CREATE DATABASE IF NOT EXISTS sistema_coordenacao
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE sistema_coordenacao;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS autorizacao;
DROP TABLE IF EXISTS auditoria;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS autorizacoes_status;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS series;
DROP TABLE IF EXISTS cursos;

SET FOREIGN_KEY_CHECKS = 1;

-- CURSOS
CREATE TABLE cursos (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(250) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO cursos VALUES
(1,'Desenvolvimento de Sistemas'),
(2,'Eletromecânica'),
(3,'Multimídia'),
(4,'Produção de Aúdio e Vídeo');

-- SÉRIES
CREATE TABLE series (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO series VALUES
(1,'1º Ano'),
(2,'2º Ano'),
(3,'3º Ano');

-- USUÁRIOS
CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    nome_usuario VARCHAR(100) NOT NULL,
    senha VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    ip VARCHAR(100) NOT NULL,
    permissao_administrador TINYINT(1) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO usuarios VALUES
(1,'vitor','vitor_h',
'$2y$10$Fv4b7hP40OcwoIiz7O/QL.euJdACZSDHlWC..XrisgTtiiCx6YF5W',
'vitorhuabmo@gmail.com','::1',1);

-- STATUS DAS AUTORIZAÇÕES
CREATE TABLE autorizacoes_status (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO autorizacoes_status VALUES
(1,'Entrada'),
(2,'Saída'),
(3,'Almoço/Lanche'),
(4,'Saída com retorno'),
(5,'Fardamento incompleto'),
(6,'Outros');

-- ALUNOS
CREATE TABLE alunos (
    id INT NOT NULL AUTO_INCREMENT,
    matricula INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    id_serie INT NOT NULL,
    id_curso INT NOT NULL,
    PRIMARY KEY (id),
    KEY id_serie (id_serie),
    KEY id_curso (id_curso),
    CONSTRAINT alunos_ibfk_1
        FOREIGN KEY (id_serie)
        REFERENCES series(id),
    CONSTRAINT alunos_ibfk_2
        FOREIGN KEY (id_curso)
        REFERENCES cursos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- AUDITORIA
CREATE TABLE auditoria (
    id INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    data DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY id_usuario (id_usuario),
    CONSTRAINT auditoria_ibfk_1
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- AUTORIZAÇÃO
CREATE TABLE autorizacao (
    id INT NOT NULL AUTO_INCREMENT,
    id_aluno INT NOT NULL,
    status_id INT NOT NULL,
    data_emissao DATETIME NOT NULL,
    data_vigencia DATETIME NOT NULL,
    hora TIME DEFAULT NULL,
    descricao VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    KEY id_aluno (id_aluno),
    KEY status_id (status_id),
    CONSTRAINT autorizacao_ibfk_1
        FOREIGN KEY (id_aluno)
        REFERENCES alunos(id),
    CONSTRAINT autorizacao_ibfk_4
        FOREIGN KEY (status_id)
        REFERENCES autorizacoes_status(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;