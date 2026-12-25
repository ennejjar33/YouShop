<?php
require __DIR__ . '/database.php';
require __DIR__ . '/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

[$nom] = validerTagCategorie();



    $chechen = $pdo->prepare('SELECT id FROM catigories WHERE nom = ?');
    $chechen->execute([$nom]);

    if ($chechen->fetch()) {
        exit('ce categorie existe déjà.');
    }

    $sis = $pdo->prepare('INSERT INTO catigories (nom) VALUE (?)');
    $sis->execute([$nom]);


    header('location: index.php');

    exit;
