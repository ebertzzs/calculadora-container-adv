CREATE DATABASE IF NOT EXISTS form_agendamento
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE form_agendamento;

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    data_entrada DATE NOT NULL,
    data_saida DATE DEFAULT NULL,
    pallets INT NOT NULL DEFAULT 1,
    valor_nf DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    valor_armazenagem_unitario DECIMAL(10,2) NOT NULL DEFAULT 1.30,
    taxa_adv DECIMAL(10,6) NOT NULL DEFAULT 0.001500,
    status ENUM('pendente','concluido') NOT NULL DEFAULT 'pendente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
