CREATE DATABASE IF NOT EXISTS klavesnice CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci;
USE klavesnice;

CREATE TABLE uzivatele (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uzivatelske_jmeno VARCHAR(66) NOT NULL UNIQUE,
    heslo VARCHAR(255) NOT NULL,
    vytvoreno TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazev VARCHAR(100) NOT NULL
);

CREATE TABLE kurzy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategorie_id INT NOT NULL,
    nazev VARCHAR(66) NOT NULL,
    popis TEXT,
    FOREIGN KEY (kategorie_id) REFERENCES kategorie(id)
);

INSERT INTO kategorie (nazev) VALUES ('Programování'), ('Matematika');
INSERT INTO kurzy (kategorie_id, nazev, popis) VALUES
    (1, 'Závorky a symboly v kódu', 'Ukázkový kurz'),
    (2, 'Matematické znaky', 'Ukázkový kurz');
