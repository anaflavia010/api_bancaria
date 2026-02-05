# API Bancária

Esta aplicação é uma API bancária simples desenvolvida em Laravel, com funcionalidades de depósito, saque e consulta de saldo, incluindo suporte a múltiplas moedas com conversão básica. O projeto foi desenvolvido como parte de um teste técnico e tem foco em regras de negócio simples e testes automatizados.

## Tecnologias utilizadas

- PHP 8+
- Laravel
- PHPUnit
- Banco de dados SQLite (utilizado nos testes)

## Funcionalidades

- Registrar depósitos em uma conta
- Realizar saques com verificação de saldo
- Consultar saldo por conta
- Conversão de moedas utilizando taxas fixas definidas no código
- Testes automatizados para todas as operações principais

## Instalação

1. Clonar o repositório
```bash
git clone <url-do-repositorio>
cd <nome-do-projeto>
```

2. Instalar as dependências
```bash
composer install
```

3. Configurar o arquivo .env (exemplo com SQLite)
```env
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/para/database.sqlite
```

4. Criar o banco de dados SQLite
```bash
touch database/database.sqlite
```

5. Executar as migrations
```bash
php artisan migrate
```

## Execução da aplicação

```bash
php artisan serve
```

A aplicação ficará disponível em http://127.0.0.1:8000

## Endpoints da API

### Depósito

POST /api/deposito

Body (JSON):
```json
{
  "conta": "001",
  "valor": 200,
  "moeda": "BRL"
}
```

Resposta de sucesso (201):
```json
{
  "mensagem": "Depósito realizado com sucesso",
  "dados": {
    "conta": "001",
    "valor": 200,
    "moeda": "BRL",
    "tipo": "entrada"
  }
}
```

### Saque

POST /api/saque

Body (JSON):
```json
{
  "conta": "001",
  "valor": 100,
  "moeda": "BRL"
}
```

Resposta de sucesso (201):
```json
{
  "mensagem": "Saque realizado com sucesso"
}
```

Resposta de erro (400):
```json
{
  "mensagem": "Saldo insuficiente considerando conversao de moedas"
}
```

### Saldo

GET /api/saldo

Parâmetros:
- conta (obrigatório)
- moeda (opcional)

Exemplo sem moeda:
```
/api/saldo?conta=001
```

Resposta:
```json
{
  "conta": "001",
  "saldos": {
    "BRL": 100
  }
}
```

Exemplo com moeda:
```
/api/saldo?conta=001&moeda=BRL
```

Resposta:
```json
{
  "conta": "001",
  "moeda": "BRL",
  "saldo": 150
}
```

## Conversão de moedas

As taxas de conversão são fixas e definidas diretamente no código. Caso a moeda de origem seja igual à moeda de destino, a taxa utilizada é 1.

## Testes automatizados

Para executar os testes:

```bash
php artisan test
```

ou

```bash
vendor/bin/phpunit
```

Os testes cobrem depósitos, saques, consulta de saldo e validações de dados.
