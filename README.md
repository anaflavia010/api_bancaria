<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
  </a>
</p>

<h1 align="center">Banco API</h1>

<p align="center">
  API bancária em Laravel para gerenciamento de contas, transações e saques e depósitos.
</p>

---

## Sobre o Projeto

Este projeto é uma API feita em **Laravel 10**, que permite:

* Consultar saldo de contas em múltiplas moedas.
* Realizar saques considerando saldo em diferentes moedas e conversão automática.
* Realizar depósitos em contas.
* Registrar transações de entrada e saída.
* Testes unitários e de feature com PHPUnit para garantir cobertura alta (>90%).

---

## Pré-requisitos

Antes de rodar o projeto, você precisa ter instalado:

* PHP >= 8.1
* Composer
* MySQL ou MariaDB
* Laravel >= 10
* XAMPP (opcional, para rodar MySQL localmente)

---

## Configuração Local

1. Abra o CMD ou PowerShell na pasta do projeto:

```cmd
cd C:\caminho\para\banco-api
```

2. Instale as dependências do Laravel:

```cmd
composer install
```

3. Configure o arquivo `.env`:

```cmd
copy .env.example .env
```

Abra o `.env` e configure o banco de dados:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_bancaria
DB_USERNAME=root
DB_PASSWORD=
```

4. Gere a chave da aplicação:

```cmd
php artisan key:generate
```

---

## Banco de Dados

1. Entre no MySQL/MariaDB:

```cmd
mysql -u root -p
```

2. Se o banco não existir:

```sql
CREATE DATABASE api_bancaria;
```

3. Rode as migrations para criar as tabelas:

```cmd
php artisan migrate
```

> Dica: Para apagar todas as tabelas e recriar do zero use:

```cmd
php artisan migrate:fresh
```

---

## Rodando a Aplicação

```cmd
php artisan serve
```

* A API ficará disponível em: `http://127.0.0.1:8000`

---

## Testes com PHPUnit

* Rodar todos os testes:

```cmd
php artisan test
```

* Rodar testes específicos:

```cmd
php artisan test --filter SaqueTest
php artisan test --filter SaldoTest
php artisan test --filter DepositoTest
```

* Os testes cobrem:

  * Saques com saldo suficiente
  * Saques usando saldo convertido de outra moeda
  * Saques insuficientes
  * Consulta de saldo com e sem conversão
  * Depósitos em contas
  * Validações de campos obrigatórios

> Lembre-se: todos os testes usam `RefreshDatabase`, então eles limpam e recriam as tabelas automaticamente antes de cada teste.

---

## Rotas da API

| Método |    Rota       | Descrição                       |
| ------ | ----------    | ----------------------------    |
| GET    | /api/saldo    | Retorna o saldo de uma conta    |
| POST   | /api/saque    | Realiza o saque de uma conta    |
| POST   | /api/deposito | Realiza o deposito de uma conta |
---

## Licença

Este projeto é licenciado sob a **MIT License**. Veja o arquivo [LICENSE](LICENSE) para mais informações.

---

<p align="center">
  Feito por Ana Flávia usando Laravel
</p>
