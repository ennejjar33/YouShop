<?php
require __DIR__ . '/database.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST' ){
    http_response_code(405);
    exit;

}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if(!$id || $id < 1 ){
    http_response_code(400);
    exit('Identifiant invalide');
}

$stetement = $pdo->prepare('DELETE FROM produits WHERE catigorie_id = ?');
$stetement->execute([$id]);

$stetement = $pdo->prepare('DELETE FROM catigories WHERE id=?');
$stetement -> execute([$id]);

if($stetement-> rowCount() == 0){
    http_response_code(405);
    exit('categorie introuvable');
}
header('location: index.php');
exit;

?>  