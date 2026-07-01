<?php

namespace App;

class PedidoRepository
{
    private string $caminhoArquivo;

    public function __construct(?string $caminhoArquivo = null)
    {
        // Permite injetar um caminho alternativo (útil para testes),
        // mas usa o arquivo padrão de produção quando nenhum é informado.
        $this->caminhoArquivo = $caminhoArquivo ?? __DIR__ . '/../data/pedidos.json';
    }

    /**
     * Retorna todos os pedidos cadastrados.
     *
     * @return array<int, array<string, mixed>>
     */
    public function todos(): array
    {
        if (!file_exists($this->caminhoArquivo)) {
            return [];
        }

        $conteudo = file_get_contents($this->caminhoArquivo);
        $dados = json_decode($conteudo, true);

        return is_array($dados) ? $dados : [];
    }

    /**
     * Busca um pedido específico pelo seu identificador.
     *
     * @return array<string, mixed>|null Retorna null quando o pedido não existe.
     */
    public function buscarPorId(int $id): ?array
    {
        foreach ($this->todos() as $pedido) {
            if (isset($pedido['id']) && (int) $pedido['id'] === $id) {
                return $pedido;
            }
        }

        return null;
    }
}
