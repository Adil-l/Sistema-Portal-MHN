# Instruções do Projeto — Biobanco Museu

Este arquivo serve como guia de contexto para o desenvolvimento e manutenção do sistema Biobanco.

## 🏗️ Arquitetura
O sistema é dividido em duas partes principais:
1.  **/biobanco**: Portal público desenvolvido em PHP Vanilla. Utiliza cURL para consumir a API.
2.  **/biobanco-api**: Backend administrativo desenvolvido em Laravel 12 (com Carbon 3).

## 🗄️ Banco de Dados
- **Tipo**: MySQL
- **Configuração de Conexão**: Os detalhes da conexão (host, porta, nome do banco de dados, usuário, senha) devem ser configurados nos arquivos `.env` de ambos os sistemas.
- **Nota Importante**: Ambos os sistemas (Portal e API) devem apontar para a mesma instância do MySQL para garantir a sincronização dos dados.

## ⚙️ Configuração de Ambiente (.env)
### Portal PHP (`biobanco/.env`)
- `DB_HOST`: Host do MySQL (ex: `127.0.0.1`)
- `DB_PORT`: Porta do MySQL (ex: `3306`)
- `DB_DATABASE`: Nome do banco de dados MySQL
- `DB_USERNAME`: Usuário do MySQL
- `DB_PASSWORD`: Senha do MySQL
- `API_BASE_URL`: Geralmente `http://localhost:8000/api`.
- `STORAGE_BASE_URL`: Geralmente `http://localhost:8000/storage`.

### API Laravel (`biobanco-api/.env`)
- `DB_CONNECTION=mysql`
- `DB_HOST`: Host do MySQL (ex: `127.0.0.1`)
- `DB_PORT`: Porta do MySQL (ex: `3306`)
- `DB_DATABASE`: Nome do banco de dados MySQL
- `DB_USERNAME`: Usuário do MySQL
- `DB_PASSWORD`: Senha do MySQL

## 🚀 Fluxo de Trabalho (Dev)
Para rodar o sistema localmente:
1.  **API**: No diretório `biobanco-api`, execute `php artisan serve` (Porta 8000).
2.  **Portal**: No diretório `biobanco`, execute `php -S localhost:4000` (Porta 4000).

## 🛠️ Convenções e Fixes
- **Parsing de .env**: O portal PHP usa um parser manual em `biobanco/config/db.php`. Ele foi refatorado para ser robusto contra linhas sem o caractere `=`.
- **Imagens**: A API serve as imagens via link simbólico em `public/storage`. Certifique-se de que o link aponta para `storage/app/public`.
