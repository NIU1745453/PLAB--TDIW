<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['USER'])) {
    header('Location: ../index.php?accio=login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Mètode no permès'); }
$carrito = $_SESSION['carrito'] ?? [];
if (!$carrito) {
    header('Location: cistella.php?buit=1');
    exit;
}
require_once __DIR__ . '/../model/comandes.php';
$id_comanda = crear_comanda((int)$_SESSION['USER']['user_id'], $carrito);
if (!$id_comanda) {
    http_response_code(500);
    exit('No s’ha pogut guardar la comanda. La cistella no s’ha buidat.');
}
$_SESSION['carrito'] = [];
$_SESSION['ultima_comanda'] = $id_comanda;
header('Location: confirmacio.php');  // Esto no debería ir al index.php?
exit;
