<?php
// admin.php — Gestión de usuarios con CSRF y protección extra para admins

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/csrf.php';
require_once 'includes/log.php';

iniciar_sesion_segura();
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['rol']) ||
    $_SESSION['rol'] !== 'admin'
) {
    header("Location: index.php");
    exit;
}

// CSRF form ID
$formId = 'admin_delete_user';
$exito   = '';
$errores = [];

// Procesar eliminación de usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_usuario'])) {
    if (!verificar_csrf_token($formId, $_POST['csrf_token'] ?? '')) {
        die("CSRF inválido al eliminar usuario.");
    }
    $uid = intval($_POST['eliminar_usuario']);

    // No puedes eliminarte a ti mismo
    if ($uid === (int)$_SESSION['user_id']) {
        $errores[] = "No puedes eliminar tu propia cuenta.";
    } else {
        // Consulta al usuario a eliminar
        $stmt = $pdo->prepare("SELECT nombre, rol FROM usuarios WHERE id = ?");
        $stmt->execute([$uid]);
        $uinfo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$uinfo) {
            $errores[] = "Usuario no encontrado.";
        } elseif ($uinfo['rol'] === 'admin') {
            // Doble confirmación para admin
            $nombre_confirm = trim($_POST['nombre_confirm'] ?? '');
            if ($nombre_confirm !== $uinfo['nombre']) {
                $errores[] = "Para eliminar una cuenta administrador debes escribir correctamente el nombre completo del usuario.";
            } else {
                // OK, eliminar admin
                $del = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                $del->execute([$uid]);
                registrar_evento($_SESSION['user_id'], 'admin_eliminado', "uid $uid");
                $exito = "Administrador eliminado correctamente.";
            }
        } else {
            // Eliminar usuario normal
            $del = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $del->execute([$uid]);
            registrar_evento($_SESSION['user_id'], 'usuario_eliminado', "uid $uid");
            $exito = "Usuario eliminado correctamente.";
        }
    }
}

// Generar nuevo token CSRF después de POST
$token = crear_csrf_token($formId);

// Cargar lista de usuarios
$stmt = $pdo->query("SELECT id, nombre, correo, rol FROM usuarios ORDER BY id ASC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="admin-bg">
  <?php include 'includes/nav.php'; ?>
  <main class="admin-main">
    <section class="admin-panel">
      <h2><img src="img/utc_logo.png" class="admin-logo"> Administración de Usuarios</h2>

      <?php if ($exito): ?>
        <div class="alert success"><?= htmlspecialchars($exito) ?></div>
      <?php endif; ?>
      <?php foreach ($errores as $e): ?>
        <div class="alert error"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Correo</th>
              <th>Rol</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td>
                  <span class="admin-avatar"><?= mb_substr($u['nombre'], 0, 1) ?></span>
                  <?= htmlspecialchars($u['nombre']) ?>
                </td>
                <td><?= htmlspecialchars($u['correo']) ?></td>
                <td>
                  <span class="admin-role <?= $u['rol']=='admin' ? 'role-admin':'role-user' ?>">
                    <?= htmlspecialchars($u['rol']) ?>
                  </span>
                </td>
                <td>
                  <?php if ($u['id'] === (int)$_SESSION['user_id']): ?>
                    <span class="admin-self">Tu cuenta</span>
                  <?php elseif ($u['rol'] === 'admin'): ?>
                    <!-- Formulario con doble confirmación para admins -->
                    <form method="POST" class="admin-delete-form">
                      <input type="hidden" name="csrf_token" value="<?= $token ?>">
                      <input type="hidden" name="eliminar_usuario" value="<?= $u['id'] ?>">
                      <input type="text" name="nombre_confirm" placeholder="Escribe el nombre exacto" class="admin-confirm-input" required autocomplete="off">
                      <button type="submit" class="btn-red" title="Eliminar admin">
                        🗑️ Eliminar admin
                      </button>
                      <div class="admin-confirm-label">
                        Para eliminar, escribe: <b><?= htmlspecialchars($u['nombre']) ?></b>
                      </div>
                    </form>
                  <?php else: ?>
                    <!-- Usuario normal: confirm dialog en JS -->
                    <form method="POST" class="admin-delete-form" onsubmit="return confirm('¿Eliminar usuario <?= $u['nombre'] ?> (<?= $u['correo'] ?>)?');">
                      <input type="hidden" name="csrf_token" value="<?= $token ?>">
                      <button type="submit" name="eliminar_usuario" value="<?= $u['id'] ?>" class="btn-red" title="Eliminar usuario">
                        🗑️ Eliminar
                      </button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="admin-links">
        <a href="perfil.php" class="btn-back">← Volver al perfil</a>
      </div>
    </section>
  </main>
</body>
</html>
