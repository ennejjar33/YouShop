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



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-5" style="max-width: 450px;">
    <h4>Modifier la tag</h4>
    <form method="POST" action="mettre_a_jour.php">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <input name="nom" class="form-control mb-3" value="<?= htmlspecialchars($tag['nom']) ?>" required>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>