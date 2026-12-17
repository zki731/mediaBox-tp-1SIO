<?php
require_once "includes/fonctions.php";

// Récupère les mots-clés saisis dans la barre de filtre (GET)
$filtre = $_GET['mots_cles'] ?? '';

// Lit les ressources (toutes si $filtre est vide, sinon filtrées)
$ressources = lire($filtre);
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="style/style.css">
        <title>MEDIABOX</title>
    </head>
    <body>
        <!-- Formulaire de filtre par mots-clés -->
        <form method="get" action="index.php" id="filtre">
            <label for="mots_cles">Filtrer par mots-clés (séparés par des virgules) :</label>
            <input type="text" id="mots_cles" name="mots_cles" value="<?= htmlspecialchars($filtre, ENT_QUOTES, 'UTF-8') ?>" placeholder="ex : php, web">
            <button type="submit">Filtrer</button>
            <a href="index.php" class="btn-reset">Réinitialiser</a>
        </form>

        <?php if (empty($ressources)): ?>
            <p class="aucun-resultat">Aucun résultat.</p>
        <?php else: ?>
            <?php foreach ($ressources as $res): ?>
                <?php
                // Choix de l'icône et du lien selon le type de ressource
                $logo = ($res['type'] === "document") ? "data/img/logo-document.svg" : "data/img/logo-favori.svg";
                $chemin = ($res['type'] === "document") ? 'uploads/' . ($res['fichier'] ?? '') : ($res['url'] ?? '');
                ?>
                <article>
                    <h1>
                        <img src="<?= $logo ?>" alt="<?= htmlspecialchars($res['type'], ENT_QUOTES, 'UTF-8') ?>" width="32" height="32">
                        <span><?= htmlspecialchars($res['titre'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></span>
                        <a href="supprimer.php?id=<?= urlencode($res['id']) ?>" class="btn-fermer" title="Supprimer cette ressource" aria-label="Supprimer cette ressource" onclick="return confirm('Supprimer cette ressource ?');">×</a>
                    </h1>
                    <p>Mots-clés : <?= htmlspecialchars($res['mots-cles'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></p>
                    <?php if (!empty($res['description'])): ?>
                        <p><?= nl2br(htmlspecialchars($res['description'], ENT_QUOTES, 'UTF-8', false)) ?></p>
                    <?php endif; ?>
                    <p>Chemin : <?= htmlspecialchars($chemin, ENT_QUOTES, 'UTF-8', false) ?></p>
                    <p>Date : <?= htmlspecialchars($res['date'] ?? '', ENT_QUOTES, 'UTF-8', false) ?></p>

                    <a href="modifier.php?id=<?= urlencode($res['id']) ?>">Modifier</a>
                    <a href="<?= htmlspecialchars($chemin, ENT_QUOTES, 'UTF-8', false) ?>" target="_blank" rel="noopener noreferrer">Voir</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

        <a href="ajouter.php" id="ajouter">Ajouter une ressource</a>
    </body>
</html>
