<?php
require __DIR__ . '/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identifiant invalide');
}
$stmt = $pdo->prepare('SELECT * FROM tags WHERE id = ?');
$stmt->execute([$id]);
$tag = $stmt->fetch();


if (!$tag) {
    http_response_code(404);
    exit('tag introuvable');
}
$tags = $pdo->query('SELECT * FROM tags')->fetchAll();
?>



<form method="POST" action="mettre_a_jour.php">

<input type="hidden" name="id" value="<?= (int)$id ?>">
<input name="nom" value="<?= htmlspecialchars($tag['nom']) ?>">

<button>Enregistrer</button>
</form>


