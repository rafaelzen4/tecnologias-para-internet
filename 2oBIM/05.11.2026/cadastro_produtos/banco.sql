CREATE DATABASE IF NOT EXISTS loja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(150) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL,
    CHECK (CHAR_LENGTH(TRIM(nome)) > 0),
    CHECK (CHAR_LENGTH(TRIM(categoria)) > 0),
    CHECK (preco > 0),
    CHECK (quantidade >= 0)
);
