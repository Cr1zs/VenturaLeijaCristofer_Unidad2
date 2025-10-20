<?php
ob_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/csrf.php';
require_once 'includes/log.php';
require_once 'includes/funciones.php';
iniciar_sesion_segura();
if (isset($_SESSION['user_id'])) {
    header("Location: publicaciones.php");
    exit;
}
$formId = 'registro_form';
$errores = [];
$old     = ['nombre'=>'','correo'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //if (!verificar_csrf_token($formId, $_POST['csrf_token'] ?? '')) {
   //     die("CSRF inválido");
   // }
    $captcha = $_POST['g-recaptcha-response'] ?? '';
    if (empty($captcha) || !verifyCaptcha($captcha)) {
        $errores[] = "Por favor, completa el CAPTCHA correctamente.";
    }
    $old['nombre'] = trim($_POST['nombre']   ?? '');
    $old['correo'] = trim($_POST['correo']   ?? '');
    $password      = $_POST['password']      ?? '';

    $nombre = sanitizar_texto($old['nombre']);
    $correo = filter_var($old['correo'], FILTER_VALIDATE_EMAIL);
    if (!$nombre || !$correo || !validar_contraseña_segura($password)) {
        $errores[] = "Todos los campos son obligatorios y la contraseña debe tener 8+ caracteres, mayúsculas, números y símbolos.";
    }
    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$old['correo']]);
        if ($stmt->rowCount() > 0) {
            $errores[] = "Este correo ya está registrado.";
        }
    }
    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            INSERT INTO usuarios (nombre, correo, password, rol)
            VALUES (?, ?, ?, 'usuario')
        ");
        $stmt->execute([$nombre, $old['correo'], $hash]);
        registrar_evento($pdo->lastInsertId(), 'registro');
        header("Location: index.php?registro=exitoso");
        exit;
    }
}
$token = crear_csrf_token($formId);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro | Red Social UTC</title>
  <meta name="viewport" content="width=480, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
  <link rel="stylesheet" href="css/estilos.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="login-bg">
  <div class="login-hero-bg"></div>
  <main class="login-main">
    <div class="login-card">
      <div class="login-image-col">
        <img src="img/estudiantes_login.webp" alt="UTC estudiantes" class="login-img">
      </div>
      <div class="login-form-col">
        <div class="login-logo-row">
          <img src="img/utc_logo.png" alt="UTC Logo" class="login-logo">
          <div class="login-title">
            <b>Red Social UTC</b>
            <div class="login-subtitle">Registro de usuario</div>
          </div>
        </div>
        <?php foreach ($errores as $e): ?>
          <p class="error"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
        <form method="POST" novalidate>
          <div class="form-group">
            <input
              type="text"
              name="nombre"
              class="login-input"
              placeholder="Nombre completo"
              value="<?= htmlspecialchars($old['nombre']) ?>"
              required
              autocomplete="name"
            >
          </div>
          <div class="form-group">
            <input
              type="email"
              name="correo"
              class="login-input"
              placeholder="Correo universitario"
              value="<?= htmlspecialchars($old['correo']) ?>"
              required
              autocomplete="email"
            >
          </div>
          <div class="form-group">
            <input
              type="password"
              name="password"
              class="login-input"
              placeholder="Contraseña segura"
              required
              autocomplete="new-password"
            >
          </div>
          <div class="form-group recaptcha-row">
            <div class="g-recaptcha"
                 data-sitekey="<?= htmlspecialchars(getenv('RECAPTCHA_SITE_KEY')) ?>">
            </div>
          </div>
          <input type="hidden" name="csrf_token" value="<?= $token ?>">
          <div class="form-group">
            <button type="submit" class="login-btn">Registrarse</button>
          </div>
        </form>
        <div class="login-links">
          <a href="index.php">¿Ya tienes cuenta? Inicia sesión</a>
        </div>
      </div>
    </div>
    <footer class="login-footer">
      Universidad Tecnológica de Coahuila © 2025
    </footer>
  </main>
</body>
</html>
