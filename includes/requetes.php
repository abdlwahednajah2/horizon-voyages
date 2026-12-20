<?php
// includes/requetes.php : tout l'accès à la base de données

// Filtres communs (catégorie + recherche) 
function construireFiltres(string $categorie, string $q): array {
    $where  = "WHERE 1=1";
    $params = [];

    if ($categorie !== 'Toutes') {
        $where .= " AND pack = :categorie";
        $params[':categorie'] = $categorie;
    }
    if ($q !== '') {
        $motif = '%' . addcslashes($q, '%_\\') . '%';
        $where .= " AND (destination LIKE :q1 OR description LIKE :q2)";
        $params[':q1'] = $motif;
        $params[':q2'] = $motif;
    }
    return [$where, $params];
}

// SELECT 
function obtenirCategories(PDO $pdo): array {
    return $pdo->query("SELECT DISTINCT pack FROM packs_voyage ORDER BY pack")
               ->fetchAll(PDO::FETCH_COLUMN);
}

function compterVoyages(PDO $pdo, string $categorie = 'Toutes', string $q = ''): int {
    [$where, $params] = construireFiltres($categorie, $q);
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM packs_voyage $where");
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

// $limite = 0 → pas de pagination 
function obtenirVoyages(PDO $pdo, string $categorie = 'Toutes', string $q = '', int $limite = 0, int $offset = 0): array {
    [$where, $params] = construireFiltres($categorie, $q);

    $sql = "SELECT * FROM packs_voyage $where ORDER BY id";
    if ($limite > 0) {
        $sql .= " LIMIT :limite OFFSET :offset";
    }

    $stmt = $pdo->prepare($sql);
    foreach ($params as $cle => $valeur) {
        $stmt->bindValue($cle, $valeur);
    }
    // LIMIT/OFFSET 
    if ($limite > 0) {
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function trouverVoyage(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM packs_voyage WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $voyage = $stmt->fetch(PDO::FETCH_ASSOC);
    return $voyage ?: null;
}

//  INSERT 
function ajouterVoyage(PDO $pdo, array $d): int {
    $stmt = $pdo->prepare(
        "INSERT INTO packs_voyage (destination, pack, prix, duree_jours, description, image)
         VALUES (:destination, :pack, :prix, :duree, :description, :image)"
    );
    $stmt->execute([
        ':destination' => $d['destination'],
        ':pack'        => $d['pack'],
        ':prix'        => (int) $d['prix'],
        ':duree'       => (int) $d['duree_jours'],
        ':description' => $d['description'],
        ':image'       => $d['image'] !== '' ? $d['image'] : null,
    ]);
    return (int) $pdo->lastInsertId();
}

// UPDATE : retourne le nombre de lignes modifiées 
function modifierVoyage(PDO $pdo, int $id, array $d): int {
    $stmt = $pdo->prepare(
        "UPDATE packs_voyage
         SET destination = :destination, pack = :pack, prix = :prix,
             duree_jours = :duree, description = :description, image = :image
         WHERE id = :id"
    );
    $stmt->execute([
        ':destination' => $d['destination'],
        ':pack'        => $d['pack'],
        ':prix'        => (int) $d['prix'],
        ':duree'       => (int) $d['duree_jours'],
        ':description' => $d['description'],
        ':image'       => $d['image'] !== '' ? $d['image'] : null,
        ':id'          => $id,
    ]);
    return $stmt->rowCount();
}

//  DELETE : retourne le nombre de lignes supprimées 
function supprimerVoyage(PDO $pdo, int $id): int {
    $stmt = $pdo->prepare("DELETE FROM packs_voyage WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount();
}
function ajouterReservation(PDO $pdo, int $utilisateurId, int $voyageId, string $nom, string $email, string $objet, string $message): int {
    $stmt = $pdo->prepare(
        "INSERT INTO reservations (utilisateur_id, voyage_id, nom, email, objet, message)
         VALUES (:utilisateur_id, :voyage_id, :nom, :email, :objet, :message)"
    );
    $stmt->execute([
        ':utilisateur_id' => $utilisateurId,
        ':voyage_id'      => $voyageId,
        ':nom'            => $nom,
        ':email'          => $email,
        ':objet'          => $objet,
        ':message'        => $message,
    ]);
    return (int) $pdo->lastInsertId();
}
// Liste des destinations pour le menu déroulant du formulaire de contact
function obtenirDestinations(PDO $pdo): array {
    return $pdo->query("SELECT id, destination FROM packs_voyage ORDER BY destination")
               ->fetchAll(PDO::FETCH_ASSOC);
}
// ---------- Utilisateurs ----------

// Sert à la connexion : retourne TOUTE la ligne, y compris le hash du mot de passe
function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array {
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $stmt->execute([':email' => mb_strtolower(trim($email))]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
    return $utilisateur ?: null;
}

// Sert à l'affichage du compte : on ne sélectionne PAS le hash
function trouverUtilisateurParId(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT id, nom, email, role, date_inscription FROM utilisateurs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
    return $utilisateur ?: null;
}

// Crée un compte MEMBRE (le rôle n'est jamais un paramètre : personne ne peut se déclarer admin)
// Retourne l'id du nouvel utilisateur
function creerUtilisateur(PDO $pdo, string $nom, string $email, string $motDePasse): int {
    $stmt = $pdo->prepare(
        "INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
         VALUES (:nom, :email, :hash, 'membre')"
    );
    $stmt->execute([
        ':nom'   => $nom,
        ':email' => mb_strtolower(trim($email)),
        ':hash'  => password_hash($motDePasse, PASSWORD_DEFAULT), // on ne stocke JAMAIS le mot de passe en clair
    ]);
    return (int) $pdo->lastInsertId();
}
// ---------- Réservations : côté administrateur ----------

function compterReservations(PDO $pdo): int {
    return (int) $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
}

function compterReservationsEnAttente(PDO $pdo): int {
    return (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente'")->fetchColumn();
}

// Les demandes en attente d'abord, puis les plus récentes
function obtenirReservations(PDO $pdo, int $limite, int $offset): array {
    $stmt = $pdo->prepare(
        "SELECT r.*, p.destination
         FROM reservations r
         JOIN packs_voyage p ON p.id = r.voyage_id
         ORDER BY (r.statut = 'en_attente') DESC, r.date_reservation DESC, r.id DESC
         LIMIT :limite OFFSET :offset"
    );
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function trouverReservation(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare(
        "SELECT r.*, p.destination
         FROM reservations r
         JOIN packs_voyage p ON p.id = r.voyage_id
         WHERE r.id = :id"
    );
    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
    return $reservation ?: null;
}

// Enregistre la réponse de l'admin et passe la demande à « traitée »
function repondreReservation(PDO $pdo, int $id, string $reponse): int {
    $stmt = $pdo->prepare(
        "UPDATE reservations
         SET reponse_admin = :reponse, statut = 'traitee', date_reponse = NOW()
         WHERE id = :id"
    );
    $stmt->execute([':reponse' => $reponse, ':id' => $id]);
    return $stmt->rowCount();
}
// Les demandes d'UN utilisateur (les plus récentes d'abord)
function obtenirReservationsUtilisateur(PDO $pdo, int $utilisateurId): array {
    $stmt = $pdo->prepare(
        "SELECT r.*, p.destination
         FROM reservations r
         JOIN packs_voyage p ON p.id = r.voyage_id
         WHERE r.utilisateur_id = :uid
         ORDER BY r.date_reservation DESC, r.id DESC"
    );
    $stmt->execute([':uid' => $utilisateurId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}