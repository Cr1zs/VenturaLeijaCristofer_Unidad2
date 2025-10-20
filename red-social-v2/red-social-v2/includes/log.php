<?php
// includes/log.php — rota un archivo por día
function registrar_evento($user, $action, $desc = '') {
    $dir = __DIR__ . '/../logs';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $file = "$dir/" . date('Y-m-d') . '.log';
    $entry = sprintf(
        "[%s] UID:%d ACT:%s DESC:%s IP:%s\n",
        date('H:i:s'),
        $user,
        $action,
        $desc,
        $_SERVER['REMOTE_ADDR'] ?? 'unk'
    );
    file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);
}
?>
