<?php
// publicaciones.php — Publicaciones: paginación, borrado por admin o autor y aviso al autor

ini_set('display_errors', 0);
error_reporting(E_ALL);
set_exception_handler(function($e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Error interno. Por favor, inténtalo más tarde.";
    exit;
});

require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/csrf.php';
require_once 'includes/log.php';
require_once 'includes/aes.php';
require_once 'includes/funciones.php';

iniciar_sesion_segura();
verificar_sesion();

define('UPLOAD_DIR', 'C:/red-social-uploads/publicaciones');
define('UPLOAD_URL_PATH', 'serve_image.php?type=pub&id=');

$errores = [];
$exito   = '';

// Paginación
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

// CSRF form IDs
$postFormId   = 'publicaciones_form';
$deleteFormId = 'delete_pub_form';

// ======= 1) Eliminar publicación (admin o autor) =======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_pub'])) {
    if (!verificar_csrf_token($deleteFormId, $_POST['csrf_token_delete'] ?? '')) {
        die("CSRF inválido al eliminar publicación.");
    }
    $pid = intval($_POST['delete_pub']);
    $info = $pdo->prepare("SELECT usuario_id, contenido, creado_en FROM publicaciones WHERE id = ?");
    $info->execute([$pid]);
    if ($row = $info->fetch(PDO::FETCH_ASSOC)) {
        $autorId = $row['usuario_id'];
        $texto   = mb_strimwidth($row['contenido'], 0, 50, '…');
        $fecha   = $row['creado_en'];
        if ($_SESSION['rol'] === 'admin' || $_SESSION['user_id'] == $autorId) {
            $del = $pdo->prepare("DELETE FROM publicaciones WHERE id = ?");
            $del->execute([$pid]);
            registrar_evento($_SESSION['user_id'], 'publicacion_eliminada', "Texto: $texto | Fecha: $fecha");
            if ($_SESSION['rol'] === 'admin' && $_SESSION['user_id'] != $autorId) {
                $adminUser = $pdo->prepare("SELECT id FROM usuarios WHERE rol = 'admin' AND nombre = 'administrador' LIMIT 1");
                $adminUser->execute();
                $adminId = $adminUser->fetchColumn();
                if (!$adminId) $adminId = $_SESSION['user_id'];
                $mensaje = "Publicación \"$texto\" ($fecha) fue eliminada por restringir las normas de la página.";
                $cifrado = cifrar_aes($mensaje);
                $msgStmt = $pdo->prepare("INSERT INTO mensajes (remitente_id, destinatario_id, mensaje_cifrado, enviado_en) VALUES (?, ?, ?, NOW())");
                $msgStmt->execute([$adminId, $autorId, $cifrado]);
                registrar_evento($adminId, 'mensaje_enviado', "a $autorId");
            }
            $exito = "Publicación eliminada correctamente.";
        } else {
            $errores[] = "No tienes permisos para eliminar esta publicación.";
        }
    } else {
        $errores[] = "No se encontró la publicación.";
    }
}

// ======= 2) Nueva publicación =======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_pub'])) {
    if (!verificar_csrf_token($postFormId, $_POST['csrf_token'] ?? '')) {
        die("CSRF inválido al crear publicación.");
    }
    $contenido = trim(sanitizar_texto($_POST['contenido'] ?? ''));
    $filename = null;
    if (!empty($_FILES['imagen']['name'])) {
        $val = validar_imagen($_FILES['imagen']);
        if ($val === true) {
            if (empty($contenido)) {
                $errores[] = "Al subir una imagen, debes proporcionar una descripción breve.";
            }
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }
            $ext      = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('pub_', true) . ".$ext";
            $destino  = UPLOAD_DIR . '/' . $filename;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                $errores[] = "Error subiendo la imagen.";
                $filename = null;
            }
        } else {
            $errores[] = $val . " Formatos permitidos: JPEG, PNG, GIF.";
        }
    }
    if (empty($contenido) && !$filename) {
        $errores[] = "Debes escribir contenido o subir una imagen.";
    }
    if (empty($errores)) {
        $ins = $pdo->prepare("INSERT INTO publicaciones (usuario_id, contenido, imagen, creado_en) VALUES (?, ?, ?, NOW())");
        $ins->execute([$_SESSION['user_id'], $contenido, $filename]);
        registrar_evento($_SESSION['user_id'], 'publicacion_creada', $filename ? 'con imagen' : 'solo texto');
        header("Location: publicaciones.php?page=$page"); exit;
    }
}

// ======= 3) Tokens CSRF =======
$tokenPost   = crear_csrf_token($postFormId);
$tokenDelete = crear_csrf_token($deleteFormId);

// ======= 4) Cargar publicaciones =======
$total = $pdo->query("SELECT COUNT(*) FROM publicaciones")->fetchColumn();
$totalPages = ceil($total / $limit);
$stmt = $pdo->prepare(
    "SELECT p.id, p.usuario_id, p.contenido, p.imagen, p.creado_en, u.nombre AS autor 
     FROM publicaciones p JOIN usuarios u ON p.usuario_id = u.id 
     ORDER BY p.creado_en DESC 
     LIMIT ? OFFSET ?"
);
$stmt->execute([$limit, $offset]);
$publicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Publicaciones</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="feed-bg">
  <?php include 'includes/nav.php'; ?>
  <main class="feed-main">
    <section class="feed-col">
      <div class="feed-title-row">
        <h2><img src="img/utc_logo.png" class="feed-logo"> Feed de publicaciones</h2>
      </div>

      <!-- Formulario nueva publicación -->
      <form method="POST" enctype="multipart/form-data" class="post-form">
        <div class="post-form-row">
          <textarea name="contenido" class="post-input" placeholder="¿Qué estás pensando?" maxlength="500"><?= htmlspecialchars($_POST['contenido'] ?? '') ?></textarea>
        </div>
        <div class="post-form-actions">
          <label class="file-label">
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/gif">
            <span>📷 Imagen</span>
          </label>
          <input type="hidden" name="csrf_token" value="<?= $tokenPost ?>">
          <button type="submit" class="btn-green">Publicar</button>
        </div>
      </form>

      <!-- Alertas -->
      <?php if ($exito): ?>
        <div class="alert success"><?= htmlspecialchars($exito) ?></div>
      <?php endif; ?>
      <?php foreach ($errores as $e): ?>
        <div class="alert error"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <!-- Feed -->
      <div class="feed-list">
      <?php foreach ($publicaciones as $pub): ?>
        <article class="post-card <?= $_SESSION['user_id']==$pub['usuario_id'] ? 'post-own' : '' ?>">
          <div class="post-row">
            <div class="post-avatar">
              <span class="avatar-circle"><?= mb_substr($pub['autor'], 0, 1) ?></span>
            </div>
            <div class="post-body">
              <header>
                <span class="post-author"><?= htmlspecialchars($pub['autor']) ?></span>
                <span class="post-time"><?= date('H:i', strtotime($pub['creado_en'])) ?></span>
              </header>
              <div class="post-bubble">
                <?php if ($pub['contenido']): ?>
                  <p><?= nl2br(htmlspecialchars($pub['contenido'])) ?></p>
                <?php endif; ?>
                <?php if ($pub['imagen']): ?>
                    <div class="post-image">
                      <img src="<?= UPLOAD_URL_PATH . $pub['id'] ?>" class="post-img" alt="Imagen publicación">
                    </div>
                <?php endif; ?>
              </div>
              <footer>
                <span class="post-date"><?= date('d M Y', strtotime($pub['creado_en'])) ?></span>
                <?php
                  $esPropia = $_SESSION['user_id'] == $pub['usuario_id'];
                  $esAdmin  = $_SESSION['rol'] === 'admin';
                  if ($esPropia || $esAdmin):
                ?>
                  <form method="POST" class="post-delete" onsubmit="return confirm('¿Eliminar esta publicación?')">
                    <input type="hidden" name="csrf_token_delete" value="<?= $tokenDelete ?>">
                    <button name="delete_pub" value="<?= $pub['id'] ?>" title="Eliminar publicación">🗑️</button>
                  </form>
                <?php endif; ?>
              </footer>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
      </div>

      <!-- Paginación -->
      <?php if ($totalPages > 1): ?>
        <nav class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $page): ?><strong><?= $i ?></strong>
            <?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    </section>
  </main>
</body>

</html>
