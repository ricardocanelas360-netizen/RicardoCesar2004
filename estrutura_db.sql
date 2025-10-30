-- Criação do Banco de Dados (opcional, dependendo do ambiente)
-- CREATE DATABASE IF NOT EXISTS crud_clientes;
-- USE crud_clientes;

-- 1. Tabela Auxiliar: status_cliente
CREATE TABLE IF NOT EXISTS status_cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(50) NOT NULL UNIQUE
);

-- Inserção de dados iniciais para a tabela status_cliente
INSERT INTO status_cliente (descricao) VALUES 
('Ativo'), 
('Inativo'), 
('Pendente');

-- 2. Tabela Principal: clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    id_status INT NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_status) REFERENCES status_cliente(id)
);

-- Inserção de alguns clientes de exemplo
INSERT INTO clientes (nome, email, telefone, id_status) VALUES
('João Silva', 'joao.silva@exemplo.com', '11987654321', 1),
('Maria Souza', 'maria.souza@exemplo.com', '21998765432', 1),
('Pedro Santos', 'pedro.santos@exemplo.com', '31976543210', 2);
