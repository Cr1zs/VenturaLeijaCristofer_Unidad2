<?php
ob_start();
require_once 'includes/db.php';
require_once 'includes/session.php';
require 'vendor/autoload.php';
iniciar_sesion_segura();
verificar_sesion();

use OTPHP\TOTP;
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT otp_secret FROM usuarios WHERE id = ?");
$stmt->execute([$userId]);
$secret = $stmt->fetchColumn() ?: null;

if (!$secret) {
  $totp = TOTP::create();
  $secret = $totp->getSecret();
  $stmt = $pdo->prepare("UPDATE usuarios SET otp_secret = ? WHERE id = ?");
  $stmt->execute([$secret, $userId]);
} else {
  $totp = TOTP::create($secret);
}

$totp->setLabel('MiRedSocial:'.$userId);
$qrUri = $totp->getQrCodeUri();
?>
<h2>Configura tu 2FA</h2>
<img src="<?= $qrUri ?>" alt="Escanea este QR con GA">
<p>Tu código secreto: <?= htmlspecialchars($secret) ?></p>
<p><a href="perfil.php">Volver</a></p>
