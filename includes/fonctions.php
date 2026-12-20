<?php


// Protège contre les failles XSS : à utiliser sur tout texte affiché
function e($texte): string {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function obtenirSalutation(): string {
    $heure = (int) date('H');
    if ($heure >= 5 && $heure < 12) {
        return "Bonjour";
    } elseif ($heure >= 12 && $heure < 18) {
        return "Bon après-midi";
    }
    return "Bonsoir";
}

function afficherDetailsPrix($prixTotal, $jours): string {
    $jours = max(1, (int) $jours); // évite la division par zéro
    $prixTotal = (float) $prixTotal;

    $prixFormate = number_format($prixTotal, 2, ',', ' ') . ' ' . DEVISE;
    $prixParJour = round($prixTotal / $jours, 2);
    $prixJourFormate = number_format($prixParJour, 2, ',', ' ') . ' ' . DEVISE;

    return "<strong>$prixFormate</strong> <small>Soit environ $prixJourFormate / jour</small>";
}

// Génère le HTML d'une carte voyage (utilisée par index.php et catalogue.php)
function afficherCarte(array $voyage): string {
    $id    = urlencode($voyage['id']);
    $dest  = e($voyage['destination']);
    $pack  = e($voyage['pack']);
    $duree = (int) $voyage['duree_jours'];
    $desc  = e($voyage['description'] ?? '');
    $img   = e(!empty($voyage['image']) ? $voyage['image'] : 'images/default.jpg');
    $prix  = afficherDetailsPrix($voyage['prix'], $duree);
    $lien  = 'contact.php?destination=' . urlencode($voyage['destination']);

    // Si l'image n'existe pas encore, on affiche images/default.jpg
    $erreurImg = "this.onerror=null;this.src='images/default.jpg'";

    return <<<HTML
    <article class="carte">
        <div class="carte-image">
            <img src="$img" alt="$dest" loading="lazy" onerror="$erreurImg">
            <span class="badge badge-$pack">Pack $pack</span>
        </div>
        <div class="carte-corps">
            <h3><a href="destination.php?id=$id">$dest</a></h3>
            <p class="carte-duree">🕒 $duree jours</p>
            <p class="carte-desc">$desc</p>
            <div class="prix">$prix</div>
            <a href="$lien" class="btn btn-block">Réserver</a>
        </div>
    </article>
HTML;
}

// ---------- Messages de retour (stockés en session) ----------

// Enregistre un message : $type = 'succes' ou 'erreur'
function definirMessage(string $type, string $texte): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
}

// Lit le message puis l'efface.
function recupererMessage(): ?array {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']); 
    return $message;
}

// Génère le HTML du message 
function afficherMessage(?array $message): string {
    if ($message === null) {
        return '';
    }
    $classe = $message['type'] === 'succes' ? 'alerte-succes' : 'alerte-erreur';
    return '<div class="alerte ' . $classe . '">' . e($message['texte']) . '</div>';
}
// ---------- Cookie : dernier voyage consulté ----------
const COOKIE_DERNIER_VOYAGE = 'dernier_voyage';

// Écrit le cookie. À appeler AVANT tout affichage HTML (avant header.php)
function memoriserDernierVoyage(int $id): void {
    setcookie(COOKIE_DERNIER_VOYAGE, (string) $id, [
        'expires'  => time() + 30 * 24 * 3600,    // 30 jours
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,                       
        'samesite' => 'Lax',
    ]);
}

// Lit le cookie. Retourne un id valide, ou null si le cookie est absent ou falsifié
function lireDernierVoyage(): ?int {
    $valeur = $_COOKIE[COOKIE_DERNIER_VOYAGE] ?? null;
    if (!is_string($valeur)) {
        return null;
    }
    $id = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}