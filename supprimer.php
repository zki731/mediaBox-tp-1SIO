<?php
// Suppression d'une ressource (dans data/ressources.txt et dans uploads/ si c'est un document)
require_once "includes/fonctions.php";

if (isset($_GET['id']) && $_GET['id'] !== '') {
    $id = $_GET['id'];
    supprimer($id); // Supprime l'entrée du fichier texte et le fichier physique associé dans uploads/
}

header("Location: index.php");
exit;

