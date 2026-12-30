<?php
require 'konfigurace.php';
vyzadujPrihlaseni();

$radky = $pripojeni->query(
    'SELECT k.id, k.nazev, k.popis, kat.nazev AS kategorie
     FROM kurzy k JOIN kategorie kat ON kat.id = k.kategorie_id
     ORDER BY kat.nazev, k.nazev'
)->fetchAll();

$kategorie = [];
foreach ($radky as $radek) {
    $kategorie[$radek['kategorie']][] = $radek;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Nástěnka</title>
</head>
<body>
    <p>Přihlášen: <?= odtextuj($_SESSION['uzivatelske_jmeno']) ?> <a href="odhlasit.php">Odhlásit</a></p>
    <h1>Kurzy</h1>

    <?php foreach ($kategorie as $nazev => $kurzy): ?>
        <h2><?= odtextuj($nazev) ?></h2>
        <ul>
            <?php foreach ($kurzy as $kurz): ?>
                <li><a href="kurz.php?id=<?= (int)$kurz['id'] ?>"><?= odtextuj($kurz['nazev']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
