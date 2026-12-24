<?php
function validerTags(): array {
$nom = trim($_POST['nom'] ?? '');

if ($nom === '' || strlen($nom) > 250) {
http_response_code(400);
exit('Donnees invalides. Retourne au formulaire.');
}
return [$nom];
}


   