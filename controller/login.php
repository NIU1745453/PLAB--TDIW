<?php
if (ob_get_level() === 0) ob_start();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    require_once __DIR__ . '/../model/usuaris.php';

    $user = false;
    $errors = [];
    $old = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = get_usuari_per_email_i_password($email, $password);

        if (!$user) {
            $errors[] = "Les credencials no són correctes.";
        } else {
            $userSession = [
                'user_id' => $user['id_user'],
                'user_name' => $user['nom'],
                'user_email' => $user['email']
            ];
            $userSessionJson = json_encode($userSession, JSON_UNESCAPED_UNICODE);

            if ($userSessionJson === false) {
                $user = false;
                $errors[] = "No s'han pogut desar les dades de sessió.";
            } elseif (session_regenerate_id(true)) {
                $_SESSION['USER'] = $userSessionJson;
            } else {
                $user = false;
                $errors[] = "No s'ha pogut iniciar la sessió. Torna-ho a provar.";
            }
        }

        if (!empty($errors)) {
            $old = ['email' => $email];
        }
    }
    require_once __DIR__ . '/../views/login.php';
?>