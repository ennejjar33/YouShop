<?php
require __DIR__ . '/database.php';

$sql = 'SELECT p.*, c.nom AS categorie FROM produits p
        JOIN catigories c ON p.catigorie_id = c.id';
$produits = $pdo->query($sql)->fetchAll();
$catigories = $pdo->query('SELECT * FROM catigories')->fetchAll();
$tags = $pdo->query('SELECT * FROM tags')->fetchAll();
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>
    <h4>table de tags</h4>
    <form method="POST" action="ajouter.php">
        <input name="nom" required>
        <button type="submit">Ajouter</button>
    </form>
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">NOM</th>
                    <th scope="col">ACTION</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tags as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id']) ?></td>
                        <td><?= $t['nom'] ?></td>
                        <td><button class="btn btn-primary "><a href="modifier.php?id=<?= (int) $t['id'] ?>"
                                    class="text-light">Modifier</a></button>
                            <form method="POST" action="suppression.php" class="d-inline"
                                onsubmit="return confirm('Supprimer ce tag ?')">
                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>







    <div>
        <h4>table de catigories</h4>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">NOM</th>
                    <th scope="col">ACTION</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($catigories as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['id']) ?></td>
                        <td><?= $c['nom'] ?></td>
                        <td><button class="btn btn-primary "><a href="modifier.php?id=<?= (int) $c['id'] ?>"
                                    class="text-light">Modifier</a></button>
                            <button class="btn btn-danger"><a href="delete.php?id=<?= (int) $c['id'] ?>"
                                    class="text-light">Suppremir</a></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

    <div type="hidden">
        <table class="table" type="hidden">
            <h4>table de produits</h4>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">NOM</th>
                    <th scope="col">DESCRIPTION</th>
                    <th scope="col">PRIX</th>
                    <th scope="col">STOCK</th>
                    <th scope="col">ACTION</th>
                </tr>
            </thead>


            <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id']) ?></td>
                        <td><?= $p['nom'] ?></td>
                        <td><?= $p['description'] ?></td>
                        <td><?= $p['prix'] ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td><button class="btn btn-primary "><a href="modifier.php?id=<?= (int) $p['id'] ?>"
                                    class="text-light">Modifier</a></button>
                            <button class="btn btn-danger"><a href="delete.php?id=<?= (int) $p['id'] ?>"
                                    class="text-light">Suppremir</a></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>


        </table>
    </div>


</body>

</html>