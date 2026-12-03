<?php
require_once "includes/fonctions.php";
$allDocuments = lire();
$id = $_GET['id'] ?? null;
$resFound = False;
$errors = []; //Variable d'erreur

if($id!==null){ //récupere la ressource actuelle en parcourant allDocuments et en comparant les ID.
    foreach($allDocuments as $docs){
        if($docs['id']==$id){
            $actualDoc = $docs;
            $resFound = True;
            break;
        }
    }
}
if($resFound){ //initialisation des variables contenant les informations du fichier a modifier
    $resType = $actualDoc['type'];
    $resTitre = $actualDoc['titre'];
    $resMotClés = $actualDoc['mots-cles'];
    $resDesc = $actualDoc['description'];
    $resUrl = $actualDoc['url'] ?? ''; //condition simple qui vérifie si c'est un fichier/url 
    $resFichier = $actualDoc['fichier'] ?? '';
    $resDate = $actualDoc['date']; 
}
if($resFound &&  $_SERVER["REQUEST_METHOD"] =="POST"){
    $resTitre = trim($_POST['Titre']);
    $resDesc = trim($_POST['Description']);
    $resMotClés = trim($_POST['motsClés']);
    $resFichier = trim($_POST['']);

}
if($resType=='favori'){
    $resUrl = trim($_POST['lien']);
    if($resUrl == '' || !!filter_var($resUrl, FILTER_VALIDATE_URL)){ //Va permettre de renvoyer une erreur si l'url rentrée est vide ou non valide
        $erreurs =["L'url entrée n'est pas valide."];
    }
}

elseif($resType=='document' && !isset($_FILES["fichier"]) && $_FILES["fichier"]["error"] !==UPLOAD_ERR_NO_FILE){ //verifie le type de document, s'il y a un fichier, et si le fichier a été choisi
    if ($_FILES['fichier']['error'] === UPLOAD_ERR_OK) { //Vérifie qu'il n'y a pas d'erreurs
            $ext = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION)); // L42 et 43 sont copiées de ajouter.php pour gérer l'extension de document
            $autorisees = ['pdf', 'doc', 'docx', 'txt', 'jpg', 'png'];
            if (!in_array($ext, $autorisees)) {
                $erreurs[] = "Extension non autorisée. Formats acceptés : " . implode(', ', $autorisees); //Affiche les types de fichiers autorisés dans l'erreur (copié de ajouter.php)
            } 
            elseif($caca){

            }
} 
    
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


<?php if(!$resFound):?> //Renvoie à la page principale si la ressource c'est n'as pas trouvée.
    <div class=errorDisplay>
        <p>Aucune ressource ne correspond à cet identifiant</p>
    </div>
    <a href="index.php">Retour à l'accueil</a>
<?php else: ?>
<form method="POST"enctype="multipart/form-data">
<p>Modifier Titre :</p>
<input type="text" name="Titre">
<p>Modifier mots-clés</p>
<input type="text" name="motsClés">
<p>Modifier Description :</p>
<textarea id="desc" name="Description"></textarea>
<p>URL :</p>
<input type="url" required name="lien">
<p>FICHIER :</p>
<input type="file" name="fichier">

</form>



<?php endif; ?>
</body>
</html>