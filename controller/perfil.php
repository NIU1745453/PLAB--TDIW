<?php
    require_once __DIR__ . '/../model/usuaris.php';

    $sessionUser = $_SESSION['USER'] ?? null;
    if (is_string($sessionUser)) {
        $sessionUser = json_decode($sessionUser, true);
    }

    if (!is_array($sessionUser) || !isset($sessionUser['user_id'])) {
        http_response_code(401);
        exit('Sessió d’usuari no vàlida.');
    }

    $user = get_usuari_per_id((int)$sessionUser['user_id']);

    require_once __DIR__ . '/../views/perfil.php';
?>