<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Nur POST erlaubt.');
}

$name           = trim((string) ($_POST['name'] ?? ''));
$beschreibung   = trim((string) ($_POST['beschreibung'] ?? ''));
$volumenRaw     = trim((string) ($_POST['volumen_ml'] ?? ''));
$preisRaw       = str_replace(',', '.', trim((string) ($_POST['preis_pro_einheit'] ?? '0')));
$istAlkoholisch = isset($_POST['ist_alkoholisch']) ? 1 : 0;

$beschreibung = ($beschreibung !== '') ? $beschreibung : null;
$volumenMl    = null;

if ($volumenRaw !== '') {
    if (!ctype_digit($volumenRaw) || (int) $volumenRaw <= 0) {
        http_response_code(400);
        exit('Ungültiges Volumen in ml.');
    }
    $volumenMl = (int) $volumenRaw;
}

if ($name === '' || mb_strlen($name) > 150 || !is_numeric($preisRaw) || (float) $preisRaw < 0) {
    http_response_code(400);
    exit('Ungültige Getränkedaten.');
}

$preis = number_format((float) $preisRaw, 2, '.', '');

try {
    $pdo = getDbConnection();
    $sql = 'INSERT INTO getraenke
                (name, beschreibung, volumen_ml, preis_pro_einheit, ist_alkoholisch)
            VALUES
                (:name, :beschreibung, :volumen_ml, :preis_pro_einheit, :ist_alkoholisch)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'              => $name,
        ':beschreibung'      => $beschreibung,
        ':volumen_ml'        => $volumenMl,
        ':preis_pro_einheit' => $preis,
        ':ist_alkoholisch'   => $istAlkoholisch,
    ]);
    $id = (int) $pdo->lastInsertId();
    echo 'Getränk gespeichert. ID: ' . htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
} catch (PDOException $e) {
    error_log('DB INSERT Fehler (getraenke): ' . $e->getMessage());
    http_response_code(500);
    exit('Fehler beim Speichern des Getränks.');
}
