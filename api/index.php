<?php

/**
 * index.php — Front Controller
 *   GET http://localhost:8000/status
 *   GET http://localhost:8000/pedidos
 *   GET http://localhost:8000/pedidos/3
 */

require_once __DIR__ . '/src/PedidoRepository.php';
require_once __DIR__ . '/src/PedidoController.php';

use App\PedidoController;
use App\PedidoRepository;

header('Content-Type: application/json; charset=utf-8');

$controller = new PedidoController(new PedidoRepository());

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rtrim($uri, '/');
$segmentos = explode('/', trim($uri, '/'));

$resultado = null;

if ($uri === '' || $segmentos[0] === '') {
    $resultado = [
        'status' => 404,
        'body' => ['erro' => 'Rota não encontrada'],
    ];
} elseif ($segmentos[0] === 'status' && count($segmentos) === 1) {
    $resultado = $controller->status();
} elseif ($segmentos[0] === 'pedidos' && count($segmentos) === 1) {
    $resultado = $controller->index();
} elseif ($segmentos[0] === 'pedidos' && count($segmentos) === 2 && is_numeric($segmentos[1])) {
    $resultado = $controller->show((int) $segmentos[1]);
} else {
    $resultado = [
        'status' => 404,
        'body' => ['erro' => 'Rota não encontrada'],
    ];
}

http_response_code($resultado['status']);
echo json_encode($resultado['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
