<?php
require_once __DIR__ . '/auth_guard.php';
require_once __DIR__ . '/DB.php';

// Fetch aule (rooms)
$aule = $pdo->query("SELECT id, nome_aula, piano, tipo FROM aule WHERE stato = 1 ORDER BY nome_aula")->fetchAll();
// Fetch classi (classes)
$classi = $pdo->query("SELECT id, nomeClasse FROM classi_alunni ORDER BY nomeClasse")->fetchAll();
// Fetch slot orari
$slot = $pdo->query("SELECT id, descrizione_slot, ora_inizio, ora_fine FROM slot WHERE stato = 1 ORDER BY ora_inizio")->fetchAll();

$today = date('Y-m-d');
$selected_day = $_GET['day'] ?? $today;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_day)) $selected_day = $today;
$selected_slot = $_GET['slot'] ?? ($slot[0]['id'] ?? '');

// Fetch bookings for selected day and slot
$booked = [];
if ($selected_slot && $selected_day) {
    $stmt = $pdo->prepare("SELECT id_aula, utenteLoggato FROM prenotazioni WHERE id_slot = ? AND data_prenotazione = ?");
    $stmt->execute([$selected_slot, $selected_day]);
    foreach ($stmt->fetchAll() as $row) {
        $booked[$row['id_aula']] = $row['utenteLoggato'];
    }
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_aula'])) {
    $id_aula = $_POST['id_aula'] ?? '';
    $id_classe = $_POST['id_classe'] ?? '';
    $data_prenotazione = $_POST['data_prenotazione'] ?? '';
    $slot_id = $_POST['slot_id'] ?? '';
    $motivo = trim($_POST['motivo'] ?? '');
    $utente = $_SESSION['user_email'] ?? '';

    // Validate
    if (!$id_aula || !$id_classe || !$data_prenotazione || !$slot_id) {
        $errors[] = 'Tutti i campi sono obbligatori.';
    }

    // Check for overlap
    if (!$errors) {
        $stmt = $pdo->prepare("SELECT utenteLoggato FROM prenotazioni WHERE id_aula = ? AND data_prenotazione = ? AND id_slot = ?");
        $stmt->execute([$id_aula, $data_prenotazione, $slot_id]);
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
        $stmt->execute([$id_aula, $slot_id, $id_classe, $utente, $data_prenotazione, $motivo]);
        $success = true;
        header("Location: prenota.php?day=$data_prenotazione&slot=$slot_id&success=1");
        exit;
    }
}

if (isset($_GET['success'])) {
    $success = true;
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Prenota per slot - Prenotazione Aule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css?v=1">
    <script>
    let selectedAula = null;
    function selectAula(aulaId) {
        document.querySelectorAll('.aula-card').forEach(card => {
            card.classList.remove('selected');
        });
        const card = document.getElementById('aula-' + aulaId);
        if (card && !card.classList.contains('booked')) {
            card.classList.add('selected');
            document.getElementById('id_aula').value = aulaId;
            document.getElementById('aula-form').scrollIntoView({behavior:'smooth', block:'center'});
        }
    }
    </script>
</head>
<body>
<main class="page">
    <section class="app-card">
        <header class="app-header">
            <div class="mark" aria-hidden="true"></div>
            <div class="app-header-text">
                <h1>Prenota per slot</h1>
                <p class="subtitle">Scegli giorno, slot orario e aula disponibile.</p>
            </div>
        </header>
        <div class="app-body">
            <?php if ($success): ?>
                <div class="notice success">Prenotazione effettuata con successo!</div>
            <?php elseif ($errors): ?>
                <div class="notice error" style="margin-bottom: 20px;">
                    <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
                </div>
            <?php endif; ?>

            <form method="get" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
                <div>
                    <label for="day">Giorno</label>
                    <input type="date" name="day" id="day" value="<?= htmlspecialchars($selected_day) ?>" onchange="this.form.submit()">
                </div>
                <div>
                    <label for="slot">Slot orario</label>
                    <select name="slot" id="slot" onchange="this.form.submit()">
                        <?php foreach ($slot as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selected_slot == $s['id'] ? 'selected' : '' ?>>
                                <?= substr($s['ora_inizio'], 0, 5) ?> - <?= substr($s['ora_fine'], 0, 5) ?>
                                <?php if ($s['descrizione_slot']): ?> - <?= htmlspecialchars($s['descrizione_slot']) ?><?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <div class="aula-cards">
                <?php foreach ($aule as $a):
                    $isBooked = isset($booked[$a['id']]);
                ?>
                <div class="aula-card<?= $isBooked ? ' booked' : '' ?>" id="aula-<?= $a['id'] ?>" tabindex="0" onclick="selectAula(<?= $a['id'] ?>)" aria-disabled="<?= $isBooked ? 'true' : 'false' ?>">
                    <div class="aula-title"><?= htmlspecialchars($a['nome_aula']) ?><?= $a['piano'] !== null ? ' (Piano ' . $a['piano'] . ')' : '' ?><?= $a['tipo'] ? ' - ' . htmlspecialchars($a['tipo']) : '' ?></div>
                    <div class="aula-status<?= $isBooked ? ' booked' : ' free' ?>">
                        <?= $isBooked ? 'Prenotata' : 'Disponibile' ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <form method="post" id="aula-form" class="aula-form">
                <input type="hidden" name="id_aula" id="id_aula" value="">
                <input type="hidden" name="data_prenotazione" value="<?= htmlspecialchars($selected_day) ?>">
                <input type="hidden" name="slot_id" value="<?= htmlspecialchars($selected_slot) ?>">
                <div class="form-row">
                    <label for="id_classe">Classe</label>
                    <select name="id_classe" id="id_classe" required>
                        <option value="">Seleziona classe</option>
                        <?php foreach ($classi as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nomeClasse']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label for="motivo">Motivo (opzionale)</label>
                    <input type="text" name="motivo" id="motivo" maxlength="255">
                </div>
                <div class="actions center">
                    <button class="btn primary" type="submit">Prenota aula selezionata</button>
                    <a class="btn" href="home.php">Annulla</a>
                </div>
            </form>
        </div>
        <footer class="app-footer">
            <span>© <?= date('Y') ?> – IIS Cannizzaro</span>
        </footer>
    </section>
</main>
</body>
</html>
