<?php
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/DB.php';

// Fetch aule
$aule = $pdo->query("SELECT id, nome_aula, piano, tipo FROM aule WHERE stato = 1 ORDER BY nome_aula")->fetchAll();
// Fetch classi
$classi = $pdo->query("SELECT id, nomeClasse FROM classi_alunni ORDER BY nomeClasse")->fetchAll();
// Fetch slot orari
$slot = $pdo->query("SELECT id, ora_inizio, ora_fine FROM slot ORDER BY ora_inizio")->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_aula = $_POST['id_aula'] ?? '';
    $id_classe = $_POST['id_classe'] ?? '';
    $data_prenotazione = $_POST['data_prenotazione'] ?? '';
    $slot_orario = $_POST['slot_orario'] ?? '';
    $motivo = trim($_POST['motivo'] ?? '');
    $utente = $_SESSION['user_email'] ?? '';

    // Validate
    if (!$id_aula || !$id_classe || !$data_prenotazione || !$slot_orario) {
        $errors[] = 'Tutti i campi sono obbligatori.';
    }

    // Check for overlap
    if (!$errors) {
        $stmt = $pdo->prepare("SELECT utenteLoggato FROM prenotazioni WHERE id_aula = ? AND data_prenotazione = ? AND id_slot = ?");
        $stmt->execute([$id_aula, $data_prenotazione, $slot_orario]);
        $bookedBy = $stmt->fetchColumn();
        if ($bookedBy) {
            if ($bookedBy === $utente) {
                $errors[] = 'Hai già prenotato quest\'aula in questo slot orario.';
            } else {
                $errors[] = 'L\'aula risulta già prenotata in questo slot orario.';
            }
        }
    }

    // Insert booking
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO prenotazioni (id_aula, id_slot, id_classe, utenteLoggato, data_prenotazione, motivo_prenotazione, timestamp_creazione) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$id_aula, $slot_orario, $id_classe, $utente, $data_prenotazione, $motivo]);
        $success = true;
    }
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Nuova Prenotazione - Prenotazione Aule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css?v=1">
</head>
<body>
<main class="page">
    <section class="app-card">
        <header class="app-header">
            <div class="mark" aria-hidden="true"></div>
            <div class="app-header-text">
                <h1>Nuova Prenotazione</h1>
                <p class="subtitle">Compila il modulo per prenotare un'aula.</p>
            </div>
        </header>
        <div class="app-body">
            <?php if ($success): ?>
                <div class="notice success">Prenotazione effettuata con successo!</div>
                <div class="actions center"><a class="btn primary" href="home.php">Torna alla Home</a></div>
            <?php else: ?>
                <?php if ($errors): ?>
                    <div class="notice error" style="margin-bottom: 20px;">
                        <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
                    </div>
                <?php endif; ?>
                <form method="post" class="form-grid" autocomplete="off">
                    <div class="form-row">
                        <label for="id_aula">Aula</label>
                        <select name="id_aula" id="id_aula" required>
                            <option value="">Seleziona aula</option>
                            <?php foreach ($aule as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= (isset($_POST['id_aula']) && $_POST['id_aula'] == $a['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['nome_aula']) ?>
                                    <?php if ($a['piano'] !== null): ?>
                                        (Piano <?= $a['piano'] ?>)
                                    <?php endif; ?>
                                    <?php if ($a['tipo']): ?>
                                        - <?= htmlspecialchars($a['tipo']) ?>
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="id_classe">Classe</label>
                        <select name="id_classe" id="id_classe" required>
                            <option value="">Seleziona classe</option>
                            <?php foreach ($classi as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (isset($_POST['id_classe']) && $_POST['id_classe'] == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nomeClasse']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="data_prenotazione">Data</label>
                        <input type="date" name="data_prenotazione" id="data_prenotazione" value="<?= isset($_POST['data_prenotazione']) ? $_POST['data_prenotazione'] : '' ?>" required>
                    </div>
                    <div class="form-row">
                        <label for="slot_orario">Slot orario</label>
                        <select name="slot_orario" id="slot_orario" required>
                            <?php foreach ($slot as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= (isset($_POST['slot_orario']) && $_POST['slot_orario'] == $s['id']) ? 'selected' : '' ?>>
                                    <?= substr($s['ora_inizio'], 0, 5) ?> - <?= substr($s['ora_fine'], 0, 5) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="motivo">Motivo (opzionale)</label>
                        <input type="text" name="motivo" id="motivo" maxlength="255" value="<?= isset($_POST['motivo']) ? htmlspecialchars($_POST['motivo']) : '' ?>">
                    </div>
                    <div class="actions center">
                        <button class="btn primary" type="submit">Prenota</button>
                        <a class="btn" href="home.php">Annulla</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        <footer class="app-footer">
            <span>© <?= date('Y') ?> – IIS Cannizzaro</span>
        </footer>
    </section>
</main>
</body>
</html>
