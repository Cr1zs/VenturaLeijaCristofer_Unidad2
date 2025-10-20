<?php
// includes/aes.php — AES-128-GCM con clave desde .env

require_once __DIR__ . '/config.php';

$keyHex = getenv('AES_KEY');
// Valida que, tras limpiar, queden exactamente 32 hex chars
if (!preg_match('/^[0-9A-Fa-f]{32}$/', $keyHex)) {
    error_log("AES_KEY inválida: debe ser 32 hex chars. Got: " . $keyHex);
    throw new Exception("Configuración de cifrado inválida.");
}
$key = hex2bin($keyHex);

/**
 * Cifra un texto con AES-128-GCM y devuelve IV+TAG+CT en base64.
 */
function cifrar_aes(string $plaintext): string {
    global $key;
    $iv = random_bytes(12);
    $tag = '';
    $ciphertext = openssl_encrypt(
        $plaintext,
        'aes-128-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );
    return base64_encode($iv . $tag . $ciphertext);
}

/**
 * Descifra datos cifrados con cifrar_aes().
 */
function descifrar_aes(string $data): string {
    global $key;
    $bin = base64_decode($data);
    $iv  = substr($bin, 0, 12);
    $tag = substr($bin, 12, 16);
    $ct  = substr($bin, 28);
    return openssl_decrypt(
        $ct,
        'aes-128-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );
}
