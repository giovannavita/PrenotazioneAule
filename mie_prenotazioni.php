<?php
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/DB.php';

$utente = $_SESSION['user_email'] ?? '';
$errors = [];
$success = false;

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel_id = intval($_POST['cancel_id']);
    $stmt = $pdo->prepare("DELETE FROM prenotazioni WHERE id = ? AND utenteLoggato = ?");
    $stmt->execute([$cancel_id, $utente]);
    $success = true;
}

// Fetch user's bookings
$stmt = $pdo->prepare("SELECT p.id, p.data_prenotazione, p.motivo_prenotazione, p.timestamp_creazione, a.nome_aula, a.piano, a.tipo, s.descrizione_slot, s.ora_inizio, s.ora_fine, c.nomeClasse FROM prenotazioni p JOIN aule a ON p.id_aula = a.id JOIN slot s ON p.id_slot = s.id JOIN classi_alunni c ON p.id_classe = c.id WHERE p.utenteLoggato = ? ORDER BY p.data_prenotazione DESC, s.ora_inizio DESC");
$stmt->execute([$utente]);
$prenotazioni = $stmt->fetchAll();
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Le mie prenotazioni - Prenotazione Aule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css?v=1">
</head>
<body>
<main class="page">
    <section class="app-card">
        <header class="app-header">
            <div class="mark" aria-hidden="true"></div>
            <div class="app-header-text">
                <h1>Le mie prenotazioni</h1>
                <p class="subtitle">Visualizza e cancella le tue prenotazioni.</p>
            </div>
        </header>
        <div class="app-body">
            <?php if ($success): ?>
                <div class="notice success">Prenotazione cancellata con successo.</div>
            <?php endif; ?>
            <?php if (!$prenotazioni): ?>
                <div class="notice">Nessuna prenotazione trovata.</div>
            <?php else: ?>
                <div class="bookings-list">
                    <?php foreach ($prenotazioni as $p): ?>
                        <div class="booking-card">
                            <div class="booking-header">
                                <?= htmlspecialchars($p['nome_aula']) ?><?= $p['piano'] !== null ? ' (Piano ' . $p['piano'] . ')' : '' ?><?= $p['tipo'] ? ' - ' . htmlspecialchars($p['tipo']) : '' ?>
                            </div>
                            <div class="booking-meta" style="font-size: 16px; color: black;">
                                <span>Per il: <?= date('d/m/Y', strtotime($p['data_prenotazione'])) ?></span> ·
                                <span><?= substr($p['ora_inizio'],0,5) ?>-<?= substr($p['ora_fine'],0,5) ?></span> ·
                                <span>Classe: <?= htmlspecialchars($p['nomeClasse']) ?></span>
                            </div>
                            <?php if ($p['motivo_prenotazione']): ?>
                                <div class="booking-meta">Motivo: <?= htmlspecialchars($p['motivo_prenotazione']) ?></div>
                            <?php endif; ?>
                            <div class="booking-meta">Prenotazione effettuata il <?= date('d/m/y', strtotime($p['timestamp_creazione'])) ?></div>
                            <div class="booking-actions">
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="cancel_id" value="<?= $p['id'] ?>">
                                    <button class="btn danger" type="submit" onclick="return confirm('Vuoi cancellare questa prenotazione?');">Cancella</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="actions center">
                <a class="btn" href="home.php">Torna alla Home</a>
            </div>
        </div>
        <footer class="app-footer">
            <span>© <?= date('Y') ?> – IIS Cannizzaro</span>
        </footer>
    </section>
</main>
</body>
</html>
