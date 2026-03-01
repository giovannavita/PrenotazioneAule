<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/config.php';

if (!isset($_POST['credential'])) {
  http_response_code(400);
  echo "Token mancante.";
  exit;
}

$id_token = $_POST['credential'];

// Verifica token via endpoint Google (niente Composer)
$verifyUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($id_token);
$resp = @file_get_contents($verifyUrl);

if ($resp === false) {
  http_response_code(500);
  echo "Errore verifica token (richiesta fallita).";
  exit;
}

$data = json_decode($resp, true);
if (!is_array($data)) {
  http_response_code(500);
  echo "Errore verifica token (risposta non valida).";
  exit;
}

// Controllo audience
if (!isset($data['aud']) || $data['aud'] !== GOOGLE_CLIENT_ID) {
  http_response_code(401);
  echo "Token non valido (audience errata).";
  exit;
}

$email = isset($data['email']) ? $data['email'] : '';
$name  = isset($data['name'])  ? $data['name']  : '';
$hd    = isset($data['hd'])    ? $data['hd']    : '';

// Controllo dominio (fallback su email)
$domainOk = false;
if ($hd === ALLOWED_DOMAIN) $domainOk = true;

if (!$domainOk && $email !== '') {
  $emailLower = strtolower($email);
  $suffix = '@' . strtolower(ALLOWED_DOMAIN);
  $domainOk = (substr($emailLower, -strlen($suffix)) === $suffix);
}

if (!$domainOk) {
  http_response_code(403);
  echo "Accesso consentito solo agli account del dominio: " . htmlspecialchars(ALLOWED_DOMAIN);
  exit;
}

// Sessione
$_SESSION['user_email'] = $email;
$_SESSION['user_name']  = $name;

// Ruolo admin (whitelist) - PHP 7 compatible
$_SESSION['role'] = 'DOCENTE';
if (defined('ADMIN_EMAILS') && is_array(ADMIN_EMAILS)) {
  if (in_array($email, ADMIN_EMAILS, true)) {
    $_SESSION['role'] = 'ADMIN';
  }
}
header("Location: home.php");
exit;