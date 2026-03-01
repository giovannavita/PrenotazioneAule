<?php
session_start();
require_once __DIR__ . '/config.php';

$logged = isset($_SESSION['user_email']);
$userName  = $_SESSION['user_name']  ?? 'Docente';
$userEmail = $_SESSION['user_email'] ?? '';
$role      = $_SESSION['role']       ?? 'DOCENTE';
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <title>Prenotazione Aule - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Stessa grafica del login -->
  <link rel="stylesheet" href="assets/style.css?v=1">
</head>

<body>
  <main class="page">
    <section class="app-card">

      <header class="app-header">
        <div class="mark" aria-hidden="true"></div>
        <div class="app-header-text">
          <h1>Prenotazione Aule</h1>
          <p class="subtitle">IIS Cannizzaro · Verifica disponibilità e prenota aule/laboratori.</p>
        </div>

        <?php if ($logged): ?>
          <div class="user-badge">
            <div class="avatar">
              <?php
                $initial = mb_substr(trim($userName), 0, 1, 'UTF-8');
                echo htmlspecialchars(mb_strtoupper($initial, 'UTF-8'));
              ?>
            </div>
            <div class="user-meta">
              <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
              <div class="user-sub"><?php echo htmlspecialchars($userEmail); ?> · <?php echo htmlspecialchars($role); ?></div>
            </div>
          </div>
        <?php endif; ?>
      </header>

      <div class="app-body">

        <?php if (!$logged): ?>
          <div class="notice">
            <h3>Accesso</h3>
            <p>Per continuare devi autenticarti con l’account istituzionale.</p>
            <p class="muted">
              Accesso consentito solo a <b>@<?php echo htmlspecialchars(ALLOWED_DOMAIN); ?></b>
            </p>
          </div>

          <div class="actions center">
            <a class="btn primary" href="login.php">Accedi con Google</a>
          </div>

        <?php else: ?>
          <div class="grid">
            <section class="card">
              <div class="card-head">
                <h3>Azioni rapide</h3>
              </div>
              <div class="card-body">
                <ul class="quick-list">
                  <li><a class="linkrow" href="prenota.php">Nuova prenotazione <span>crea</span></a></li>
                  <li><a class="linkrow" href="mie_prenotazioni.php">Le mie prenotazioni <span>consulta</span></a></li>
                </ul>

                <div class="actions">
                  <a class="btn primary" href="prenota.php">+ Prenota</a>
                  <a class="btn" href="logout.php">Logout</a>
                </div>
              </div>
            </section>

            <section class="card">
              <div class="card-head">
                <h3>Info</h3>
              </div>
              <div class="card-body">
                <p class="muted" style="margin-top:0;">
                  Qui puoi inserire avvisi rapidi (es. aula magna occupata, laboratorio in manutenzione, ecc.).
                </p>
                <div class="helper left">
                  <span class="pill">Orario standard</span>
                  <span class="pill">Disponibilità</span>
                  <span class="pill">Sovrapposizioni</span>
                </div>
              </div>
            </section>
          </div>
        <?php endif; ?>

      </div>

      <footer class="app-footer">
        <span>© <?php echo date('Y'); ?> – IIS Cannizzaro</span>
      </footer>

    </section>
  </main>
</body>
</html>