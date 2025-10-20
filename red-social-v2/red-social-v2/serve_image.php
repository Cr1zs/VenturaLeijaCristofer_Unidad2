<?php
// serve_image.php — Sirve la imagen de publicaciones por id

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';

iniciar_sesion_segura();
verificar_sesion();

// Directorios
define('NEW_UPLOAD_DIR', 'C:/red-social-uploads/publicaciones');
define('OLD_UPLOAD_DIR', __DIR__ . '/uploads/publicaciones');

$id   = intval($_GET['id'] ?? 0);
$type = $_GET['type'] ?? '';

if ($type !== 'pub' || $id <= 0) {
    http_response_code(404);
    exit;
}

// Buscamos el nombre del archivo en BD
$stmt = $pdo->prepare("SELECT imagen FROM publicaciones WHERE id = ?");
$stmt->execute([$id]);
$filename = $stmt->fetchColumn();

if (!$filename) {
    http_response_code(404);
    exit;
}

// Tratamos de servirlo primero desde el nuevo directorio
$fileNew = NEW_UPLOAD_DIR . '/' . basename($filename);
$fileOld = OLD_UPLOAD_DIR . '/' . basename($filename);

if (file_exists($fileNew)) {
    $file = $fileNew;
} elseif (file_exists($fileOld)) {
    $file = $fileOld;
} else {
    http_response_code(404);
    exit;
}

// Ahora sí devolvemos el fichero con su MIME y tamaño
header('Content-Type: ' . mime_content_type($file));
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
