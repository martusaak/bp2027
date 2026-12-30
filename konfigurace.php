<?php
session_start();

$pripojeni = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=klavesnice;charset=utf8mb4',
    'root',
    'nove_heslo',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

function vyzadujPrihlaseni(): void
{
    if (!isset($_SESSION['uzivatel_id'])) {
        header('Location: index.php');
        exit;
    }
}

function odtextuj(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
