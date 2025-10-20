<?php
// perfil.php — Ver y actualizar perfil con CSRF por formulario

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/csrf.php';
require_once 'includes/log.php';
require_once 'includes/funciones.php';

iniciar_sesion_segura();
verificar_sesion();

$userId  = $_SESSION['user_id'];
$errores = [];

// Identificador de formulario
$formId = 'perfil_form';

// Procesar actualización si viene POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Validar CSRF
    if (!verificar_csrf_token($formId, $_POST['csrf_token'] ?? '')) {
        die("CSRF inválido");
    }

    // 2) Sanitizar y validar campos
    $nombre = sanitizar_texto($_POST['nombre'] ?? '');
    $correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_VALIDATE_EMAIL);

    if (!$nombre || !$correo) {
        $errores[] = "El nombre y el correo son obligatorios y deben ser válidos.";
    } else {
        // 3) Verificar si el correo ya está en uso por otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND id <> ?");
        $stmt->execute([$correo, $userId]);
        if ($stmt->rowCount() > 0) {
            $errores[] = "Este correo ya está en uso.";
        }
    }

    // 4) Actualizar base de datos si no hay errores
    if (empty($errores)) {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
        $stmt->execute([$nombre, $correo, $userId]);
        registrar_evento($userId, 'perfil_actualizado');
        // Redirige después de éxito para evitar el reenvío del formulario
        header("Location: perfil.php?ok=1");
        exit;
    }
}

// Generar nuevo token CSRF **tras** procesar el POST
$token = crear_csrf_token($formId);

// Cargar datos actuales del usuario
$stmt = $pdo->prepare("SELECT nombre, correo FROM usuarios WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Perfil</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="perfil-bg">
  <?php include 'includes/nav.php'; ?>

  <main class="perfil-main">
    <section class="perfil-panel">
      <div class="perfil-title-row">
        <h2><img src="img/utc_logo.png" class="perfil-logo"> Mi Perfil</h2>
      </div>

      <?php if (!empty($_GET['ok'])): ?>
        <div class="alert success">Perfil actualizado correctamente.</div>
      <?php endif; ?>
      <?php foreach ($errores as $e): ?>
        <div class="alert error"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <form method="POST" class="perfil-form" autocomplete="off">
        <div class="perfil-field">
          <label for="nombre">Nombre completo</label>
          <input
            id="nombre"
            type="text"
            name="nombre"
            value="<?= htmlspecialchars($user['nombre'] ?? '') ?>"
            required
          >
        </div>
        <div class="perfil-field">
          <label for="correo">Correo electrónico</label>
          <input
            id="correo"
            type="email"
            name="correo"
            value="<?= htmlspecialchars($user['correo'] ?? '') ?>"
            required
          >
        </div>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
        <div class="perfil-actions">
          <button type="submit" class="btn-green">Actualizar Perfil</button>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
