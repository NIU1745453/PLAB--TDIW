<?php
require_once __DIR__ . '/../model/productes.php';
$terme = trim($_GET['cerca'] ?? '');
$productes = $terme !== '' ? cercar_productes($terme) : [];
require __DIR__ . '/../resource_menu.php';
require __DIR__ . '/../views/cercar_productes.php';
require __DIR__ . '/../resource_footer.php';
