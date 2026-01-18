# PHP Authentication System

Sistema de autenticação desenvolvido em **PHP puro**, com foco em **boas práticas de back-end**, segurança e organização de código.

## Funcionalidades

- Cadastro de usuário
- Login com email e senha
- Senhas criptografadas (`password_hash`)
- Autenticação com sessão
- Proteção de rotas
- Logout seguro
- Validações no back-end

## Tecnologias utilizadas

- PHP 8+
- MySQL
- PDO
- HTML5
- CSS3

## Conceitos aplicados

- MVC (estrutura simplificada)
- Programação Orientada a Objetos
- Prepared Statements
- Controle de sessão
- Validação de dados no servidor
- Segurança básica de autenticação

## Estrutura do projeto

```text
php-login-system/
│
├── config/
│   └── database.php
│
├── controllers/
│   └── AuthController.php
│
├── models/
│   └── User.php
│
├── public/
│   ├── css/
│   │   └── style.css
│   ├── index.php
│   ├── register.php
│   ├── dashboard.php
│   └── logout.php
│
└── README.md

⚙️ Como executar o projeto

Clone o repositório:

git clone https://github.com/seu-usuario/php-login-system.git


Coloque o projeto dentro do htdocs (XAMPP)

Crie o banco de dados no MySQL:

CREATE DATABASE auth_system;


Crie a tabela users:

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


Ajuste as credenciais do banco em:

config/database.php


Acesse no navegador:

http://localhost/php-login-system/public/index.php

📌 Observações

Projeto desenvolvido com foco em aprendizado e boas práticas de back-end, sem uso de frameworks, para melhor compreensão dos fundamentos do PHP.
