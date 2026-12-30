<?php
require 'konfigurace.php';
vyzadujPrihlaseni();

$dotaz = $pripojeni->prepare('SELECT * FROM kurzy WHERE id = ?');
$dotaz->execute([(int)($_GET['id'] ?? 0)]);
$kurz = $dotaz->fetch();

if (!$kurz) {
    exit('Kurz nenalezen.');
}

$odpoved = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['odpoved'] ?? '') : null;
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title><?= odtextuj($kurz['nazev']) ?></title>
</head>
<body>
    <p><a href="nastenka.php">Zpět na nástěnku</a></p>
    <h1><?= odtextuj($kurz['nazev']) ?></h1>
    <p><?= odtextuj($kurz['popis'] ?? '') ?></p>

    <form method="post">
        <label>Napište znak:
            <input name="odpoved">
        </label>
        <button>Odeslat</button>
    </form>

    <?php if ($odpoved !== null): ?>
        <p>Odesláno: <?= odtextuj($odpoved) ?></p>
    <?php endif; ?>
</body>
</html>
