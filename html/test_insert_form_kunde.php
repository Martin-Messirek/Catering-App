
<?php
$vorname = $_POST["first-name"] ?? "";
$nachname = $_POST["last-name"] ?? "";
$email = $_POST["email"] ?? "";
$passwort = $_POST["register-passwort"] ?? "";
$passwortWiederholen = $_POST["repeat-passwort"] ?? "";

// Passwörter vergleichen
$passwoerterGleich = (
    !empty($passwort) &&
    !empty($passwortWiederholen) &&
    $passwort === $passwortWiederholen
);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Registrierungs-Test</title>
</head>
<body>

    <h1>Serverseitiger Registrierungs-Test (PHP)</h1>

    <p>Vorname: <?= htmlspecialchars($vorname) ?></p>
    <p>Familienname: <?= htmlspecialchars($nachname) ?></p>
    <p>E-Mail: <?= htmlspecialchars($email) ?></p>

    <p>Passwort: <?= !empty($passwort) ? str_repeat("*", strlen($passwort)) : "Nicht übertragen" ?></p>

    <p>Passwort wiederholen: <?= !empty($passwortWiederholen) ? str_repeat("*", strlen($passwortWiederholen)) : "Nicht übertragen" ?></p>

    <p>
        Passwortvergleich:
        <?= $passwoerterGleich ? "Passwörter stimmen überein." : "Passwörter stimmen nicht überein." ?>
    </p>

    <p>Registrierungsdaten wurden vom Server empfangen.</p>

</body>
</html>
