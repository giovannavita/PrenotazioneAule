<?php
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

  <!-- CSS esterno -->
  <link rel="stylesheet" href="assets/style.css?v=1">

  <!-- Google Identity Services -->
  <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>

<body>
  <main class="page">
    <section class="login-card">
     <header class="login-header">
  <div class="header-row">
    <div class="mark" aria-hidden="true"></div>

    <div class="header-text">
      <h1>Portale Spazi Didattici</h1>
    
    </div>
  </div>
</header>

      <div class="login-body">
        <div class="info">
          <p>
            Usa l’account <b>@<?php echo htmlspecialchars(ALLOWED_DOMAIN); ?></b>.
          </p>
         <!-- <small>
            Se non riesci ad accedere, controlla di aver selezionato l’account corretto.
          </small>-->
        </div>

        <div id="g_id_onload"
             data-client_id="<?php echo htmlspecialchars(GOOGLE_CLIENT_ID); ?>"
             data-login_uri="<?php echo htmlspecialchars(GOOGLE_CALLBACK_URL); ?>"
             data-auto_prompt="false">
        </div>

        <div class="google-btn-wrap">
          <div class="g_id_signin"
               data-type="standard"
               data-size="large"
               data-theme="outline"
               data-text="signin_with"
               data-shape="pill"
               data-logo_alignment="left">
          </div>
        </div>

        <div class="helper">
          <span class="pill">Sicuro</span>
          <span class="pill">Veloce</span>
        </div>
      </div>

      <footer class="login-footer">
        <span>© <?php echo date('Y'); ?> – I.I.S. Cannizzaro</span>
      </footer>
    </section>
  </main>
</body>
</html>