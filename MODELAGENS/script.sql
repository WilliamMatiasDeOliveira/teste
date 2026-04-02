
DROP DATABASE IF EXISTS sintricomjp_com_br_1;


CREATE DATABASE IF NOT EXISTS sintricomjp_com_br_1
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE sintricomjp_com_br_1;

# TABELA DO USUARIO ADMIN
CREATE TABLE IF NOT EXISTS users(
	id BIGINT PRIMARY KEY AUTO_INCREMENT,
	email VARCHAR(255) NOT NULL UNIQUE,
	senha VARCHAR(255) NOT NULL
);

# TABELA DO COROUSSEL
CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    descricao TEXT,
    imagem VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(email, senha) VALUES ('williammatiasjau@hotmail.com', '$2y$10$MZVSKYGC26I2NyVVWEeWSexyitmesqXtg0AJnf5H49/bXSk297f/2');


