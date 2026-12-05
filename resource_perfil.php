<?php
    if(isset($_SESSION['USER']) && !empty($_SESSION['USER']))
    {
        include_once __DIR__ . '/controller/perfil.php';
    }
?>