<?php

namespace Tests;

use App\PedidoController;
use App\PedidoRepository;
use PHPUnit\Framework\TestCase;

/**
 * Testes unitários da API de Pedidos.
 *
 * Os testes chamam o PedidoController diretamente (sem subir um servidor
 * HTTP). Isso é possível porque o controller foi desenhado para retornar
 * um array ['status' => int, 'body' => array] em vez de fazer
 * http_response_code()/echo diretamente — quem traduz isso em uma resposta
 * HTTP real é o index.php (front controller), que não entra no escopo do
 * teste unitário. Essa decisão é discutida no relatório técnico (questão
 * analítica "a" da Etapa 1).
 */
class PedidoApiTest extends TestCase
{
    private PedidoController $controller;

    protected function setUp(): void
    {
        $repositorio = new PedidoRepository(__DIR__ . '/../data/pedidos.json');
        $this->controller = new PedidoController($repositorio);
    }

    /**
     * Teste 1: GET 
     */
    public function testListagemDePedidosRetornaHttp200(): void
    {
        $resposta = $this->controller->index();

        $this->assertSame(200, $resposta['status']);
    }

    /**
     * Teste 2: valida que a estrutura do JSON retornado contém
     * os campos obrigatórios de um pedido.
     */
    public function testEstruturaDoJsonDePedidoContemCamposObrigatorios(): void
    {
        $resposta = $this->controller->show(1);
        $pedido = $resposta['body'];

        $camposObrigatorios = [
            'id',
            'mesa',
            'cliente',
            'itens',
            'forma_pagamento',
            'status',
            'data_hora',
            'valor_total',
        ];

        foreach ($camposObrigatorios as $campo) {
            $this->assertArrayHasKey($campo, $pedido, "Campo '{$campo}' ausente no pedido retornado.");
        }
    }

    /**
     * Teste 3: GET deve retornar HTTP 404.
     */
    public function testBuscaPorIdInexistenteRetornaHttp404(): void
    {
        $resposta = $this->controller->show(99999);

        $this->assertSame(404, $resposta['status']);
        $this->assertArrayHasKey('erro', $resposta['body']);
    }

    /**
     * Teste 4 (autoria própria): regra de negócio - o
     * valor_total de cada pedido deve corresponder exatamente à soma de
     * (quantidade x preco_unitario) de todos os itens daquele pedido.
     *
     * Justificativa: este teste não verifica apenas a
     * "forma" da resposta (como os três anteriores), mas a CONSISTÊNCIA
     * dos dados simulados - um tipo de erro comum em APIs reais é o
     * valor total ficar dessincronizado dos itens do pedido após uma
     * edição. Esse teste atua como uma rede de segurança para esse caso.
     */
    public function testValorTotalDoPedidoCorrespondeASomaDosItens(): void
    {
        $resposta = $this->controller->index();
        $pedidos = $resposta['body']['dados'];

        $this->assertGreaterThanOrEqual(10, count($pedidos), 'Devem existir ao menos 10 pedidos simulados.');

        foreach ($pedidos as $pedido) {
            $somaItens = 0.0;
            foreach ($pedido['itens'] as $item) {
                $somaItens += $item['quantidade'] * $item['preco_unitario'];
            }

            $this->assertEqualsWithDelta(
                $pedido['valor_total'],
                $somaItens,
                0.01,
                "Inconsistência no pedido id={$pedido['id']}: valor_total não confere com a soma dos itens."
            );
        }
    }
}
