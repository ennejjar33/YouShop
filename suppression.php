<?php
require __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide');
}


$stmt = $pdo->prepare('DELETE FROM associers WHERE tag_id = ?');
$stmt->execute([$id]);

$stmt = $pdo->prepare('DELETE FROM tags WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit('Tag introuvable');
}

header('Location: index.php');
exit;   