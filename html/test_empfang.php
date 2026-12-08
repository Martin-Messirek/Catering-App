
<?php
echo '<h2>Empfangene POST-Daten</h2>';

echo '<pre>';
echo htmlspecialchars(
    print_r($_POST, true),
    ENT_QUOTES,
    'UTF-8'
);
echo '</pre>';
