<?php
ob_start();

// 1. INCLUSIONES MÍNIMAS DE CONFIGURACIÓN Y SESIÓN
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php'; // Define iniciar_sesion_segura()

// 2. INICIAR LA SESIÓN DE FORMA SEGURA LO ANTES POSIBLE
iniciar_sesion_segura();

// 3. INCLUIR LIBRERÍAS QUE DEPENDEN DE LA SESIÓN (como CSRF)
require_once 'includes/csrf.php';
require_once 'includes/log.php';

// CÓDIGO DE REDIRECCIÓN Y CONTROL DE INTENTOS
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['rol'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: publicaciones.php");
    }
    exit;
}
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts']  = 0;
    $_SESSION['first_attempt_time'] = time();
}
if ($_SESSION['login_attempts'] >= 5 
    && time() - $_SESSION['first_attempt_time'] < 600
) {
    die("Demasiados intentos. Vuelve a intentarlo más tarde.");
}
if (time() - $_SESSION['first_attempt_time'] >= 600) {
    $_SESSION['login_attempts']   = 0;
    $_SESSION['first_attempt_time'] = time();
}

$formId = 'login_form';
$error = '';
$correo = '';

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // if (!verificar_csrf_token($formId, $_POST['csrf_token'] ?? '')) {
   // die("CSRF inválido");
  // }
    $captcha = $_POST['g-recaptcha-response'] ?? '';
    if (empty($captcha) || !verifyCaptcha($captcha)) {
        $error = "Por favor completa el CAPTCHA correctamente.";
    } else {
        $correo  = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        if (filter_var($correo, FILTER_VALIDATE_EMAIL) && $password !== '') {
            $stmt = $pdo->prepare("SELECT id, password, rol FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['login_attempts'] = 0;
                registrar_evento($user['id'], 'login_success');
                
                // MANTENEMOS session_regenerate_id(true)
                session_regenerate_id(true); 
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['rol']  = $user['rol'];
                if ($user['rol'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: publicaciones.php");
                }
                exit;
            }
        }
        $_SESSION['login_attempts']++;
        $error = $error ?: "Correo o contraseña incorrectos.";
    }
}

$token = crear_csrf_token($formId);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión | Red Social UTC</title>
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
            <div class="login-subtitle">Iniciar sesión</div>
          </div>
        </div>
        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST" novalidate>
          <div class="form-group">
            <input 
              type="email" 
              name="correo"
              class="login-input"
              placeholder="Correo universitario"
              value="<?= htmlspecialchars($correo) ?>"
              required
              autocomplete="username"
            >
          </div>
          <div class="form-group">
            <input 
              type="password" 
              name="password"
              class="login-input"
              placeholder="Contraseña"
              required
              autocomplete="current-password"
            >
          </div>
          <div class="form-group recaptcha-row">
            <div class="g-recaptcha"
                data-sitekey="<?= htmlspecialchars(getenv('RECAPTCHA_SITE_KEY')) ?>">
            </div>
          </div>
          <input type="hidden" name="csrf_token" value="<?= $token ?>">
          <div class="form-group">
            <button type="submit" class="login-btn">Entrar</button>
          </div>
        </form>
        <div class="login-links">
          <a href="registro.php">¿No tienes cuenta? Regístrate</a>
        </div>
      </div>
    </div>
    <footer class="login-footer">
      Universidad Tecnológica de Coahuila © 2025
    </footer>
  </main>
</body>
</html>
