<?php
require 'konfigurace.php';

if (isset($_SESSION['uzivatel_id'])) {
    header('Location: nastenka.php');
    exit;
}

$chyba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = $_POST['uzivatelske_jmeno'] ?? '';
    $heslo = $_POST['heslo'] ?? '';

    if ($_POST['akce'] === 'registrace') {
        if ($jmeno === '' || strlen($heslo) < 7) {
            $chyba = 'Zadejte jméno a heslo alespoň o 7 znacích.';
        } else {
            $dotaz = $pripojeni->prepare('SELECT id FROM uzivatele WHERE uzivatelske_jmeno = ?');
            $dotaz->execute([$jmeno]);
            if ($dotaz->fetch()) {
                $chyba = 'Toto uživatelské jméno už existuje.';
            } else {
                $dotaz = $pripojeni->prepare('INSERT INTO uzivatele (uzivatelske_jmeno, heslo) VALUES (?, ?)');
                $dotaz->execute([$jmeno, password_hash($heslo, PASSWORD_DEFAULT)]);
                $_SESSION['uzivatel_id'] = $pripojeni->lastInsertId();
                $_SESSION['uzivatelske_jmeno'] = $jmeno;
                header('Location: nastenka.php');
                exit;
            }
        }
    }
    if ($_POST['akce'] === 'prihlaseni') {
        $dotaz = $pripojeni->prepare('SELECT * FROM uzivatele WHERE uzivatelske_jmeno = ?');
        $dotaz->execute([$jmeno]);
        $uzivatel = $dotaz->fetch();
        if ($uzivatel && password_verify($heslo, $uzivatel['heslo'])) {
            $_SESSION['uzivatel_id'] = $uzivatel['id'];
            $_SESSION['uzivatelske_jmeno'] = $uzivatel['uzivatelske_jmeno'];
            header('Location: nastenka.php');
            exit;
        }
        $chyba = 'Špatné heslo nebo jméno.';
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přihlášení</title>
</head>
<body>
    <h1>Čeština na klávesnici</h1>
    <?php if ($chyba): ?><p style="color:red"><?= odtextuj($chyba) ?></p><?php endif; ?>

    <form method="post">
        <input type="hidden" name="akce" value="prihlaseni">
        <h2>Přihlášení</h2>
        <input name="uzivatelske_jmeno" placeholder="e-mail" required>
        <input name="heslo" type="password" placeholder="Heslo" required>
        <button>Přihlásit</button>
    </form>

    <form method="post">
        <input type="hidden" name="akce" value="registrace">
        <h2>Vytvořit účet</h2>
        <input name="uzivatelske_jmeno" placeholder="e-mail" required>
        <input name="heslo" type="password" placeholder="Heslo (min. 7 znaků)" required>
        <button>Vytvořit účet</button>
    </form>
</body>
</html>
