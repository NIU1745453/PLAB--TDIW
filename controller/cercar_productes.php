<?php
require_once __DIR__ . '/../model/productes.php';
$terme = trim($_POST['cerca'] ?? '');
$productes = $terme !== '' ? cercar_productes($terme) : [];

require __DIR__ . '/../views/cercar_productes.php';
