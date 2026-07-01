# RestauranteOS — API de Pedidos

API REST desenvolvida em PHP para o Trabalho Final da disciplina de Cloud
Computing (UNIDAVI). Tema individual: **restaurante**, recurso central:
**pedidos**.

## Sumário

- [Estrutura do projeto](#estrutura-do-projeto)
- [Pré-requisitos](#pré-requisitos)
- [Execução local sem container](#execução-local-sem-container)
- [Execução local com container (Docker)](#execução-local-com-container-docker)
- [Rotas disponíveis](#rotas-disponíveis)
- [Rodando os testes](#rodando-os-testes)
- [Integração Contínua](#integração-contínua)

## Estrutura do projeto

```
repositorio-trabalho-final/
├── api/
│   ├── index.php              # Front controller (roteamento HTTP)
│   ├── src/
│   │   ├── PedidoController.php
│   │   └── PedidoRepository.php
│   ├── data/
│   │   └── pedidos.json       # Dados simulados (12 pedidos)
│   └── tests/
│       └── PedidoApiTest.php  # Testes unitários (PHPUnit)
├── .github/
│   └── workflows/
│       └── ci.yml             # Pipeline de Integração Contínua
├── composer.json
├── phpunit.xml
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Pré-requisitos

- PHP >= 8.1 com extensão `mbstring`
- [Composer](https://getcomposer.org/)

## Execução local

```bash
# 1. Instalar dependências
composer install

# 2. Subir o servidor embutido do PHP, servindo o diretório api/
php -S localhost:8000 -t api

# 3. Testar em outro terminal
curl http://localhost:8000/status
curl http://localhost:8000/pedidos
curl http://localhost:8000/pedidos/1
curl http://localhost:8000/pedidos/9999   # deve retornar 404
```


## Rotas disponíveis

| Método | Rota              | Descrição                                  |
|--------|-------------------|---------------------------------------------|
| GET    | `/status`         | Informações de saúde da aplicação            |
| GET    | `/pedidos`        | Lista todos os pedidos (mínimo 10 registros) |
| GET    | `/pedidos/{id}`   | Retorna um pedido específico pelo ID         |

Códigos HTTP utilizados: `200` (sucesso), `404` (pedido não encontrado).

## Rodando os testes

```bash
composer install
vendor/bin/phpunit --testdox
```

São implementados 4 testes unitários (ver `api/tests/PedidoApiTest.php`):

1. `GET /pedidos` retorna HTTP 200;
2. Estrutura do JSON do pedido contém os campos obrigatórios;
3. `GET /pedidos/{id}` com ID inexistente retorna HTTP 404;
4. **Teste de autoria própria**: o `valor_total` de cada pedido deve
   corresponder exatamente à soma de `quantidade x preco_unitario` de
   todos os itens — uma validação de consistência dos dados simulados.

## Integração Contínua

O workflow `.github/workflows/ci.yml` é executado a cada `push`/`pull
request` na branch `main` e realiza:

1. Checkout do código;
2. Configuração do ambiente PHP 8.1;
3. Instalação das dependências via Composer;
4. Lint com PHP_CodeSniffer (padrão PSR-12);
5. Execução dos testes unitários com PHPUnit, gerando relatório de
   cobertura como artefato do workflow.