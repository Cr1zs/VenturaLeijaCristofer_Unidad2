<?php
// includes/csrf.php

/**
 * Genera un token único para un formulario y lo guarda en sesión.
 */
function crear_csrf_token(string $form): string {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_tokens'][$form] = $token;
    return $token;
}

/**
 * Verifica y elimina el token usado.
 */
function verificar_csrf_token(string $form, string $token): bool {
    if (!isset($_SESSION['csrf_tokens'][$form])) {
        return false;
    }
    $valid = hash_equals($_SESSION['csrf_tokens'][$form], $token);
    unset($_SESSION['csrf_tokens'][$form]);
    return $valid;
}
