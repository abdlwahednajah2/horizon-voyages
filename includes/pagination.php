<?php
// includes/pagination.php : liens « Précédent 1 2 3 Suivant »

// Calcule la page courante (validée), le nombre de pages et le décalage OFFSET
function calculerPagination(int $total, int $parPage): array {
    $totalPages = max(1, (int) ceil($total / $parPage));

    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($page === false) {
        $page = 1;
    }
    $page = min($page, $totalPages); // ?page=999 → dernière page

    return [
        'page'       => $page,
        'totalPages' => $totalPages,
        'offset'     => ($page - 1) * $parPage,
    ];
}

// $params = autres paramètres à garder dans les liens (categorie, q...)
function afficherPagination(int $page, int $totalPages, array $params = []): string {
    if ($totalPages <= 1) {
        return ''; // une seule page : pas de liens
    }

    $lien = function (int $p) use ($params): string {
        return '?' . e(http_build_query(array_merge($params, ['page' => $p])));
    };

    $html = '<nav class="pagination" aria-label="Pagination">';

    if ($page > 1) {
        $html .= '<a href="' . $lien($page - 1) . '">&laquo; Précédent</a>';
    }
    for ($i = 1; $i <= $totalPages; $i++) {
        $html .= ($i === $page)
            ? '<span class="actif">' . $i . '</span>'
            : '<a href="' . $lien($i) . '">' . $i . '</a>';
    }
    if ($page < $totalPages) {
        $html .= '<a href="' . $lien($page + 1) . '">Suivant &raquo;</a>';
    }

    return $html . '</nav>';
}