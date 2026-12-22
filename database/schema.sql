-- E-Mensa relational schema (MariaDB/MySQL). Run against an empty database.
CREATE TABLE gericht (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    beschreibung TEXT NOT NULL,
    erfasst_am DATE NOT NULL DEFAULT (CURRENT_DATE),
    vegetarisch BOOLEAN NOT NULL DEFAULT FALSE,
    vegan BOOLEAN NOT NULL DEFAULT FALSE,
    preisintern DECIMAL(6,2) NOT NULL,
    preisextern DECIMAL(6,2) NOT NULL,
    bildname VARCHAR(150),
    INDEX idx_gericht_name (name)
) ENGINE=InnoDB;

CREATE TABLE kategorie (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE allergen (
    code VARCHAR(10) PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE gericht_hat_kategorie (
    gericht_id INT NOT NULL,
    kategorie_id INT NOT NULL,
    PRIMARY KEY (gericht_id, kategorie_id),
    FOREIGN KEY (gericht_id) REFERENCES gericht(id) ON DELETE CASCADE,
    FOREIGN KEY (kategorie_id) REFERENCES kategorie(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE gericht_hat_allergen (
    gericht_id INT NOT NULL,
    code VARCHAR(10) NOT NULL,
    PRIMARY KEY (gericht_id, code),
    FOREIGN KEY (gericht_id) REFERENCES gericht(id) ON DELETE CASCADE,
    FOREIGN KEY (code) REFERENCES allergen(code) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE benutzer (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    passwort VARCHAR(255) NOT NULL,
    admin BOOLEAN NOT NULL DEFAULT FALSE,
    anzahlanmeldungen INT NOT NULL DEFAULT 0,
    letzteanmeldung DATETIME,
    letzterfehler DATETIME
) ENGINE=InnoDB;

CREATE TABLE ersteller_in (
    ersteller_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE wunschgericht (
    wunschgericht_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    beschreibung TEXT,
    erstellungsdatum DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ersteller_id BIGINT NOT NULL,
    FOREIGN KEY (ersteller_id) REFERENCES ersteller_in(ersteller_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE VIEW view_suppengerichte AS SELECT * FROM gericht WHERE LOWER(name) LIKE '%suppe%';
CREATE VIEW view_anmeldungen AS SELECT id, name, anzahlanmeldungen FROM benutzer ORDER BY anzahlanmeldungen DESC;
CREATE VIEW view_kategoriegerichte_vegetarisch AS
SELECT k.id AS kategorie_id, k.name AS kategorie, g.id AS gericht_id, g.name AS gericht
FROM kategorie k
LEFT JOIN gericht_hat_kategorie ghk ON ghk.kategorie_id = k.id
LEFT JOIN gericht g ON g.id = ghk.gericht_id AND g.vegetarisch = TRUE;

DELIMITER $$
CREATE PROCEDURE sp_increment_anzahlanmeldungen(IN p_id BIGINT)
BEGIN
    UPDATE benutzer SET anzahlanmeldungen = anzahlanmeldungen + 1 WHERE id = p_id;
END$$
DELIMITER ;
