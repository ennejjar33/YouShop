<?php
require __DIR__ . '/database.php';
require __DIR__ . '/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

[$nom] = validerTagCategorie();


    $check = $pdo->prepare('SELECT id FROM tags WHERE nom = ?');
    $check->execute([$nom]);
    if ($check->fetch()) {
        exit('Ce tag existe déjà.');

    }

    $stmt = $pdo->prepare('INSERT INTO tags (nom) VALUES (?)');

    $stmt->execute([$nom]);

    header('Location: index.php');
    exit;





