# Audit de sécurité : Horizon Voyages

**Auteur :** NAJAH ABDELWAHED
**Application :** site d'agence de voyages en PHP / MySQL (visiteur, membre, administrateur)

## 1. Les six contrôles demandés

| Contrôle | Où dans le code | Comment |
|---|---|---|
| Requêtes préparées | `includes/requetes.php` (toutes les fonctions) | Les valeurs venant du visiteur passent par des paramètres nommés (`:id`, `:q1`, `:email`...). Les morceaux de SQL assemblés par concaténation sont des textes fixes écrits par le développeur. `LIMIT` et `OFFSET` sont liés avec `PDO::PARAM_INT`. |
| Échappement `e()` | Toutes les pages et `includes/` | Chaque valeur affichée (nom, e-mail, message, réponse de l'admin, texte de recherche) passe par `e()` (`htmlspecialchars`). Aucune donnée n'est affichée en HTML brut. |
| Validation côté serveur | `includes/validation.php`, `contact.php`, `destination.php` | Les formulaires sont validés en PHP (longueurs, formats, e-mail, nombres positifs). Les listes fermées (type de pack, objet) sont comparées à une liste autorisée. Les identifiants d'URL sont validés avec `filter_var`. Le numéro de page et la valeur du cookie sont validés aussi. |
| CSRF | `includes/session.php` | Un jeton aléatoire par session (`random_bytes`), un champ caché `champCsrf()` dans chaque formulaire, et `verifierCsrf()` en premier dans chaque traitement POST (comparaison avec `hash_equals`). |
| Contrôle d'accès sur chaque page | `exigerConnexion()` et `exigerAdmin()` | Voir le tableau du paragraphe 2. |
| Mots de passe hachés | `creerUtilisateur()`, `connexion.php` | `password_hash` à l'inscription, `password_verify` à la connexion. La colonne `mot_de_passe` ne contient qu'un hash. Le hash n'est jamais sélectionné pour l'affichage. |

## 2. Contrôle d'accès page par page

| Page | Qui peut y accéder | Protection |
|---|---|---|
| `index.php`, `catalogue.php`, `apropos.php` | Tout le monde | Lecture seule, paramètres validés |
| `destination.php` | Tout le monde | Identifiant validé, page 404 si introuvable |
| `inscription.php`, `connexion.php` | Visiteurs (un utilisateur déjà connecté est redirigé) | CSRF |
| `deconnexion.php` | Utilisateur connecté | POST uniquement + CSRF |
| `compte.php` | Membre ou administrateur connecté | `exigerConnexion()`, l'utilisateur ne voit que ses propres demandes |
| `contact.php` | Membre ou administrateur connecté | `exigerConnexion()` + CSRF |
| `admin-voyages.php` | Administrateur | `exigerAdmin()` |
| `voyage-ajouter.php`, `voyage-modifier.php` | Administrateur | `exigerAdmin()` + CSRF |
| `voyage-supprimer.php` | Administrateur | `exigerAdmin()` + POST uniquement + CSRF + confirmation |
| `admin-reservations.php` | Administrateur | `exigerAdmin()` |
| `reservation-repondre.php` | Administrateur | `exigerAdmin()` + CSRF |

Le rôle administrateur est revérifié **dans la base de données** à chaque page d'administration : si un administrateur perd son rôle pendant que sa session est ouverte, l'accès lui est refusé immédiatement.

## 3. Audit détaillé d'une page : `connexion.php`

| # | Contrôle | Test réalisé | Résultat |
|---|---|---|---|
| 1 | Injection SQL | Saisie de `' OR '1'='1` comme e-mail | Message d'erreur normal, aucune connexion |
| 2 | XSS | Saisie de `"><script>alert(1)</script>` comme e-mail | Le texte est réaffiché tel quel, sans exécution |
| 3 | CSRF | Suppression du champ caché `csrf` avec F12, puis envoi | « Requête refusée : jeton de sécurité invalide » |
| 4 | Mots de passe | Lecture de la colonne `mot_de_passe` dans phpMyAdmin | Un hash (`$2y$...`), aucun mot de passe lisible |
| 5 | Fixation de session | Comparaison de `PHPSESSID` avant et après la connexion | L'identifiant change (`session_regenerate_id`) |
| 6 | Cookie de session | Inspection dans F12, onglet Application | `HttpOnly` activé, `SameSite=Lax` |
| 7 | Énumération des comptes | E-mail inexistant, puis e-mail existant avec mauvais mot de passe | Le même message d'erreur dans les deux cas |
| 8 | Force brute | Cinq mauvais mots de passe d'affilée, puis un sixième essai avec le bon | Blocage de 60 secondes Trop de tentatives. Réessayez dans 60 seconde(s). » |

## 4. Faille trouvée et corrigée pendant l'audit

| Faille | Gravité | Correction |
|---|---|---|
| Aucune limite de tentatives de connexion (force brute) | Moyenne | Compteur d'échecs en session : blocage de 60 secondes après 5 échecs |
| Le rôle copié dans la session pouvait rester périmé après un changement en base | Faible | `exigerAdmin()` relit le rôle dans la base à chaque page admin |

## 5. Limites connues

- Pas de vérification de l'adresse e-mail à l'inscription (pas de lien de confirmation envoyé par mail).
- Pas de double authentification pour les administrateurs.
- Le compteur de tentatives de connexion est stocké en session : un attaquant qui supprime son cookie repart de zéro. Une protection complète compterait les échecs en base de données, par e-mail ou par adresse IP.