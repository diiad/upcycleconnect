<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['id_user'])) {
    header('Location: ../annonces_particulier.php');
    exit;
}

$id_objet = trim($_POST['id_objet'] ?? '');
$id_box   = trim($_POST['id_box']   ?? '');

if (empty($id_objet) || empty($id_box)) {
    header('Location: ../annonces_particulier.php?erreur=depot_incomplet');
    exit;
}

$response = Http::post('http://localhost:8080/depots', [
    'id_objet' => $id_objet,
    'id_box'   => $id_box,
], [], $_SESSION['token'] ?? null);

if (!$response['error'] && !empty($response['data']['code_barre_unique'])) {
    $code      = urlencode($response['data']['code_barre_unique']);
    $id_depot  = urlencode($response['data']['id_depot']);
    $id_box_enc = urlencode($id_box);
    header('Location: ../annonces_particulier.php?succes=depot&code=' . $code . '&id_depot=' . $id_depot . '&id_box=' . $id_box_enc);
} else {
    header('Location: ../annonces_particulier.php?erreur=depot_api');
}
exit;
