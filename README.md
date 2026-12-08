# Catering Backend – INSERT-Seiten & Formulare

Enthaltene Ordnerstruktur:
- `db.php`: Gemeinsame PDO-Verbindung zu `catering_db`.
- `forms/`: Einfache HTML-Formulare ohne CSS/JS für `kunden`, `komponenten`, `gerichte`, `getraenke` und `bestellungen`.
- `actions/`: PHP-Skripte mit PDO Prepared Statements (`INSERT INTO ...`) für die jeweiligen Tabellen sowie die Zwischentabellen (`bestellung_gerichte`, `bestellung_komponenten`, `bestellung_getraenke`).
