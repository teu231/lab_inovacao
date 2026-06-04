CREATE DATABASE rastreamento;

USE rastreamento;

CREATE TABLE rastreios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    pedido INT NOT NULL,
    estado_destino CHAR(2) NOT NULL,
    data_envio DATETIME NOT NULL,
    previsao_entrega DATE NOT NULL
);

CREATE TABLE movimentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rastreio_id INT NOT NULL,
    status VARCHAR(100) NOT NULL,
    data_movimentacao DATETIME NOT NULL,

    FOREIGN KEY (rastreio_id)
    REFERENCES rastreios(id)
);
