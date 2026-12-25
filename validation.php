<?php
function validerTagCategorie(): array
{
    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '' || strlen($nom) > 250) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');
    }
    return [$nom];
}

function validerProduit()
{
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $img = trim($_POST['img'] ?? '');


    if ($nom === '' || strlen($nom) > 250) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');
    }
    if ($description === '' || strlen($description) > 1000) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');
    }

    if ($prix === '' || strlen($prix) < 0) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');

    }
    if ($stock === '' || strlen($stock) < 0 ) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');
    }
    if ($img === '' || strlen($img) > 250) {
        http_response_code(400);
        exit('Donnees invalides. Retourne au formulaire.');
    }
    return [$nom] [$description] [$prix] [$stock] [$img];
}
