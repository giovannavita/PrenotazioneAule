
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_email'])) {
  header("Location: home.php");
  exit;
}
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <title>Login - Prenotazione Aule</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>
  <h2>Prenotazione Aule - Cannizzaro</h2>
  <p>Accedi con account istituzionale <b>@<?php echo htmlspecialchars(ALLOWED_DOMAIN); ?></b></p>

  <div id="g_id_onload"
       data-client_id="<?php echo htmlspecialchars(GOOGLE_CLIENT_ID); ?>"
       data-login_uri="<?php echo htmlspecialchars(GOOGLE_CALLBACK_URL); ?>"
       data-auto_prompt="false">
  </div>

  <div class="g_id_signin"
       data-type="standard"
       data-size="large"
       data-theme="outline"
       data-text="signin_with"
       data-shape="rectangular">
  </div>

  
  
</body>
</html>