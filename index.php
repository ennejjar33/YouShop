<?php
require __DIR__ . '/database.php';

$sql = 'SELECT p.*, c.nom AS categorie FROM produits p
        JOIN catigories c ON p.catigorie_id = c.id';
$produits = $pdo->query($sql)->fetchAll();
$tags = $pdo->query('SELECT * FROM tags')->fetchAll();
$catigories = $pdo->query('SELECT * FROM catigories')->fetchAll();
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouShop</title>
    <style>
        .produit { transition: transform .2s, box-shadow .2s; }
        .produit:hover { transform: translateY(-6px); box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.15) !important; }
        .produit img { height: 200px; object-fit: cover; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h2 class="text-center mb-4">YouShop</h2>

        <!-- Cartes des produits -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Produits</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ajoutProduit">
                + Ajouter un produit
            </button>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            <?php foreach ($produits as $p): ?>
                <?php $image = !empty($p['image']) ? $p['image'] : 'https://placehold.co/600x400?text=Produit'; ?>
                <div class="col">
                    <div class="card produit h-100 border-0 shadow-sm overflow-hidden">
                        <img src="<?= htmlspecialchars($image) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nom']) ?>">

                        <div class="card-body">
                            <span class="badge text-bg-info mb-2"><?= htmlspecialchars($p['categorie']) ?></span>
                            <h5 class="card-title"><?= htmlspecialchars($p['nom']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars($p['description'] ?? '') ?></p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-4 fw-bold text-success"><?= htmlspecialchars($p['prix']) ?> DH</span>
                                <?php if ($p['stock'] > 0): ?>
                                    <span class="badge text-bg-success">Stock : <?= (int) $p['stock'] ?></span>
                                <?php else: ?>
                                    <span class="badge text-bg-danger">Rupture</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-footer bg-white d-flex gap-2">
                            <a href="modifier_produit.php?id=<?= (int) $p['id'] ?>" class="btn btn-primary flex-fill">Modifier</a>
                            <form method="POST" action="suppression_produit.php" class="flex-fill"
                                onsubmit="return confirm('Supprimer ce produit ?')">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-outline-danger w-100">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">

            <!-- Tableau des tags -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Tags</h4>

                        <form method="POST" action="ajouter.php" class="input-group mb-3">
                            <input name="nom" class="form-control" placeholder="Nom du tag" required>
                            <button type="submit" class="btn btn-success">Ajouter</button>
                        </form>

                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tags as $t): ?>
                                    <tr>
                                        <td><?= (int) $t['id'] ?></td>
                                        <td><?= htmlspecialchars($t['nom']) ?></td>
                                        <td class="text-end">
                                            <a href="modifier.php?id=<?= (int) $t['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                                            <form method="POST" action="suppression.php" class="d-inline"
                                                onsubmit="return confirm('Supprimer ce tag ?')">
                                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tableau des catégories -->
             
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Catégories</h4>

                        <form method="POST" action="ajoute_categorie.php" class="input-group mb-3">
                            <input name="nom" class="form-control" placeholder="Nom de la catégorie" required>
                            <button type="submit" class="btn btn-success">Ajouter</button>
                        </form>

                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($catigories as $c): ?>
                                    <tr>
                                        <td><?= (int) $c['id'] ?></td>
                                        <td><?= htmlspecialchars($c['nom']) ?></td>
                                        <td class="text-end">
                                            <a href="mettre_a_jour_categories.php?id=<?= (int) $c['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                                            <form method="POST" action="supprission_categorie.php" class="d-inline"
                                                onsubmit="return confirm('Supprimer cette catégorie ?')">
                                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Fenêtre d'ajout d'un produit -->
    <div class="modal fade" id="ajoutProduit" tabindex="-1" aria-labelledby="titreAjout" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="ajoute_produit.php" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="titreAjout">Nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <input name="nom" class="form-control mb-3" placeholder="Nom" required>
                    <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>
                    <input type="number" name="prix" class="form-control mb-3" placeholder="Prix (DH)" min="0" step="0.01" required>
                    <input type="number" name="stock" class="form-control mb-3" placeholder="Stock" min="0" required>
                    <select name="catigorie_id" class="form-select mb-3" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($catigories as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="tag_id" class="form-select mb-3" required>
                        <option value="">Choisir une tag</option>
                        <?php foreach ($tags as $t): ?>
                            <option value="<?= (int) $t['id'] ?>"><?= htmlspecialchars($t['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input name="image" class="form-control" placeholder="Lien de l'image (facultatif)">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" name="ajouter_produit" class="btn btn-success">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>