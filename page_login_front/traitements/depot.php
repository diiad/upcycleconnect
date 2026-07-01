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

$token = $_SESSION['token'] ?? null;

$r = Http::post('http://localhost:8080/depots', [
    'id_objet' => $id_objet,
    'id_box'   => $id_box,
], [], $token);

if (!$r['error'] && !empty($r['data']['code_barre_unique'])) {
    $code      = urlencode($r['data']['code_barre_unique']);
    $id_depot  = urlencode($r['data']['id_depot']);
    $id_box_enc = urlencode($id_box);
    header('Location: ../annonces_particulier.php?succes=depot&code=' . $code . '&id_depot=' . $id_depot . '&id_box=' . $id_box_enc);
} else {
    header('Location: ../annonces_particulier.php?erreur=depot_api');
}
exit;
