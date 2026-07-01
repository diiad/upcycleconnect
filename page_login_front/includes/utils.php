<?php

// Extrait $response['data'] en tableau, ou [] si absent/invalide.
// Remplace le pattern : is_array($r['data'] ?? null) ? $r['data'] : []
function safe_data(array $response): array {
    return is_array($response['data'] ?? null) ? $response['data'] : [];
}

// Classe CSS du badge de statut de validation.
function statut_css(string $statut): string {
    $s = strtolower($statut);
    if (str_contains($s, 'valid'))   return 'validee';
    if (str_contains($s, 'refus'))   return 'refus';
    if (str_contains($s, 'récup'))   return 'recupere';
    return 'en-attente';
}

// Label lisible pour un statut de validation.
function statut_label(string $statut): string {
    $s = strtolower($statut);
    if (str_contains($s, 'valid'))   return 'Validée';
    if (str_contains($s, 'refus'))   return 'Refusée';
    if (str_contains($s, 'récup'))   return 'Récupéré';
    if (str_contains($s, 'attente')) return 'En attente';
    return ucfirst($statut) ?: 'En attente';
}

// Formate une date ISO en dd/mm/YYYY, retourne '' si vide.
function fmt_date(string $date): string {
    return $date ? date('d/m/Y', strtotime($date)) : '';
}
?>