<?php
require __DIR__ . '/database.php';
require __DIR__ . '/validation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1)
    exit('Identifiant invalide');

[$nom] = validerTagCategorie();
$check = $pdo->prepare('SELECT id FROM catigories WHERE id = ?');
$check->execute([$id]);


if (!$check->fetch())
    exit('categorie introuvable');

$sql = 'UPDATE catigories SET nom = ? WHERE id = ?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $id]); 

header('Location: index.php');
exit;
