<?php
session_start();
require_once '../Http.php';

$id_box   = $_POST['id_box']   ?? '';
$id_objet = $_POST['id_objet'] ?? '';

if (!$id_box || !$id_objet) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::post(
    'http://localhost:8081/depots',
    ['id_box' => $id_box, 'id_objet' => $id_objet],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 201) {
    // Le code ne contient que des lettres, chiffres et tirets → URL-safe sans encodage spécial
    $code = $response['data']['code_barre_unique'] ?? '';
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&succes=depot_cree&code=' . $code);
} else {
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&erreur=api');
}
exit;
