<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../model/usuaris.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ../index.php?accio=login');
    exit;
}

$errors = [];
$usuari = get_usuari_per_id((int)$_SESSION['user_id']);
if (!$usuari) { http_response_code(404); exit('No s’ha trobat l’usuari.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $cognoms = trim($_POST['cognoms'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $codi_postal = trim($_POST['codi_postal'] ?? '');
    $direccio = trim($_POST['direccio'] ?? '');
    $aniversari = $_POST['aniversari'] ?? '';
    $nomImatge = null;
    $fitxerMogut = null;

    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Nom i correu vàlids són obligatoris.';

    $actual = get_usuari_per_email($email);
    if ($actual && (int)$actual['id_user'] !== (int)$_SESSION['user_id']) $errors[] = 'Aquest correu ja està registrat.';
    if ($actual === null) $errors[] = 'No s’ha pogut comprovar el correu.';

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['profile_image'];
        if ($file['error'] !== UPLOAD_ERR_OK) $errors[] = 'Error en pujar la imatge.';
        elseif ($file['size'] > 2 * 1024 * 1024) $errors[] = 'La imatge no pot superar els 2 MB.';
        else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
            if (!isset($extensions[$mime])) $errors[] = 'Només s’admeten imatges JPG, PNG o WEBP.';
            else {
                $directori = dirname(__DIR__) . '/uploadedFiles';
                if (!is_dir($directori)) mkdir($directori, 0755, true);
                if (!is_writable($directori)) $errors[] = 'La carpeta uploadedFiles no té permisos d’escriptura.';
                else {
                    $nomImatge = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                    $fitxerMogut = $directori . '/' . $nomImatge;
                    if (!move_uploaded_file($file['tmp_name'], $fitxerMogut)) {
                        $errors[] = 'No s’ha pogut desar la imatge.';
                        $nomImatge = null;
                    }
                }
            }
        }
    }

    if (!$errors) {
        $ok = actualitzar_perfil((int)$_SESSION['user_id'], $nom, $cognoms, $email,
            $codi_postal, $direccio, $aniversari ?: null, $nomImatge);
        if ($ok) {
            $_SESSION['user_name'] = $nom;
            $_SESSION['user_email'] = $email;
            header('Location: editar_perfil.php?actualitzat=1');
            exit;
        }
        if ($fitxerMogut && is_file($fitxerMogut)) unlink($fitxerMogut);
        $errors[] = 'No s’han pogut actualitzar les dades.';
    }
    $usuari = array_merge($usuari, compact('nom','cognoms','email','codi_postal','direccio','aniversari'));
}

require __DIR__ . '/../resource_menu.php';
require __DIR__ . '/../views/editar_perfil.php';
require __DIR__ . '/../resource_footer.php';
