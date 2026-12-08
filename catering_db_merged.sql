CREATE DATABASE IF NOT EXISTS catering_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE catering_db;

-- 1.1 Einheiten
CREATE TABLE einheiten (
    einheit_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NULL UNIQUE,
    dimension VARCHAR(30) NULL
) ENGINE=InnoDB;

-- 1.2 Zutaten
CREATE TABLE zutaten (
    zutat_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bezeichnung VARCHAR(150) NULL UNIQUE,
    rezept_einheit_id INT UNSIGNED NULL,
    CONSTRAINT fk_zutaten_einheit
        FOREIGN KEY (rezept_einheit_id)
        REFERENCES einheiten (einheit_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 1.3 Lieferanten
CREATE TABLE lieferanten (
    lieferant_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NULL
) ENGINE=InnoDB;

-- 1.4 Lieferanten-Zutaten
CREATE TABLE lieferanten_zutaten (
    lieferant_zutat_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lieferant_id INT UNSIGNED NULL,
    zutat_id INT UNSIGNED NULL,
    gebinde_bezeichnung VARCHAR(50) NULL,
    gebinde_in_rezept_einheiten DECIMAL(12, 3) NULL,
    gebindepreis DECIMAL(12, 2) NULL,
    umrechnung_geprueft_am DATETIME NULL,
    ist_standard BOOLEAN NULL DEFAULT FALSE,
    CONSTRAINT uq_lieferant_zutat
        UNIQUE (lieferant_id, zutat_id),
    CONSTRAINT chk_lz_gebindeinhalt
        CHECK (gebinde_in_rezept_einheiten IS NULL OR gebinde_in_rezept_einheiten > 0),
    CONSTRAINT chk_lz_gebindepreis
        CHECK (gebindepreis IS NULL OR gebindepreis >= 0),
    CONSTRAINT fk_lz_lieferant
        FOREIGN KEY (lieferant_id)
        REFERENCES lieferanten (lieferant_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT fk_lz_zutat
        FOREIGN KEY (zutat_id)
        REFERENCES zutaten (zutat_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 1.5 Allergene
CREATE TABLE allergene (
    allergen_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    allergenname VARCHAR(100) NULL UNIQUE
) ENGINE=InnoDB;

-- 1.6 Allergen-Zutat (n:m - Primärschlüsselspalten bleiben technisch NOT NULL)
CREATE TABLE allergen_zutat (
    zutat_id INT UNSIGNED NOT NULL,
    allergen_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (zutat_id, allergen_id),
    CONSTRAINT fk_az_zutat
        FOREIGN KEY (zutat_id)
        REFERENCES zutaten (zutat_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_az_allergen
        FOREIGN KEY (allergen_id)
        REFERENCES allergene (allergen_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2.1 Komponenten
CREATE TABLE komponenten (
    komponente_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NULL,
    preis DECIMAL(10, 2) NULL DEFAULT NULL,
    kategorie ENUM('vorspeise', 'suppe', 'hauptspeise', 'nachspeise', 'beilage') NULL,
    temperatur ENUM('warm', 'kalt') NULL,
    ausrichtung ENUM('fleisch', 'fisch', 'vegetarisch', 'vegan') NULL,
    beschreibung TEXT NULL,
    einheit VARCHAR(30) NULL DEFAULT NULL,
    einzeln_bestellbar TINYINT(1) NULL DEFAULT NULL,
    ist_aktiv TINYINT(1) NULL DEFAULT NULL,
    erstellt_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2.2 Komponenten-Zutaten (n:m - Primärschlüsselspalten bleiben technisch NOT NULL)
CREATE TABLE komponenten_zutaten (
    komponente_id INT UNSIGNED NOT NULL,
    zutat_id INT UNSIGNED NOT NULL,
    menge DECIMAL(12, 3) NULL,
    PRIMARY KEY (komponente_id, zutat_id),
    CONSTRAINT chk_kz_menge
        CHECK (menge IS NULL OR menge > 0),
    CONSTRAINT fk_kz_komponente
        FOREIGN KEY (komponente_id)
        REFERENCES komponenten (komponente_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_kz_zutat
        FOREIGN KEY (zutat_id)
        REFERENCES zutaten (zutat_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2.3 Gerichte
CREATE TABLE gerichte (
    gericht_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gerichtname VARCHAR(150) NULL,
    beschreibung TEXT NULL,
    kategorie VARCHAR(50) NULL,
    basisportionen INT UNSIGNED NULL,
    preis_pro_portion DECIMAL(10, 2) NULL,
    hauptkomponente_id INT UNSIGNED NULL,
    beilage_1_id INT UNSIGNED NULL,
    beilage_2_id INT UNSIGNED NULL,
    ist_aktiv TINYINT(1) NULL DEFAULT NULL,
    erstellt_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_gerichte_basisportionen
        CHECK (basisportionen IS NULL OR basisportionen > 0),
    CONSTRAINT fk_gericht_hauptkomponente
        FOREIGN KEY (hauptkomponente_id)
        REFERENCES komponenten (komponente_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT fk_gericht_beilage_1
        FOREIGN KEY (beilage_1_id)
        REFERENCES komponenten (komponente_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT fk_gericht_beilage_2
        FOREIGN KEY (beilage_2_id)
        REFERENCES komponenten (komponente_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 2.4 Gericht-Komponenten (flexible n:m-Zuordnung aus db_alt.sql)
CREATE TABLE gericht_komponenten (
    gericht_id INT UNSIGNED NOT NULL,
    komponente_id INT UNSIGNED NOT NULL,
    menge DECIMAL(12, 3) NULL,
    PRIMARY KEY (gericht_id, komponente_id),
    CONSTRAINT chk_gk_menge
        CHECK (menge IS NULL OR menge > 0),
    CONSTRAINT fk_gk_gericht
        FOREIGN KEY (gericht_id)
        REFERENCES gerichte (gericht_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_gk_komponente
        FOREIGN KEY (komponente_id)
        REFERENCES komponenten (komponente_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2.5 Getränke
CREATE TABLE getraenke (
    getraenk_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NULL,
    beschreibung TEXT NULL,
    volumen_ml INT UNSIGNED NULL,
    preis_pro_einheit DECIMAL(10, 2) NULL,
    ist_alkoholisch TINYINT(1) NULL DEFAULT NULL,
    ist_aktiv TINYINT(1) NULL DEFAULT NULL,
    erstellt_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================================
-- 3. KUNDEN & BESTELLUNGEN (aus sql-28-11-2026.sql)
-- ============================================================================

-- 3.1 Kunden
CREATE TABLE kunden (
    kunde_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vorname VARCHAR(100) NULL,
    nachname VARCHAR(100) NULL,
    firma VARCHAR(150) NULL,
    email VARCHAR(190) NULL UNIQUE,
    telefon VARCHAR(50) NULL,
    strasse VARCHAR(150) NULL,
    plz VARCHAR(20) NULL,
    ort VARCHAR(100) NULL,
    erstellt_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    aktualisiert_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3.2 Bestellungen
CREATE TABLE bestellungen (
    bestellung_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kunde_id INT UNSIGNED NULL,
    event_datum DATETIME NULL,
    liefer_strasse VARCHAR(150) NULL,
    liefer_plz VARCHAR(20) NULL,
    liefer_ort VARCHAR(100) NULL,
    personenanzahl INT UNSIGNED NULL,
    status ENUM('anfrage', 'bestaetigt', 'in_vorbereitung', 'ausgeliefert', 'abgeschlossen', 'storniert') NULL DEFAULT NULL,
    gesamtpreis DECIMAL(10, 2) NULL DEFAULT NULL,
    notizen TEXT NULL,
    erstellt_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    aktualisiert_am DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_bestellung_kunde
        FOREIGN KEY (kunde_id)
        REFERENCES kunden (kunde_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3.3 Zwischentabelle: Bestellungen <-> Gerichte (n:m)
CREATE TABLE bestellung_gerichte (
    bestellung_id INT UNSIGNED NOT NULL,
    gericht_id INT UNSIGNED NOT NULL,
    portionen INT UNSIGNED NULL DEFAULT NULL,
    einzelpreis_snapshot DECIMAL(10, 2) NULL,
    sonderwunsch VARCHAR(255) NULL,
    PRIMARY KEY (bestellung_id, gericht_id),
    CONSTRAINT fk_bg_bestellung
        FOREIGN KEY (bestellung_id)
        REFERENCES bestellungen (bestellung_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bg_gericht
        FOREIGN KEY (gericht_id)
        REFERENCES gerichte (gericht_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3.4 Zwischentabelle: Bestellungen <-> Komponenten (n:m)
CREATE TABLE bestellung_komponenten (
    bestellung_id INT UNSIGNED NOT NULL,
    komponente_id INT UNSIGNED NOT NULL,
    menge INT UNSIGNED NULL DEFAULT NULL,
    einzelpreis_snapshot DECIMAL(10, 2) NULL,
    hinweis VARCHAR(255) NULL,
    PRIMARY KEY (bestellung_id, komponente_id),
    CONSTRAINT fk_bk_bestellung
        FOREIGN KEY (bestellung_id)
        REFERENCES bestellungen (bestellung_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bk_komponente
        FOREIGN KEY (komponente_id)
        REFERENCES komponenten (komponente_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3.5 Zwischentabelle: Bestellungen <-> Getränke (n:m)
CREATE TABLE bestellung_getraenke (
    bestellung_id INT UNSIGNED NOT NULL,
    getraenk_id INT UNSIGNED NOT NULL,
    menge INT UNSIGNED NULL DEFAULT NULL,
    einzelpreis_snapshot DECIMAL(10, 2) NULL,
    hinweis VARCHAR(255) NULL,
    PRIMARY KEY (bestellung_id, getraenk_id),
    CONSTRAINT fk_bget_bestellung
        FOREIGN KEY (bestellung_id)
        REFERENCES bestellungen (bestellung_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bget_getraenk
        FOREIGN KEY (getraenk_id)
        REFERENCES getraenke (getraenk_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;
