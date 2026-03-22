<?php
require_once 'Http.php';

$response = Http::get("http://localhost:8080/users");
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

$response = Http::get("http://localhost:8080/objets");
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
