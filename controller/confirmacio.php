<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: ../index.php?accio=login'); exit; }
$id_comanda = $_SESSION['ultima_comanda'] ?? null;
require __DIR__ . '/../resource_menu.php';
require __DIR__ . '/../views/confirmacio.php';
require __DIR__ . '/../resource_footer.php';
