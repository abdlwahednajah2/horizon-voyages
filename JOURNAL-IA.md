# Journal de bord de l'usage de l'IA

Outil utilisé pour tout le projet : Claude (Anthropic), conversation sur claude.ai.
Nous sommes responsables du code rendu : nous avons testé chaque étape et nous pouvons l'expliquer.

## Entrée n° 1 — 06/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Nous avions un fichier PHP avec un tableau de packs de voyage. Nous voulions créer une base de données dans phpMyAdmin, savoir comment gérer les images, et ajouter 10 destinations.
- **Ce que l'IA a produit :** un script SQL (table `packs_voyage` et 15 lignes), l'idée de stocker le chemin de l'image dans la base et non l'image elle-même, et le code PDO pour se connecter et afficher les données.
- **Ce que j'ai vérifié :** l'import dans phpMyAdmin (15 lignes visibles dans Parcourir) et l'affichage des voyages dans les pages.
- **Ce que j'ai modifié ou refusé, et pourquoi :** notre code utilisait encore la clé `dureeJours` de l'ancien tableau, alors que la colonne de la base s'appelle `duree_jours`. L'IA a signalé le problème et nous avons corrigé `afficherCarte()` et la page de détail.
- **Ce que j'ai appris :** nous avons compris que l'image ne se stocke pas dans la base : on y garde seulement son chemin (par exemple `images/bali.jpg`), et le fichier reste dans le dossier `images`. Nous avons aussi appris qu'une requête SELECT lit des lignes dans la base, et que PDO permet de les récupérer pour les afficher dynamiquement dans la page.

## Entrée n° 2 — 06/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Remplacer les tableaux PHP par des requêtes sur la base pour l'accueil, le catalogue et la page destination, avec recherche et filtre par catégorie.
- **Ce que l'IA a produit :** des fonctions dans `includes/requetes.php` avec requêtes préparées, la recherche avec `LIKE`, la validation de l'identifiant avec `filter_var` et une page 404.
- **Ce que j'ai vérifié :** la recherche, les filtres par catégorie, et des URL avec un identifiant faux (`?id=abc` et `?id=9999`).
- **Ce que j'ai modifié ou refusé, et pourquoi :** notre page `destination.php` utilisait encore `trouverLivre()` et le vocabulaire « livre » de notre ancien projet de librairie. L'IA l'a remplacée par une fonction qui interroge la base, et nous avons renommé les variables.
- **Ce que j'ai appris :** nous avons appris qu'une requête préparée envoie séparément la structure de la requête SQL et les valeurs. Le texte saisi par le visiteur reste donc une donnée et ne peut pas être interprété comme du code SQL, ce qui empêche l'injection SQL.

## Entrée n° 3 — 06/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Réaliser un CRUD complet pour gérer les voyages, avec un seul formulaire pour l'ajout et la modification, la validation côté serveur, la suppression sécurisée, des messages de retour et la pagination.
- **Ce que l'IA a produit :** les pages `admin-voyages.php`, `voyage-ajouter.php`, `voyage-modifier.php`, `voyage-supprimer.php`, les fichiers `validation.php`, `formulaire-voyage.php`, `pagination.php`, et les messages « flash ».
- **Ce que j'ai vérifié :** l'ajout avec des champs vides, la modification avec formulaire prérempli, la suppression avec confirmation, la suppression d'un voyage qui a des réservations (refusée par la clé étrangère) et la pagination.
- **Ce que j'ai modifié ou refusé, et pourquoi :** le style proposé pour le formulaire d'administration utilisait la classe `.formulaire`, aussi utilisée par le formulaire de contact : l'IA l'a signalé et nous avons séparé les styles. Le navigateur gardait aussi l'ancien CSS en cache : Ctrl+Maj+R nous a permis de voir les changements, puis nous avons ajouté un numéro de version au lien du fichier CSS.
- **Ce que j'ai appris :** nous avons appris le motif Post / Redirect / Get : après un formulaire réussi, on redirige pour que l'actualisation de la page ne renvoie pas le formulaire (sinon l'ajout serait fait deux fois). Nous avons aussi compris que la suppression se fait en POST, avec confirmation, parce qu'un simple lien peut être déclenché par erreur ou par un autre site.

## Entrée n° 4 — 06/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Brancher le formulaire de contact sur une table `reservations` pour enregistrer les demandes dans la base de données.
- **Ce que l'IA a produit :** la table `reservations` (clé étrangère vers `packs_voyage`), la fonction `ajouterReservation()`, et une adaptation de notre `contact.php` avec une liste déroulante des destinations, la validation et l'enregistrement.
- **Ce que j'ai vérifié :** nous avons envoyé une demande et contrôlé la ligne créée dans phpMyAdmin (date remplie automatiquement), puis testé le formulaire avec des erreurs.
- **Ce que j'ai modifié ou refusé, et pourquoi :** nous avons gardé notre propre `contact.php` (notre validation, la case de consentement, le message flash) au lieu de la version proposée d'abord, et nous avons ajouté la colonne `objet`, car notre formulaire avait ce champ.
- **Ce que j'ai appris :** nous avons appris à relier deux tables avec une clé étrangère : une demande ne peut pas pointer vers un voyage qui n'existe pas, et un voyage qui a des demandes ne peut pas être supprimé.

## Entrée n° 5 — 12/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Ajouter l'inscription, la connexion, la déconnexion, la page « Mon compte » et la protection des pages d'administration (TP sur les sessions et la sécurité).
- **Ce que l'IA a produit :** la table `utilisateurs`, `includes/session.php` (session, rôles, jetons CSRF), `inscription.php`, `connexion.php`, `compte.php`, `deconnexion.php`, `exigerAdmin()` sur les pages d'administration et des jetons CSRF dans les formulaires.
- **Ce que j'ai vérifié :** le hachage dans la colonne `mot_de_passe` (un hash, pas le mot de passe), l'accès aux pages d'administration sans être connecté et avec un compte membre, et la suppression du champ caché `csrf` avec F12 (requête refusée).
- **Ce que j'ai modifié ou refusé, et pourquoi :** nous avons signalé que l'en-tête était surchargé (nom complet et trop de liens sur une ligne) : il a été réorganisé avec le prénom seul et une barre d'administration séparée. Nous avons aussi cru à un bug quand le menu administrateur n'apparaissait pas après le changement de rôle dans la base : la cause était le rôle gardé dans la session, et il a suffi de nous reconnecter.
- **Ce que j'ai appris :** nous avons compris que HTTP n'a pas de mémoire : le serveur oublie le visiteur après chaque requête. Le cookie `PHPSESSID` contient seulement un identifiant, et la session garde les données côté serveur. Nous avons appris à hacher les mots de passe (`password_hash` / `password_verify`), à régénérer l'identifiant de session à la connexion contre la fixation de session, et à utiliser un jeton CSRF pour qu'un autre site ne puisse pas envoyer un formulaire à notre place.

## Entrée n° 6 — 12/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Rendre le formulaire de contact réservé aux utilisateurs connectés, puis ajouter un espace administrateur où les demandes sont dans un tableau et où l'on peut répondre, et où l'utilisateur lit la réponse dans son compte.
- **Ce que l'IA a produit :** les colonnes `utilisateur_id`, `statut`, `reponse_admin` et `date_reponse`, les pages `admin-reservations.php` et `reservation-repondre.php`, la section « Mes demandes » dans `compte.php`, et la nouvelle version de `contact.php` (nom et e-mail pris dans le compte).
- **Ce que j'ai vérifié :** nous avons envoyé une demande avec un compte membre, répondu avec le compte administrateur dans une autre fenêtre, et vérifié que la réponse apparaît dans « Mon compte » ; contrôle des colonnes dans phpMyAdmin.
- **Ce que j'ai modifié ou refusé, et pourquoi :** nous avons décidé que le formulaire serait réservé aux membres connectés, pour que chaque demande soit liée à un compte et que la réponse apparaisse dans sa session.
- **Ce que j'ai appris :** nous avons appris à utiliser un `JOIN` pour afficher le nom de la destination avec chaque demande. Nous avons compris que l'identifiant de l'utilisateur gardé dans la session sert à ne montrer à chacun que ses propres demandes, et que le rôle administrateur est vérifié sur chaque page d'administration.

## Entrée n° 7 — 12/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Utiliser un vrai cookie, gérer les erreurs sans révéler d'informations, et réaliser l'audit de sécurité d'une page.
- **Ce que l'IA a produit :** un cookie `dernier_voyage` (`setcookie`, `$_COOKIE`, valeur validée puis relue en base), un gestionnaire d'erreurs, une grille d'audit de `connexion.php`, et trois corrections proposées (en-têtes HTTP de sécurité, blocage après 5 échecs de connexion, revérification du rôle en base).
- **Ce que j'ai vérifié :** la modification du cookie à la main (valeurs `abc` et `9999` sans erreur) et les tests de l'audit : injection SQL, XSS, jeton CSRF, hash du mot de passe, changement de l'identifiant de session et blocage après 5 mauvais mots de passe.
- **Ce que j'ai modifié ou refusé, et pourquoi :** nous avons refusé les en-têtes HTTP de sécurité et la partie sur HTTPS, parce que nous ne les avons pas mis en place et que notre `AUDIT.md` ne doit contenir que ce qui est vrai. Nous avons gardé le blocage après 5 échecs et la revérification du rôle. En collant la nouvelle `exigerAdmin()` à côté de l'ancienne, nous avons obtenu l'erreur fatale « Cannot redeclare exigerAdmin() », et `exigerConnexion()` avait aussi disparu de notre fichier `session.php` : nous avons envoyé le fichier et il a été reconstruit.
- **Ce que j'ai appris :** nous avons appris la différence entre un cookie (stocké dans le navigateur, que l'utilisateur peut modifier) et une session (données gardées sur le serveur) : on ne fait donc jamais confiance à la valeur d'un cookie, on la valide et on relit la donnée en base. Nous avons aussi compris qu'un visiteur ne doit voir qu'un message générique en cas d'erreur, car les détails techniques peuvent aider un attaquant, et qu'un audit consiste à tester chaque protection pour de vrai.

## Entrée n° 8 — 12/12/2026
- **Outil et mode :** Claude (chat claude.ai)
- **Ma demande :** Comprendre deux fonctions que nous n'avons pas intégrées au projet : la vérification d'une adresse e-mail par un lien, et les suggestions de recherche pendant la saisie.
- **Ce que l'IA a produit :** une explication de la vérification par jeton envoyé par mail, et pour les suggestions un exemple de code (JavaScript et PHP).
- **Ce que j'ai vérifié :** nous voulions comprendre le principe sans modifier notre projet.
- **Ce que j'ai modifié ou refusé, et pourquoi :** nous n'avons intégré ni l'une ni l'autre : elles ne font pas partie des objectifs du cours.
- **Ce que j'ai appris :** pour vérifier un e-mail, le serveur crée un jeton aléatoire, l'enregistre avec une date d'expiration et l'envoie dans un lien par mail : si le lien est ouvert, l'adresse est confirmée. Pour les suggestions, le JavaScript envoie la saisie à une page PHP à chaque lettre et affiche la liste reçue (au format JSON) sous la barre de recherche.
