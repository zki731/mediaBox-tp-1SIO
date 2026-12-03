<?php
//Suppresion d'un document.
require_once "includes/fonctions.php";

if(isset($_GET['id'])){ //Au click, si la variable id est set (si le doc existe) supprime la variable id
    $id = $_GET['id'];
    $allDocuments = lire();
    foreach($allDocuments as $docs){
        
    }
}
header("Location: index.php");
exit;

?>
