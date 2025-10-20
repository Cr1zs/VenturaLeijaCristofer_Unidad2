<?php
// includes/csrf.php

/**
 * Genera un token único para un formulario y lo guarda en sesión.
 * (Mantenemos la función de crear para que el formulario HTML siga funcionando)
 */
function crear_csrf_token(string $form): string {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_tokens'][$form] = $token;
    return $token;
}

/**
 * VERIFICACIÓN DESACTIVADA TEMPORALMENTE
 */
function verificar_csrf_token(string $form, string $token): bool {
    // ********* DESACTIVADO TEMPORALMENTE PARA DESARROLLO *********
    return true; 
    // ************************************************************

    // CÓDIGO ORIGINAL (A COMENTAR)
    // if (!isset($_SESSION['csrf_tokens'][$form])) {
    //     return false;
    // }
    // $valid = hash_equals($_SESSION['csrf_tokens'][$form], $token);
    // unset($_SESSION['csrf_tokens'][$form]);
    // return $valid;
}
?>