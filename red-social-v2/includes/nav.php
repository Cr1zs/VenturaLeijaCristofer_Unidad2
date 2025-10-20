<nav class="main-navbar">
  <ul>
    <li>
      <a href="publicaciones.php" class="<?= basename($_SERVER['PHP_SELF'])=='publicaciones.php'?'active':'' ?>">
        <!-- Casa/Home SVG -->
        <svg viewBox="0 0 24 24"><path d="M3 11L12 4l9 7v8a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-3h-4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        <span>Publicaciones</span>
      </a>
    </li>
    <li>
      <a href="mensajes.php" class="<?= basename($_SERVER['PHP_SELF'])=='mensajes.php'?'active':'' ?>">
        <!-- Mensaje/Chat SVG -->
        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        <span>Mensajes</span>
      </a>
    </li>
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
    <li>
      <a href="admin.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin.php'?'active':'' ?>">
        <!-- Engranaje/Admin SVG -->
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6 1.65 1.65 0 0 0 10 3.09V3a2 2 0 1 1 4 0v.09c.45.17.83.51 1 1a1.65 1.65 0 0 0 1.82.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06c-.28.28-.35.68-.33 1.08z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        <span>Admin</span>
      </a>
    </li>
    <?php endif; ?>
    <li>
      <a href="perfil.php" class="<?= basename($_SERVER['PHP_SELF'])=='perfil.php'?'active':'' ?>">
        <!-- Usuario/Perfil SVG -->
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M21 21c0-4-4-7-9-7s-9 3-9 7" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        <span>Perfil</span>
      </a>
    </li>
    <li>
      <a href="logout.php">
        <!-- Salir/Logout SVG -->
        <svg viewBox="0 0 24 24"><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/><path d="M4 4v16" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        <span>Salir</span>
      </a>
    </li>
  </ul>
</nav>
