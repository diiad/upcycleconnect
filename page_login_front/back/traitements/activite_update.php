<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id           = trim($_POST['id']           ?? '');
$titre        = trim($_POST['titre']        ?? '');
$description  = trim($_POST['description']  ?? '');
$date_str     = trim($_POST['date_activite'] ?? '');
$lieu         = trim($_POST['lieu']         ?? '');
$capacite     = trim($_POST['capacite_max'] ?? '');
$prix         = trim($_POST['prix']         ?? '0');
$type         = trim($_POST['type_activite'] ?? '');
$id_salarie   = $_SESSION['id_user'] ?? '';

if (empty($id) || empty($titre) || empty($date_str) || empty($type)) {
    header('Location: ../activites.php?erreur=champs');
    exit;
}

$body = [
    'titre'        => $titre,
    'description'  => $description,
    'date_activite'=> $date_str . ':00Z',
    'lieu'         => $lieu,
    'prix'         => (float)$prix,
    'type_activite'=> $type,
    'id_salarie'   => $id_salarie,
];
if ($capacite !== '') {
    $body['capacite_max'] = (int)$capacite;
}

$response = Http::put(
    'http://localhost:8080/activites/' . urlencode($id),
    $body,
    [],
    $_SESSION['token'] ?? null
);

if (!$response['error']) {
    header('Location: ../activites.php?succes=modifie');
} else {
    header('Location: ../activites.php?erreur=api');
}
exit;
