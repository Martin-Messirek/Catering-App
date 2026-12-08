<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Nur POST erlaubt.');
}

$erlaubteKategorien    = ['vorspeise', 'suppe', 'hauptspeise', 'nachspeise', 'beilage'];
$erlaubteTemperaturen  = ['warm', 'kalt'];
$erlaubteAusrichtungen = ['fleisch', 'fisch', 'vegetarisch', 'vegan'];

$name              = trim((string) ($_POST['name'] ?? ''));
$preisRaw          = str_replace(',', '.', trim((string) ($_POST['preis'] ?? '0')));
$kategorie         = (string) ($_POST['kategorie'] ?? '');
$temperatur        = (string) ($_POST['temperatur'] ?? '');
$ausrichtung       = (string) ($_POST['ausrichtung'] ?? '');
$beschreibung      = trim((string) ($_POST['beschreibung'] ?? ''));
$einheit           = trim((string) ($_POST['einheit'] ?? 'Portion'));
$einzelnBestellbar = isset($_POST['einzeln_bestellbar']) ? 1 : 0;

$beschreibung = ($beschreibung !== '') ? $beschreibung : null;
$einheit      = ($einheit !== '') ? $einheit : 'Portion';

if ($name === '' || mb_strlen($name) > 150 ||
    !is_numeric($preisRaw) || (float) $preisRaw < 0 ||
    !in_array($kategorie, $erlaubteKategorien, true) ||
    !in_array($temperatur, $erlaubteTemperaturen, true) ||
    !in_array($ausrichtung, $erlaubteAusrichtungen, true)) {
    http_response_code(400);
    exit('Ungültige Komponentendaten.');
}

$preis = number_format((float) $preisRaw, 2, '.', '');

try {
    $pdo = getDbConnection();
    $sql = 'INSERT INTO komponenten
                (name, preis, kategorie, temperatur, ausrichtung, beschreibung, einheit, einzeln_bestellbar)
            VALUES
                (:name, :preis, :kategorie, :temperatur, :ausrichtung, :beschreibung, :einheit, :einzeln_bestellbar)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'               => $name,
        ':preis'              => $preis,
        ':kategorie'          => $kategorie,
        ':temperatur'         => $temperatur,
        ':ausrichtung'        => $ausrichtung,
        ':beschreibung'       => $beschreibung,
        ':einheit'            => $einheit,
        ':einzeln_bestellbar' => $einzelnBestellbar,
    ]);
    $id = (int) $pdo->lastInsertId();
    echo 'Komponente gespeichert. ID: ' . htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
} catch (PDOException $e) {
    error_log('DB INSERT Fehler (komponenten): ' . $e->getMessage());
    http_response_code(500);
    exit('Fehler beim Speichern der Komponente.');
}
