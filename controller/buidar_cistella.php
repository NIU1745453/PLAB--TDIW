<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$_SESSION['carrito'] = [];
header('Location: index.php?accio=cistella');
exit;
