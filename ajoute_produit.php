
<?php
require __DIR__ . '/database.php';
 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_produit'])) {
    $stmt = $pdo->prepare(
        'INSERT INTO produits (nom, description, prix, stock, catigorie_id, img)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        trim($_POST['nom']),
        trim($_POST['description']),
        (float) $_POST['prix'],
        (int) $_POST['stock'],
        (int) $_POST['catigorie_id'],
        trim($_POST['image']) ?: null,
    ]);
    header('Location: index.php');
    exit;
}
