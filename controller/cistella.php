<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../model/productes.php';
$carrito = $_SESSION['carrito'] ?? [];
$productes = [];
$total = 0;
foreach ($carrito as $id => $quantitat) {
    $p = get_producte((int)$id);
    if ($p) {
        $p['quantitat'] = (int)$quantitat;
        $p['subtotal'] = (float)$p['preu'] * (int)$quantitat;
        $total += $p['subtotal'];
        $productes[] = $p;
    }
}
require __DIR__ . '/../resource_menu.php';
require __DIR__ . '/../views/cistella.php';
require __DIR__ . '/../resource_footer.php';
