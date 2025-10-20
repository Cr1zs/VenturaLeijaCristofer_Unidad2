<?php
$env = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW);
if (!$env) {
    die('Error: no se pudo cargar .env');
}
foreach ($env as $key => $val) {
    if ($key === 'AES_KEY') {
        $val = preg_replace('/#.*/', '', $val);
        $val = trim($val);
    }
    putenv("$key=$val");
}

function verifyCaptcha(string $token): bool {
    $secret = getenv('RECAPTCHA_SECRET_KEY');
    $resp   = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify"
      . "?secret=" . urlencode($secret)
      . "&response=" . urlencode($token)
      . "&remoteip=" . ($_SERVER['REMOTE_ADDR'] ?? '')
    );
    $j = json_decode($resp, true);
    return !empty($j['success']);
}
