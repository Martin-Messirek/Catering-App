
<?php
$email = $_POST["contact-email"] ?? "";
$nachricht = $_POST["contact-message"] ?? "";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kontaktformular-Test</title>
</head>
<body>

    <h1>Serverseitiger Kontaktformular-Test (PHP)</h1>

    <p>E-Mail: <?= htmlspecialchars($email) ?></p>

    <p>Nachricht:</p>
    <p><?= nl2br(htmlspecialchars($nachricht)) ?></p>

    <p>Kontaktdaten wurden vom Server empfangen.</p>

</body>
</html>
