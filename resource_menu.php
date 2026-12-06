<?php
$base = '/';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veleria</title>
    <link rel="stylesheet" href="<?= $base ?>css/uab.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= $base ?>js/functions.js" defer></script>
</head>
<body>
<header>
    <div class="menu">
        <button id="menuButton" type="button" aria-label="Mostrar menú d'usuario"
                aria-expanded="false" aria-controls="menuCategorias">☰</button>
        <div id="menuCategorias" class="menu-categorias" hidden>
            <p><?= !empty($_SESSION['USER']) ? 'El meu compte' : 'Menú' ?></p>
            <div id="categories"><ul>
                <li><a href="<?= $base ?>index.php">Inici</a></li>
                <?php if (!empty($_SESSION['USER'])): ?>
                    <li><a href="<?= $base ?>index.php?accio=editar_perfil">Editar perfil</a></li>
                    <li><a href="<?= $base ?>index.php?accio=mis_pedidos">Les meves comandes</a></li>
                    <li><a href="<?= $base ?>index.php?accio=logout">Tancar sessió</a></li>
                <?php else: ?>
                    <li><a href="<?= $base ?>index.php?accio=registre">Registrar-se</a></li>
                    <li><a href="<?= $base ?>index.php?accio=login">Login</a></li>
                <?php endif; ?>
                <li><a href="<?= $base ?>index.php?accio=cistella">Cistella (<?= array_sum($_SESSION['carrito'] ?? []) ?>)</a></li>
            </ul></div>
        </div>
    </div>
    <h1><a href="<?= $base ?>index.php">Veleria</a></h1>
    <form action="<?= $base ?>index.php?accio=cercar_productes" method="POST"> <!-- wtf? -->
        <input type="search" name="cerca" placeholder="Buscar productes">
        <button type="submit">Buscar</button>
    </form>
</header>
