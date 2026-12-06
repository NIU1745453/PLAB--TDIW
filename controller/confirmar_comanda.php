<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['USER'])) {
    header('Location: index.php?accio=login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Mètode no permès'); }
$user = $_SESSION['USER'];
if (is_string($user)) {
    $user = json_decode($user, true);
}
$userId = is_array($user) ? filter_var($user['user_id'] ?? null, FILTER_VALIDATE_INT) : false;
if (!$userId) {
    header('Location: index.php?accio=login');
    exit;
}
$carrito = $_SESSION['carrito'] ?? [];
if (!$carrito) {
    header('Location: index.php?accio=cistella&buit=1');
    exit;
}
require_once __DIR__ . '/../model/comandes.php';
$id_comanda = crear_comanda($userId, $carrito);
if (!$id_comanda) {
    http_response_code(500);
    exit('No s’ha pogut guardar la comanda. La cistella no s’ha buidat.');
}
$_SESSION['carrito'] = [];
$_SESSION['ultima_comanda'] = $id_comanda;
header('Location: index.php?accio=confirmacio');
exit;
