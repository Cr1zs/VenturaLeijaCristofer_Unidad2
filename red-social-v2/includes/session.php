<?php
function iniciar_sesion_segura() {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false, 
        'httponly' => true,
        'samesite' => 'Lax', 
    ]);
    session_start();
    $timeout = 15 * 60;
    if (isset($_SESSION['last_activity']) 
        && time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        header('Location: index.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}
function verificar_sesion() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
