CREATE DATABASE IF NOT EXISTS sysregister CHARACTER SET utf8mb4;
USE sysregister;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('user','admin') NOT NULL DEFAULT 'user',
    tentativas INT NOT NULL DEFAULT 0,
    bloqueado_ate DATETIME NULL DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE usuarios
    ADD COLUMN IF NOT EXISTS perfil ENUM('user','admin') NOT NULL DEFAULT 'user',
    ADD COLUMN IF NOT EXISTS tentativas INT NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS bloqueado_ate DATETIME NULL DEFAULT NULL;

-- Conta admin inicial. Senha: admin123  (troque em "Alterar senha" no primeiro acesso)
INSERT IGNORE INTO usuarios (nome, email, senha, perfil)
VALUES ('Administrador', 'admin@sysregister.local', '$2y$10$aHKM3ARW9Xmblw6KaQ6peOpnuTEcyU9qIjch7245H83oIprXtVjdO', 'admin');
