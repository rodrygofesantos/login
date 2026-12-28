# Sistema de Login em PHP

Projeto didático de autenticação com **PHP**, **PDO** e **MySQL**: cadastro de usuário, login, sessão e logout.

## O que você vai aprender

- Conectar o PHP ao MySQL com PDO e consultas preparadas, que evitam injeção de SQL
- Guardar senhas com `password_hash` e conferi-las com `password_verify`
- Proteger uma página usando `$_SESSION`
- Escapar a saída com `htmlspecialchars`, que evita XSS

## Como executar

**Requisitos:** PHP com a extensão `pdo_mysql` e MySQL ou MariaDB.

1. Clone o repositório:
   ```bash
   git clone https://github.com/rodrygofesantos/login.git
   cd login
   ```
2. Crie o banco de dados:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
3. Se necessário, informe a conexão pelas variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`. Os valores padrão estão em `app/config.php`.
4. Inicie o servidor na raiz do projeto:
   ```bash
   php -S localhost:8000
   ```
5. Acesse http://localhost:8000/public/index.php

## Estrutura

| Caminho | Função |
|---|---|
| `app/config.php` | Conexão com o banco via PDO |
| `sql/schema.sql` | Criação do banco e da tabela `usuarios` |
| `public/index.php` | Tela de login |
| `public/register.php` e `salvar_usuario.php` | Cadastro de usuário |
| `public/login.php` e `logout.php` | Abertura e encerramento da sessão |
| `public/listar_usuarios.php` | Página restrita a quem fez login |

## Desafio

Inclua a opção de alterar a senha, exigindo a senha atual antes de salvar a nova.

## Continue na trilha

Próximo passo: [crud](https://github.com/rodrygofesantos/crud). Veja todas as trilhas no [perfil](https://github.com/rodrygofesantos).

**Prof. Rodrigo Fernandes dos Santos**
