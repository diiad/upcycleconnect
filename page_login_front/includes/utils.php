<?php

// Retourne $response['data'] en tableau, ou [] si absent/invalide.
// Remplace le pattern répété : is_array($r['data'] ?? null) ? $r['data'] : []
function safe_data(array $response): array {
    return is_array($response['data'] ?? null) ? $response['data'] : [];
}

// Convertit un statut de validation en classe CSS.
// Utilisé pour coloriser les badges d'objets dans les vues.
function statut_css(string $statut): string {
    return match(true) {
        str_contains($statut, 'valid')  => 'dispo',
        str_contains($statut, 'refus')  => 'alerte',
        str_contains($statut, 'attente') => 'en-cours',
        default                          => 'en-cours',
    };
}

// Formate une date ISO en dd/mm/YYYY, retourne '' si vide.
function fmt_date(string $date): string {
    return $date ? date('d/m/Y', strtotime($date)) : '';
}
