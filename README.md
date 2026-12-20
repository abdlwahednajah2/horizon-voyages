# Horizon Voyages

Site web d'agence de voyages (PHP / MySQL) : les visiteurs consultent les séjours, les membres envoient des demandes de réservation et lisent les réponses de l'agence, l'administrateur gère le catalogue et répond aux demandes.

## Équipe
- NAJAH ABDELWAHED -- Chef de projet  
- RAYAN ATTOUK-- base de données
- REDA CHAHI -- authentification
- NASSIM KIMAKH-- Testeur / Rédacteur

## Fonctionnalités
- **Visiteur** : consulter l'accueil, le catalogue (recherche, filtre par type de pack, pagination), la fiche détaillée d'une destination, la page À propos ; créer un compte ; se connecter. Le dernier voyage consulté est mémorisé dans un cookie et rappelé sur l'accueil.
- **Membre connecté** : envoyer une demande de réservation depuis le formulaire de contact ; voir ses demandes et les réponses de l'agence dans « Mon compte » ; se déconnecter.
- **Administrateur** : ajouter, modifier et supprimer des voyages (CRUD avec un seul formulaire partagé) ; consulter toutes les demandes dans un tableau ; répondre à chaque demande.

## Installation (XAMPP)
1. Copier le dossier du projet dans `htdocs/`.
2. Dans phpMyAdmin, créer la base `horizon_voyages` (interclassement `utf8mb4_general_ci`), puis l'importer avec `sql/base.sql`.
3. Vérifier les paramètres de connexion dans `includes/db.php` (hôte, nom de la base, utilisateur, mot de passe).
4. Ouvrir `http://localhost/devweb/agencedevoyage/` choisi le fichier desiré


## Comptes de test
| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@horizonvoyages.ma | Admin2026! |
| Membre | assil@horizonvoyages.ma | assil2026! |



## Structure de la base de données
- `packs_voyage` : les séjours (destination, type de pack, prix, durée, description, image).
- `utilisateurs` : les comptes (nom, e-mail unique, mot de passe haché, rôle `membre` ou `admin`, date d'inscription).
- `reservations` : les demandes de réservation. Relation avec `packs_voyage` (clé étrangère `voyage_id`) et avec `utilisateurs` (clé étrangère `utilisateur_id`). Elle contient aussi le message, le statut (`en_attente` ou `traitee`), la réponse de l'administrateur et sa date.

Un voyage qui a des réservations ne peut pas être supprimé (contrainte de clé étrangère).

## Sécurité
Mesures mises en place : requêtes préparées PDO, échappement des sorties avec `e()`, validation côté serveur, jetons CSRF sur tous les formulaires qui modifient des données, mots de passe hachés (`password_hash`), contrôle d'accès sur chaque page (`exigerConnexion()` et `exigerAdmin()`, avec rôle revérifié en base), session sécurisée (régénération de l'identifiant à la connexion, cookie `HttpOnly` et `SameSite`), suppression par POST avec confirmation, limitation des tentatives de connexion (blocage de 60 secondes après 5 échecs). Détail dans `AUDIT.md`.

## Usage de l'IA
- Outils utilisés : Claude (Anthropic), en conversation sur claude.ai.
- Pour quoi faire : concevoir et écrire pas à pas la base de données, le CRUD, la pagination, l'inscription / connexion, la protection des pages, la gestion des demandes avec réponses de l'administrateur, et préparer l'audit ; poser des questions de révision.
- Exemples d'erreurs repérées dans le code généré et corrigées :
  - Après le passage du tableau PHP à la base de données, la clé `dureeJours` n'existait plus (la colonne s'appelle `duree_jours`) : les cartes affichaient une durée incorrecte ; corrigé dans `afficherCarte()` et dans la page de détail.
  - Dans `session.php`, `exigerAdmin()` était déclarée deux fois et `exigerConnexion()` avait disparu, ce qui provoquait une erreur fatale ; j'ai gardé une seule version de chaque fonction.
  - L'en-tête était surchargé (nom complet et trop de liens sur une ligne) ; il a été réorganisé avec le prénom seul et une barre d'administration séparée.
- Ce que nous avons appris : les données qui viennent du navigateur ne sont jamais fiables, donc on valide côté serveur, on utilise des requêtes préparées et on échappe tout ce qu'on affiche. J'ai compris que HTTP oublie le visiteur entre deux requêtes, et que la session (avec le cookie `PHPSESSID`) permet de le reconnaître. J'ai aussi appris qu'un code généré par l'IA doit être testé et relu, car plusieurs erreurs sont apparues au moment de l'intégrer.
(détail dans `JOURNAL-IA.md`)

## Limites et améliorations possibles
- Pas de vérification de l'adresse e-mail à l'inscription (pas de lien de confirmation envoyé par mail).
- Le compteur de tentatives de connexion est stocké en session : il peut être contourné en supprimant le cookie. Une version complète le stockerait en base de données.
- Pas d'interface pour modifier ou supprimer un compte utilisateur.
