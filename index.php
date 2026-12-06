<?php
    ob_start();
    session_start();
    
    $accio = $_GET['accio'] ?? NULL;

    $pagina = NULL;

    switch ($accio) {

        case 'login':
            $pagina = 'resource_login.php';
            break;
        case 'registre':
            $pagina = 'resource_registre.php';
            break;
        case 'llistar-productes':
            $pagina = 'resource_llistar_productes.php';
            break;
        case 'cistella':
            $pagina = 'resource_cistella.php';
            break;
        default:
            $pagina = 'resource_portada.php';
            break;
    }

    require __DIR__ . '/resource_menu.php';    // layout: top
    require __DIR__ . '/' . $pagina;           // what changes
    require __DIR__ . '/resource_footer.php';  // layout: bottom

    //que las consultas sean directamente al controlador y no al Index.php
?>