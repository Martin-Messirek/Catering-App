<?php
// Bereiche definieren
$bereiche = [
    'buffet_speisen' => 'Speisen',
    'buffet_komponenten' => 'Komponenten'
];


echo '<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>POST-Test</title>


<style>
    .tabellen-container {
        display: flex;
        align-items: flex-start;
        gap: 25px;
        flex-wrap: wrap;
    }

    .tabellen-container table {
        border-collapse: collapse;
    }

    .tabellen-container th,
    .tabellen-container td {
        border: 1px solid #999;
        padding: 5px 8px;
        text-align: left;
    }

    .tabellen-container th {
        background-color: #eee;
    }
</style>



</head>
<body>';
echo '<h2>Empfangene POST-Daten</h2>';

echo '<div class="tabellen-container">';

// Allgemeine Bestelldaten
echo '<div>';
echo '<h3>Bestelldaten</h3>';
echo '<table>';
echo '<tr><th>Feld</th><th>Wert</th></tr>';

foreach ($_POST as $key => $value) {
    if (!is_array($value)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($key) . '</td>';
        echo '<td>' . htmlspecialchars($value) . '</td>';
        echo '</tr>';
    }
}

echo '</table>';
echo '</div>';

// Speisen und Komponenten
foreach ($bereiche as $key => $titel) {
    echo '<div>';
    echo '<h3>' . $titel . '</h3>';
    echo '<table>';
    echo '<tr><th>ID</th><th>Anzahl</th></tr>';

    foreach ($_POST[$key] ?? [] as $id => $daten) {
        if (!isset($daten['ausgewaehlt'])) {
            continue;
        }
        echo '<tr>';
        echo '<td>' . htmlspecialchars((string)$id) . '</td>';
        echo '<td>' . htmlspecialchars((string)($daten['anzahl'] ?? 0)) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
}

echo '</div>';
echo '</body></html>';
?>
