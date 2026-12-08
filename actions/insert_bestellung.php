<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Nur POST erlaubt.');
}

$kundeId       = filter_input(INPUT_POST, 'kunde_id', FILTER_VALIDATE_INT);
$eventDatum    = trim((string) ($_POST['event_datum'] ?? ''));
$lieferStrasse = trim((string) ($_POST['liefer_strasse'] ?? ''));
$lieferPlz     = trim((string) ($_POST['liefer_plz'] ?? ''));
$lieferOrt     = trim((string) ($_POST['liefer_ort'] ?? ''));
$personenRaw   = trim((string) ($_POST['personenanzahl'] ?? ''));
$notizen       = trim((string) ($_POST['notizen'] ?? ''));

$gerichtId      = filter_input(INPUT_POST, 'gericht_id', FILTER_VALIDATE_INT);
$gerichtPortion = filter_input(INPUT_POST, 'gericht_portionen', FILTER_VALIDATE_INT) ?: 1;
$sonderwunsch   = trim((string) ($_POST['sonderwunsch'] ?? ''));

$komponenteId   = filter_input(INPUT_POST, 'komponente_id', FILTER_VALIDATE_INT);
$komponenteMenge = filter_input(INPUT_POST, 'komponente_menge', FILTER_VALIDATE_INT) ?: 1;

$getraenkId     = filter_input(INPUT_POST, 'getraenk_id', FILTER_VALIDATE_INT);
$getraenkMenge   = filter_input(INPUT_POST, 'getraenk_menge', FILTER_VALIDATE_INT) ?: 1;

if ($kundeId === false || $kundeId === null || $kundeId <= 0 ||
    $eventDatum === '' ||
    $lieferStrasse === '' || $lieferPlz === '' || $lieferOrt === '') {
    http_response_code(400);
    exit('Pflichtfelder für die Bestellung fehlen.');
}

$personenanzahl = ($personenRaw !== '' && ctype_digit($personenRaw)) ? (int) $personenRaw : null;
$notizen        = ($notizen !== '') ? $notizen : null;
$sonderwunsch   = ($sonderwunsch !== '') ? $sonderwunsch : null;

// Datum aus datetime-local (z.B. 2026-12-05T18:00) in MySQL DATETIME umwandeln
$eventDatumDb = str_replace('T', ' ', $eventDatum);
if (strlen($eventDatumDb) === 16) {
    $eventDatumDb .= ':00';
}

try {
    $pdo = getDbConnection();
    $pdo->beginTransaction();

    $gesamtpreis = 0.0;

    $sqlBestellung = 'INSERT INTO bestellungen
                        (kunde_id, event_datum, liefer_strasse, liefer_plz, liefer_ort, personenanzahl, status, gesamtpreis, notizen)
                      VALUES
                        (:kunde_id, :event_datum, :liefer_strasse, :liefer_plz, :liefer_ort, :personenanzahl, :status, :gesamtpreis, :notizen)';
    $stmtBestellung = $pdo->prepare($sqlBestellung);
    $stmtBestellung->execute([
        ':kunde_id'       => $kundeId,
        ':event_datum'    => $eventDatumDb,
        ':liefer_strasse' => $lieferStrasse,
        ':liefer_plz'     => $lieferPlz,
        ':liefer_ort'     => $lieferOrt,
        ':personenanzahl' => $personenanzahl,
        ':status'         => 'anfrage',
        ':gesamtpreis'    => '0.00',
        ':notizen'        => $notizen,
    ]);

    $bestellungId = (int) $pdo->lastInsertId();

    // Optional: Gericht hinzufügen
    if ($gerichtId !== false && $gerichtId !== null && $gerichtId > 0) {
        $stmtG = $pdo->prepare('SELECT preis_pro_portion FROM gerichte WHERE gericht_id = :id');
        $stmtG->execute([':id' => $gerichtId]);
        $gericht = $stmtG->fetch();
        if (!$gericht) {
            throw new RuntimeException('Ausgewähltes Gericht existiert nicht.');
        }
        $preisG = (float) ($gericht['preis_pro_portion'] ?? 0.0);
        $portionen = max(1, (int) $gerichtPortion);
        $gesamtpreis += $preisG * $portionen;

        $stmtBg = $pdo->prepare('INSERT INTO bestellung_gerichte
                                    (bestellung_id, gericht_id, portionen, einzelpreis_snapshot, sonderwunsch)
                                 VALUES
                                    (:bestellung_id, :gericht_id, :portionen, :einzelpreis_snapshot, :sonderwunsch)');
        $stmtBg->execute([
            ':bestellung_id'        => $bestellungId,
            ':gericht_id'           => $gerichtId,
            ':portionen'            => $portionen,
            ':einzelpreis_snapshot' => number_format($preisG, 2, '.', ''),
            ':sonderwunsch'         => $sonderwunsch,
        ]);
    }

    // Optional: Zusatz-Komponente hinzufügen
    if ($komponenteId !== false && $komponenteId !== null && $komponenteId > 0) {
        $stmtK = $pdo->prepare('SELECT preis FROM komponenten WHERE komponente_id = :id');
        $stmtK->execute([':id' => $komponenteId]);
        $komp = $stmtK->fetch();
        if (!$komp) {
            throw new RuntimeException('Ausgewählte Komponente existiert nicht.');
        }
        $preisK = (float) $komp['preis'];
        $mengeK = max(1, (int) $komponenteMenge);
        $gesamtpreis += $preisK * $mengeK;

        $stmtBk = $pdo->prepare('INSERT INTO bestellung_komponenten
                                    (bestellung_id, komponente_id, menge, einzelpreis_snapshot, hinweis)
                                 VALUES
                                    (:bestellung_id, :komponente_id, :menge, :einzelpreis_snapshot, :hinweis)');
        $stmtBk->execute([
            ':bestellung_id'        => $bestellungId,
            ':komponente_id'        => $komponenteId,
            ':menge'                => $mengeK,
            ':einzelpreis_snapshot' => number_format($preisK, 2, '.', ''),
            ':hinweis'              => null,
        ]);
    }

    // Optional: Getränk hinzufügen
    if ($getraenkId !== false && $getraenkId !== null && $getraenkId > 0) {
        $stmtGet = $pdo->prepare('SELECT preis_pro_einheit FROM getraenke WHERE getraenk_id = :id');
        $stmtGet->execute([':id' => $getraenkId]);
        $getr = $stmtGet->fetch();
        if (!$getr) {
            throw new RuntimeException('Ausgewähltes Getränk existiert nicht.');
        }
        $preisGet = (float) $getr['preis_pro_einheit'];
        $mengeGet = max(1, (int) $getraenkMenge);
        $gesamtpreis += $preisGet * $mengeGet;

        $stmtBget = $pdo->prepare('INSERT INTO bestellung_getraenke
                                      (bestellung_id, getraenk_id, menge, einzelpreis_snapshot, hinweis)
                                   VALUES
                                      (:bestellung_id, :getraenk_id, :menge, :einzelpreis_snapshot, :hinweis)');
        $stmtBget->execute([
            ':bestellung_id'        => $bestellungId,
            ':getraenk_id'          => $getraenkId,
            ':menge'                => $mengeGet,
            ':einzelpreis_snapshot' => number_format($preisGet, 2, '.', ''),
            ':hinweis'              => null,
        ]);
    }

    $stmtUpdate = $pdo->prepare('UPDATE bestellungen SET gesamtpreis = :gesamtpreis WHERE bestellung_id = :id');
    $stmtUpdate->execute([
        ':gesamtpreis' => number_format($gesamtpreis, 2, '.', ''),
        ':id'          => $bestellungId,
    ]);

    $pdo->commit();
    echo 'Bestellung angelegt. ID: ' . htmlspecialchars((string) $bestellungId, ENT_QUOTES, 'UTF-8') .
         ' | Gesamtpreis: ' . htmlspecialchars(number_format($gesamtpreis, 2, '.', ''), ENT_QUOTES, 'UTF-8') . ' EUR';
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('DB INSERT Fehler (bestellungen): ' . $e->getMessage());
    http_response_code(500);
    exit('Fehler beim Speichern der Bestellung: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
