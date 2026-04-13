<?php
require_once 'Http.php';

$response = Http::get("http://localhost:8080/users", [], $_SESSION['token'] ?? null);
$users = $response['data']; //liste d'users


$nbUser = 0;  //----> nb de users
if (is_array($users)) {
    $nbUser = count($users);
}

//récup le nb de user avec le role 'pro'
$pro_count = 0;
if (is_array($users)) {
    foreach ($users as $u) {
        if (isset($u['role']) && $u['role'] == 'pro') {
            $pro_count++;
        }
    }
}

$response = Http::get("http://localhost:8080/objets", [], $_SESSION['token'] ?? null);
$objets = $response['data'];

$nbObjet = 0;  //----> nb d'objet
if (is_array($objets)) {
    $nbObjet = count($objets);
}


$derniers_inscrits = [];
if (is_array($users)) {
    // Trier les utilisateurs par date d'inscription (du plus récent au plus ancien)
    usort($users, function($a, $b) {
        $dateA = isset($a['date_inscription']) ? strtotime($a['date_inscription']) : 0;
        $dateB = isset($b['date_inscription']) ? strtotime($b['date_inscription']) : 0;
        return $dateB - $dateA;
    });

    $derniers_inscrits = array_slice($users, 0, 5);
}

// --- Objets en attente de validation (tri par titre croissant) ---
$objets_en_attente = [];
if (is_array($objets)) {
    foreach ($objets as $o) {
        if (($o['statut_validation'] ?? '') === 'en_attente') {
            $objets_en_attente[] = $o;
        }
    }
    usort($objets_en_attente, fn($a, $b) => strcasecmp($a['titre'] ?? '', $b['titre'] ?? ''));
}

// Map des utilisateurs par ID pour afficher le nom du déposant
$users_map = [];
if (is_array($users)) {
    foreach ($users as $u) {
        $users_map[$u['id_user'] ?? ''] = $u;
    }
}

// --- Conteneurs ---
$response_cont = Http::get("http://localhost:8080/conteneurs", [], $_SESSION['token'] ?? null);
$conteneurs = is_array($response_cont['data']) ? $response_cont['data'] : [];

// --- Dépôts actifs par conteneur (date_recuperation vide = objet encore en box) ---
$response_dep = Http::get("http://localhost:8080/depots", [], $_SESSION['token'] ?? null);
$tous_depots = is_array($response_dep['data']) ? $response_dep['data'] : [];

$depots_par_conteneur = [];
foreach ($conteneurs as $c) {
    $depots_par_conteneur[$c['id_box']] = 0;
}
foreach ($tous_depots as $dep) {
    $id_box = $dep['id_box'] ?? '';
    if (array_key_exists($id_box, $depots_par_conteneur) && empty($dep['date_recuperation'])) {
        $depots_par_conteneur[$id_box]++;
    }
}
