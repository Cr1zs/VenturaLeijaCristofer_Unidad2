<?php
ob_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/csrf.php';
require_once 'includes/aes.php';
require_once 'includes/log.php';
require_once 'includes/funciones.php';

iniciar_sesion_segura();
verificar_sesion();

$userId  = $_SESSION['user_id'];
$errores = [];

// === AJAX AUTOCOMPLETE API (devuelve JSON de usuarios) ===
if (isset($_GET['autocomplete']) && isset($_GET['q'])) {
    $q = trim($_GET['q']);
    if ($q !== '' && strlen($q) >= 2) {
        $like = "%$q%";
        $stmt = $pdo->prepare("SELECT id, nombre, correo FROM usuarios WHERE (nombre LIKE ? OR correo LIKE ?) AND id != ?");
        $stmt->execute([$like, $like, $userId]);
        $sugerencias = [];
        foreach ($stmt as $row) {
            $sugerencias[] = [
                "id" => $row["id"],
                "label" => "{$row['nombre']} ({$row['correo']})"
            ];
        }
        header('Content-Type: application/json');
        echo json_encode($sugerencias);
        exit;
    }
}

// === PAGINACIÓN ===
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

// === CSRF ===
$formId = 'mensaje_form';

// === PROCESAR ENVÍO DE MENSAJE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf_token($formId, $_POST['csrf_token'] ?? '')) {
        die("CSRF inválido");
    }
    $destId = intval($_POST['destinatario_id'] ?? 0);
    $texto  = trim($_POST['mensaje'] ?? '');

    if ($texto === '' || strlen($texto) > 500) {
        $errores[] = "El mensaje no puede estar vacío ni superar 500 caracteres.";
    } else if ($destId === 0) {
        $errores[] = "Debes seleccionar un destinatario válido.";
    } else if ($destId === $userId) {
        $errores[] = "No puedes enviarte un mensaje a ti mismo.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
        $stmt->execute([$destId]);
        if ($stmt->rowCount() === 0) {
            $errores[] = "El usuario seleccionado no existe.";
        } else {
            $cifrado = cifrar_aes($texto);
            $stmt = $pdo->prepare(
                "INSERT INTO mensajes (remitente_id, destinatario_id, mensaje_cifrado, enviado_en) VALUES (?, ?, ?, NOW())"
            );
            $stmt->execute([$userId, $destId, $cifrado]);
            registrar_evento($userId, 'mensaje_enviado', "a $destId");

            // SET FLASH (variable de sesión para mostrar éxito solo una vez)
            $_SESSION['msg_flash'] = "Mensaje enviado correctamente.";
            header("Location: mensajes.php");
            exit;
        }
    }
}

// === Generar token CSRF tras POST ===
$token = crear_csrf_token($formId);

// === Cargar mensajes recibidos ===
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM mensajes WHERE destinatario_id = ?");
$totalStmt->execute([$userId]);
$totalCount = (int)$totalStmt->fetchColumn();
$totalPages = (int)ceil($totalCount / $limit);

$sql = <<<SQL
SELECT m.mensaje_cifrado, m.enviado_en, u.nombre AS remitente
FROM mensajes m
JOIN usuarios u ON u.id = m.remitente_id
WHERE m.destinatario_id = ?
ORDER BY m.enviado_en DESC
LIMIT ? OFFSET ?
SQL;
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId, $limit, $offset]);
$mensajes = $stmt->fetchAll() ?: [];

// Leer y limpiar el flash
$exito = '';
if (!empty($_SESSION['msg_flash'])) {
    $exito = $_SESSION['msg_flash'];
    unset($_SESSION['msg_flash']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mensajería Privada</title>
  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="css/autocomplete.css">
</head>
<body class="msg-bg">
  <?php include 'includes/nav.php'; ?>
  <main class="msg-main">
    <section class="msg-panel">
      <h2><img src="img/utc_logo.png" class="msg-logo"> Mensajería Privada</h2>
      <!-- Enviar mensaje -->
      <?php if ($exito): ?>
        <div class="alert success"><?= htmlspecialchars($exito) ?></div>
      <?php endif; ?>
      <?php foreach ($errores as $e): ?>
        <div class="alert error"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST" autocomplete="off" id="msgForm" class="msg-form">
        <div class="msg-form-to">
          <input type="text" id="destinatario" name="destinatario" placeholder="Nombre o correo del destinatario..." required autocomplete="off">
          <input type="hidden" id="destinatario_id" name="destinatario_id">
          <div id="suggestions" class="autocomplete-suggestions"></div>
        </div>
        <div class="msg-form-body">
          <textarea name="mensaje" placeholder="Escribe tu mensaje..." maxlength="500" required></textarea>
        </div>
        <input type="hidden" name="csrf_token" value="<?= $token ?>">
        <div class="msg-form-actions">
          <button type="submit" class="btn-green">Enviar</button>
        </div>
      </form>

      <h3 class="msg-section-title">Bandeja de Entrada</h3>
      <div class="msg-feed">
        <?php if (!$mensajes): ?>
          <div class="msg-empty">No tienes mensajes privados.</div>
        <?php endif; ?>
        <?php foreach ($mensajes as $m): ?>
          <div class="msg-item">
            <div class="msg-avatar"><?= mb_substr($m['remitente'],0,1) ?></div>
            <div class="msg-bubble">
              <header>
                <span class="msg-from"><?= htmlspecialchars($m['remitente']) ?></span>
                <span class="msg-date"><?= date('d M Y H:i', strtotime($m['enviado_en'])) ?></span>
              </header>
              <div class="msg-content"><?= nl2br(htmlspecialchars(descifrar_aes($m['mensaje_cifrado']))) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if ($totalPages > 1): ?>
        <nav class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $page): ?>
              <strong><?= $i ?></strong>
            <?php else: ?>
              <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    </section>
  </main>
  <script src="js/autocomplete.js"></script>
</body>
</html>
