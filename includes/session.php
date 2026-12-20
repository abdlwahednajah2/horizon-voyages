<?php
// includes/session.php : session sécurisée, authentification et protection CSRF

// ---------- Configuration + démarrage de la session ----------
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');   // refuse un identifiant de session inventé (fixation)
    ini_set('session.use_only_cookies', '1');  // jamais d'identifiant de session dans l'URL

    session_set_cookie_params([
        'lifetime' => 0,                           // le cookie disparaît à la fermeture du navigateur
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),   // cookie HTTPS seulement si le site est en HTTPS
        'httponly' => true,                        // JavaScript ne peut pas lire le cookie (limite le vol via XSS)
        'samesite' => 'Lax',                       // le cookie n'est pas envoyé par les autres sites (limite le CSRF)
    ]);
    session_start();
}

// ---------- Authentification ----------

function utilisateurConnecte(): bool {
    return isset($_SESSION['utilisateur']);
}

function estAdmin(): bool {
    return utilisateurConnecte() && ($_SESSION['utilisateur']['role'] ?? '') === 'admin';
}

// À appeler UNE FOIS le mot de passe vérifié (connexion) ou le compte créé (inscription)
function connecter(array $utilisateur): void {
    session_regenerate_id(true); // nouvel identifiant : protège contre la fixation de session
    $_SESSION['utilisateur'] = [
        'id'   => (int) $utilisateur['id'],
        'nom'  => $utilisateur['nom'],
        'role' => $utilisateur['role'],
    ];
}

function deconnecter(): void {
    $_SESSION = []; // vide les données
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [ // supprime aussi le cookie dans le navigateur
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy(); // détruit la session côté serveur
}

// À mettre en haut d'une page réservée aux utilisateurs connectés
function exigerConnexion(): void {
    if (!utilisateurConnecte()) {
        definirMessage('erreur', "Veuillez vous connecter pour accéder à cette page.");
        header('Location: connexion.php');
        exit;
    }
}

// À mettre en haut d'une page réservée aux administrateurs
// Le rôle est revérifié DANS LA BASE : celui de la session peut être périmé
function exigerAdmin(): void {
    exigerConnexion();

    global $pdo; // défini par db.php, déjà inclus par chaque page admin
    $u = trouverUtilisateurParId($pdo, $_SESSION['utilisateur']['id']);

    if ($u === null) { // le compte n'existe plus
        deconnecter();
        definirMessage('erreur', "Votre compte n'existe plus.");
        header('Location: connexion.php');
        exit;
    }

    $_SESSION['utilisateur']['role'] = $u['role']; // resynchronise la session

    if ($u['role'] !== 'admin') {
        definirMessage('erreur', "Accès réservé aux administrateurs.");
        header('Location: index.php');
        exit;
    }
}

// ---------- Protection CSRF ----------

// Un jeton aléatoire par session, créé à la première demande
function jetonCsrf(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Le champ caché à mettre dans chaque formulaire POST
function champCsrf(): string {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') . '">';
}

// À appeler au début de chaque traitement POST
function verifierCsrf(): void {
    $jeton = $_POST['csrf'] ?? '';
    if (!is_string($jeton) || !hash_equals(jetonCsrf(), $jeton)) {
        http_response_code(403);
        die("Requête refusée : jeton de sécurité invalide.");
    }
}