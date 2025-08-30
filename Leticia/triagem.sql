CREATE DATABASE triagem;
USE triagem;

CREATE TABLE pacientes(
 id INT AUTO_INCREMENT PRIMARY KEY, 
 nome VARCHAR (150) NOT NULL,
 idade INT NOT NULL,
 cpf VARCHAR(20) NOT NULL,
 sexo VARCHAR (10),
 data_nascimento DATE,
 telefone VARCHAR (20),
 endereco VARCHAR(200),

sintomas TEXT NOT NULL,
inicio_sintomas DATE,
doencas_preexistentes TEXT,
medicamentos TEXT,
alergias TEXT,

pressao VARCHAR(20),
temperatura VARCHAR(20),
frenquencia_cardiaca VARCHAR (10),
saturacao VARCHAR(10),

observacoes TEXT, 
data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,





);