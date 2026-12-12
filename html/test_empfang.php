<?php
echo '<h2>Empfangene POST-Daten</h2>';

// Bereiche definieren
$bereiche = [
    'buffet_speisen' => 'Speisen',
    'buffet_komponenten' => 'Komponenten'
];

// Allgemeine Bestelldaten
echo '<h3>Bestelldaten</h3>';
echo '<table border="1" cellpadding="6" cellspacing="0">';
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

// Speisen und Komponenten
foreach ($bereiche as $key => $titel) {
    echo '<h3>' . $titel . '</h3>';
    echo '<table border="1" cellpadding="6" cellspacing="0">';
    echo '<tr><th>ID</th><th>Ausgewählt</th><th>Anzahl</th></tr>';

    foreach ($_POST[$key] ?? [] as $id => $daten) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars((string)$id) . '</td>';
        echo '<td>' . (isset($daten['ausgewaehlt']) ? 'Ja' : 'Nein') . '</td>';
        echo '<td>' . htmlspecialchars((string)($daten['anzahl'] ?? 0)) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
}
?>