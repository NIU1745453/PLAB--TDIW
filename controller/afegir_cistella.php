<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('Content-Type: application/json; charset=utf-8');
$id = filter_input(INPUT_POST, 'id_producte', FILTER_VALIDATE_INT);
$quantitat = filter_input(INPUT_POST, 'quantitat', FILTER_VALIDATE_INT) ?: 1;
if (!$id || $quantitat < 1 || $quantitat > 99) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }
require_once __DIR__ . '/../model/productes.php';
if (!get_producte($id)) { http_response_code(404); echo json_encode(['ok'=>false]); exit; }
$_SESSION['carrito'] = $_SESSION['carrito'] ?? [];
$_SESSION['carrito'][$id] = min(99, ($_SESSION['carrito'][$id] ?? 0) + $quantitat);
echo json_encode(['ok'=>true, 'quantitat'=>array_sum($_SESSION['carrito'])]);
