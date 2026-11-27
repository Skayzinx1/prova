CREATE DATABASE IF NOT EXISTS curso_db CHARACTER SET utf8mb4;
USE curso_db;
-- Tabela de exemplo: um campo de cada tipo, sem repetir ID ou BOOLEAN.
CREATE TABLE IF NOT EXISTS cadastros (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 cnpj CHAR(14) UNIQUE,
 descricao TEXT,
 quantidade INT,
 valor DECIMAL(10,2),
 data_inicio DATE,
 data_evento DATETIME,
 ativo BOOLEAN DEFAULT TRUE
);
