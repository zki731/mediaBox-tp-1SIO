<?php
require_once "includes/fonctions.php";
$allDocuments = lire();
$id = $_GET['id'] ?? null;
$resFound = false;
$erreurs = []; // Tableau des messages d'erreur

if ($id !== null) { // Récupère la ressource actuelle en parcourant allDocuments et en comparant les ID
    foreach ($allDocuments as $docs) {
        if ($docs['id'] == $id) {
            $actualDoc = $docs;
            $resFound = true;
            break;
        }
    }
}

if ($resFound) { // Initialisation des variables contenant les informations du fichier à modifier
    $resType = $actualDoc['type'];
    $resTitre = $actualDoc['titre'];
    $resMotsCles = $actualDoc['mots-cles'];
    $resDesc = $actualDoc['description'];
    $resUrl = $actualDoc['url'] ?? ''; // Condition simple qui vérifie si c'est un fichier/url
    $resFichier = $actualDoc['fichier'] ?? '';
    $resDate = $actualDoc['date'];
}

if ($resFound && $_SERVER["REQUEST_METHOD"] == "POST") {
    $resTitre = trim($_POST['Titre'] ?? '');
    $resDesc = trim($_POST['Description'] ?? '');
    $resMotsCles = trim($_POST['motsCles'] ?? '');

    // Validation commune : le titre est obligatoire
    if (empty($resTitre)) {
        $erreurs[] = "Le titre est obligatoire.";
    }

    // Validations spécifiques selon le type de ressource. Si c'est une 
    if ($resType == 'favori') {
        $resUrl = trim($_POST['lien'] ?? '');
        if ($resUrl == '' || !filter_var($resUrl, FILTER_VALIDATE_URL)) { // Renvoie une erreur si l'url rentrée est vide ou non valide
            $erreurs[] = "L'URL entrée n'est pas valide.";
        }
    } elseif ($resType == 'document' && isset($_FILES["fichier"]) && $_FILES["fichier"]["error"] !== UPLOAD_ERR_NO_FILE) {
        // Vérifie le type de document, qu'un fichier a bien été choisi et qu'il n'y a pas d'erreur d'upload
        if ($_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));
            $autorisees = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'mp3', 'mp4', 'txt', 'docx', 'odt'];
            if (!in_array($ext, $autorisees)) {
                $erreurs[] = "Extension non autorisée. Formats acceptés : " . implode(', ', $autorisees);
            }
        } else {
            $erreurs[] = "Erreur lors de l'envoi du fichier.";
        }
    }

    // Traitement et enregistrement après vérification (inspiré de ajouter.php)
    if (empty($erreurs)) {
        $resTitre    = str_replace('"', '&quot;', $resTitre);
        $resMotsCles = str_replace('"', '&quot;', $resMotsCles);
        $resDesc     = str_replace('"', '&quot;', $resDesc);
        $resUrl      = str_replace('"', '&quot;', $resUrl);

        if ($resType === 'document') {
            // Si un nouveau fichier valide a été envoyé, on le déplace dans uploads/ et on supprime l'ancien
            if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
                $dossierDestination = "uploads/";

                if (!is_dir($dossierDestination)) {
                    mkdir($dossierDestination, 0755, true);
                }

                $ancienFichier = $resFichier;
                $nomFichier = uniqid('doc_') . '.' . $ext;
                $cheminFinal = $dossierDestination . $nomFichier;

                if (move_uploaded_file($_FILES['fichier']['tmp_name'], $cheminFinal)) {
                    $resFichier = $nomFichier;

                    // Supprime l'ancien fichier s'il est différent du nouveau et existe encore
                    if (!empty($ancienFichier) && $ancienFichier !== $nomFichier && file_exists($dossierDestination . $ancienFichier)) {
                        unlink($dossierDestination . $ancienFichier);
                    }
                } else {
                    $erreurs[] = "Erreur lors de l'enregistrement du fichier sur le serveur.";
                }
            }

            if (empty($erreurs)) {
                modifier($id, [
                    'titre'       => $resTitre,
                    'mots-cles'   => $resMotsCles,
                    'description' => $resDesc,
                    'fichier'     => $resFichier
                ]);
                header("Location: index.php");
                exit;
            }
        } else {
            modifier($id, [
                'titre'       => $resTitre,
                'mots-cles'   => $resMotsCles,
                'description' => $resDesc,
                'url'         => $resUrl
            ]);
            header("Location: index.php");
            exit;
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

<?php if (!$resFound): ?>
    <!-- Affiche une erreur si la ressource n'a pas été trouvée -->
    <div class="errorDisplay">
        <p>Aucune ressource ne correspond à cet identifiant.</p>
    </div>
    <a href="index.php">Retour à l'accueil</a>
<?php else: ?>

    <?php if (!empty($erreurs)): ?>
        <div class="errorDisplay">
            <ul>
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="titre">Modifier Titre :</label>
        <input type="text" id="titre" name="Titre" value="<?= htmlspecialchars($resTitre, ENT_QUOTES, 'UTF-8', false) ?>" required>

        <label for="motsCles">Modifier mots-clés :</label>
        <input type="text" id="motsCles" name="motsCles" value="<?= htmlspecialchars($resMotsCles, ENT_QUOTES, 'UTF-8', false) ?>">

        <label for="desc">Modifier Description :</label>
        <textarea id="desc" name="Description"><?= htmlspecialchars($resDesc, ENT_QUOTES, 'UTF-8', false) ?></textarea>

        <?php if ($resType === 'favori'): ?>
            <label for="lien">URL :</label>
            <input type="url" id="lien" name="lien" value="<?= htmlspecialchars($resUrl, ENT_QUOTES, 'UTF-8', false) ?>" required>
        <?php elseif ($resType === 'document'): ?>
            <p>Fichier actuel : <strong><?= htmlspecialchars($resFichier, ENT_QUOTES, 'UTF-8') ?></strong></p>
            <label for="fichier">Remplacer le fichier (facultatif) :</label>
            <input type="file" id="fichier" name="fichier">
        <?php endif; ?>

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <a href="index.php">Retour à l'accueil</a>
<?php endif; ?>
</body>
</html>