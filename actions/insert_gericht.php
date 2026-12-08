<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Nur POST erlaubt.');
}

$name             = trim((string) ($_POST['gerichtname'] ?? ''));
$beschreibung     = trim((string) ($_POST['beschreibung'] ?? ''));
$preisRaw         = trim((string) ($_POST['preis_pro_portion'] ?? ''));
$hauptkomponenteId = filter_input(INPUT_POST, 'hauptkomponente_id', FILTER_VALIDATE_INT);
$beilage1Id       = filter_input(INPUT_POST, 'beilage_1_id', FILTER_VALIDATE_INT);
$beilage2Id       = filter_input(INPUT_POST, 'beilage_2_id', FILTER_VALIDATE_INT);

$gerichtname = ($name !== '') ? $name : null;
$beschreibung = ($beschreibung !== '') ? $beschreibung : null;
$preis        = null;

if ($preisRaw !== '') {
    $preisNormalized = str_replace(',', '.', $preisRaw);
    if (!is_numeric($preisNormalized) || (float) $preisNormalized < 0) {
        http_response_code(400);
        exit('Ungültiger Preis pro Portion.');
    }
    $preis = number_format((float) $preisNormalized, 2, '.', '');
}

if ($hauptkomponenteId === false || $hauptkomponenteId === null || $hauptkomponenteId <= 0) {
    http_response_code(400);
    exit('Hauptkomponente ist erforderlich.');
}

$b1 = ($beilage1Id !== false && $beilage1Id !== null && $beilage1Id > 0) ? $beilage1Id : null;
$b2 = ($beilage2Id !== false && $beilage2Id !== null && $beilage2Id > 0) ? $beilage2Id : null;

try {
    $pdo = getDbConnection();
    $sql = 'INSERT INTO gerichte
                (gerichtname, beschreibung, preis_pro_portion, hauptkomponente_id, beilage_1_id, beilage_2_id)
            VALUES
                (:gerichtname, :beschreibung, :preis_pro_portion, :hauptkomponente_id, :beilage_1_id, :beilage_2_id)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':gerichtname'               => $gerichtname,
        ':beschreibung'       => $beschreibung,
        ':preis_pro_portion'  => $preis,
        ':hauptkomponente_id' => $hauptkomponenteId,
        ':beilage_1_id'       => $b1,
        ':beilage_2_id'       => $b2,
    ]);
    $id = (int) $pdo->lastInsertId();
    echo 'Gericht gespeichert. ID: ' . htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
} catch (PDOException $e) {
    error_log('DB INSERT Fehler (gerichte): ' . $e->getMessage());
    http_response_code(500);
    exit('Fehler beim Speichern des Gerichts.');
}
