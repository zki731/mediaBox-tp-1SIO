<?php
require_once "includes/fonctions.php";
$allDocuments = lire();
$id = $_GET['id'] ?? null;

if($id!==null){ //récupere la ressource actuelle en parcourant allDocuments et en comparant les ID.
    foreach($allDocuments as $docs){
        if($docs['id']==$id){
            $actualDoc = $docs;
            $resFound = True;
            break;
        }
    }
}
if(!$resFound){ //si resFound n'est pas vrai, afficher erreur (WIP)
    
}
if($resFound){ //initialisation des variables contenant les informations du fichier a modifier
    $resType = $actualDoc['type'];
    $resTitre = $actualDoc['titre'];
    $resMotClés = $actualDoc['mots-cles'];
    $resDesc = $actualDoc['description'];
    $resUrl = $actualDoc['url'] ?? ''; //condition simple 
    $resFichier = $actualDoc['url'] ?? '';
    $resDate = $actualDoc['Date'];
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifiez un document</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<h1>Display Test</h1>
</body>
</html>