# mediaBox-tp-1SIO

```text
 ____      _             ____            
|  _ \ ___| |_ _ __ ___ | __ )  _____  __
| |_) / _ \ __| '__/ _ \|  _ \ / _ \ \/ /
|  _ <  __/ |_| | | (_) | |_) | (_) >  < 
|_| \_\___|\__|_|  \___/|____/ \___/_/\_\
             [ Projet PHP ]
```

Projet à réaliser lors de ma première année d'études d'informatique.

Application de gestion de favoris en PHP/HTML/CSS. Permet à l'utilisateur d'ajouter, modifier, supprimer et gérer des favoris comme des documents ou des url.

Fonctionnalitées disponibles :

- Page principale fonctionnelle, qui permet de voir les ressources, et integre directement les fonctionalitées attendues : Ajouter, supprimer, modifier, voir une ressource.
- Fonctionnalitée d'ajout integrée et fonctionnelle.
- Fonctionnalité de suppression simple, ouvrant une pop up de confirmation.
- Fonctionnalité permettant de voir le document ou l'url (ouvre une page qui mène au lien ou au document).
- Fonctionnalité de modification integrée et fonctionnelle.


CONCERNANT L'USAGE DE L'IA :

- L'intelligence artificielle me sert surtout d'agent de réflexion, elle m'aide sans me fournir l'intégralité du code, à comprendre pédagogiquement les concepts nécessaires à la réalisation du projet, au travers d'exemples, de guides, et de pistes de réflexion quand j'ai pu bloquer.


## Tests effectués

| # | Action testée | Résultat attendu | Résultat obtenu |
| :---: | :--- | :--- | :--- |
| **1** | Ajout d'un document valide (ex. `.pdf` ou `.png`) via `ajouter.php` | Ressource enregistrée dans `data/ressources.txt`, fichier renommé côté serveur (`doc_...`) dans `uploads/`, redirection vers `index.php` | *Fichier enregistré convenablement avec un nom "aléatoire"* |
| **2** | Ajout d'un document invalide (`discord.exe`) ou champ obligatoire vide | Refus d'upload avec message d'erreur clair, données déjà saisies conservées |*Refus d'upload avec message d'erreur*|
| **4** | Modification d'un document sans changer le fichier, puis en remplaçant le fichier | Sans nouveau fichier : l'ancien est conservé. Avec nouveau fichier : le nouveau est renommé et l'ancien supprimé de `uploads/` | On garde l'ancien si le nouveau est sauvegardé |
| **5** | Suppression d'un document via la croix rouge `×` (avec confirmation) | Ressource supprimée de `data/ressources.txt` et fichier supprimé de `uploads/` (si annulé : rien n'est supprimé) |
| **6** | Accès à un identifiant inexistant (`modifier.php?id=9999`) | Message d'erreur propre sans plantage PHP | *Message d'erreur : Aucune ressource ne correspond à cet identifiant.* |
| **7** | Pièges casse & accents (`CYBERSÉCURITÉ`, `cybersecurite`, `Cybersécurité`) | Mêmes résultats quelle que soit la casse ou les accents (via `normaliser()`) | *affiche les resultats* |
| **8** | Piège mot partiel (`php` avec une ressource ayant uniquement `phpmyadmin`) | La ressource `phpmyadmin` n'est pas affichée (correspondance totale) | *N'affiche pas les correspondances partielles* |

Difficultées rencontrées : 

J'ai trouvé modifier.php plus dur a faire que ajouter.php malgré les ressemblances. J'ai eu énormément de mal a comprendre la logique derrière le filtre par mots-clés. Il s'agit des deux parties sur lesquelles j'ai eu le plus recours à l'IA pour m'aider à comprendre la logique ainsi que les notions de programmation nécessaires.

J'ai eu du mal à intégrer les fonctions de sécurité et certaines exigeances du cahier des charges. Ce qui me met le plus dans l'embarras vis à vis de ce projet, est d'avoir dans l'ensemble eu l'impression de le comprendre, mais de ne pas avoir su re-exploiter ce que j'ai appris convenablement en tp évalué.

