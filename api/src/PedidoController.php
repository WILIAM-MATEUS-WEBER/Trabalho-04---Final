<?php

namespace App;

class PedidoController
{
    private PedidoRepository $repositorio;

    public function __construct(PedidoRepository $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    /**
     * GET /status
     */
    public function status(): array
    {
        return [
            'status' => 200,
            'body' => [
                'nome' => 'RestauranteOS Pedidos API',
                'versao' => '1.0.0',
                'status' => 'ok',
            ],
        ];
    }

    /**
     * GET /pedidos
     */
    public function index(): array
    {
        $pedidos = $this->repositorio->todos();

        return [
            'status' => 200,
            'body' => [
                'total' => count($pedidos),
                'dados' => $pedidos,
            ],
        ];
    }

    /**
     * GET /pedidos/{id}
     */
    public function show(int $id): array
    {
        $pedido = $this->repositorio->buscarPorId($id);

        if ($pedido === null) {
            return [
                'status' => 404,
                'body' => [
                    'erro' => 'Pedido não encontrado',
                    'id_consultado' => $id,
                ],
            ];
        }

        return [
            'status' => 200,
            'body' => $pedido,
        ];
    }
}
