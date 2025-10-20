<?php
function validar_contraseña_segura($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/[0-9]/', $password) &&
           preg_match('/[^a-zA-Z\d]/', $password);
}

function sanitizar_texto($texto) {
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}

function validar_imagen($file) {
    // Tamaño máximo 2 MB
    if ($file['size'] > 10 * 1024 * 1024) {
        return "Imagen demasiado grande (máx. 10 MB).";
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $permitidos = ['image/jpeg','image/png','image/gif'];
    if (!in_array($mime, $permitidos)) {
        return "Tipo de imagen no permitido.";
    }
    return true;
}


?>

