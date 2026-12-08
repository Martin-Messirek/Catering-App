<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Nur POST erlaubt.');
}

$vorname  = trim((string) ($_POST['vorname'] ?? ''));
$nachname = trim((string) ($_POST['nachname'] ?? ''));
$firma    = trim((string) ($_POST['firma'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$telefon  = trim((string) ($_POST['telefon'] ?? ''));
$strasse  = trim((string) ($_POST['strasse'] ?? ''));
$plz      = trim((string) ($_POST['plz'] ?? ''));
$ort      = trim((string) ($_POST['ort'] ?? ''));

$firma   = ($firma !== '') ? $firma : null;
$telefon = ($telefon !== '') ? $telefon : null;

if ($vorname === '' || mb_strlen($vorname) > 100 ||
    $nachname === '' || mb_strlen($nachname) > 100 ||
    $email === '' || mb_strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $strasse === '' || mb_strlen($strasse) > 150 ||
    $plz === '' || mb_strlen($plz) > 20 ||
    $ort === '' || mb_strlen($ort) > 100) {
    http_response_code(400);
    exit('Ungültige Kundendaten.');
}

try {
    $pdo = getDbConnection();
    $sql = 'INSERT INTO kunden (vorname, nachname, firma, email, telefon, strasse, plz, ort)
            VALUES (:vorname, :nachname, :firma, :email, :telefon, :strasse, :plz, :ort)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':vorname'  => $vorname,
        ':nachname' => $nachname,
        ':firma'    => $firma,
        ':email'    => $email,
        ':telefon'  => $telefon,
        ':strasse'  => $strasse,
        ':plz'      => $plz,
        ':ort'      => $ort,
    ]);
    $id = (int) $pdo->lastInsertId();
    echo 'Kunde gespeichert. ID: ' . htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
} catch (PDOException $e) {
    if ((int) $e->getCode() === 23000 || (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062)) {
        http_response_code(409);
        exit('E-Mail-Adresse existiert bereits.');
    }
    error_log('DB INSERT Fehler (kunden): ' . $e->getMessage());
    http_response_code(500);
    exit('Fehler beim Speichern des Kunden.');
}
