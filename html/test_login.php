
<?php
$email = $_POST["email"] ?? "";
$passwort = $_POST["passwort"] ?? "";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login-Test</title>
</head>
<body>

    <h1>Serverseitiger Login-Test (PHP)</h1>

    <h2>Vom Server empfangene POST-Daten</h2>
    <p>
    Diese PHP-Seite verarbeitet die vom Login-Formular
    per POST an den Webserver übermittelten Daten.
    </p>

    <p>E-Mail: <?= htmlspecialchars($email) ?></p>
    <p>Passwort: <?= !empty($passwort) ? str_repeat("*", strlen($passwort)) : "Nicht übertragen" ?></p>

    

</body>
</html>
