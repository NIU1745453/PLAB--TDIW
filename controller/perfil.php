<?php
    require_once __DIR__ . '/../model/usuaris.php';
    
    $user = get_usuari_per_id($_SESSION['USER']['user_id']);
    

    
    require_once __DIR__ . '/../views/perfil.php';
?>