<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

// Détermine la page d'origine pour la redirection
$retour = $_POST['retour'] ?? 'evenements_particulier.php';
$pages_autorisees = ['evenements_particulier.php', 'formations_particulier.php'];
if (!in_array($retour, $pages_autorisees)) $retour = 'evenements_particulier.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../' . $retour);
    exit;
}

if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id_activite = trim($_POST['id_activite'] ?? '');

if (empty($id_activite)) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8080/reservations', [
    'id_user'     => $_SESSION['id_user'],
    'id_activite' => $id_activite,
], [], $_SESSION['token']);

if (($response['status'] ?? 0) === 201) {
    header('Location: ../' . $retour . '?succes=inscrit');
} else {
    header('Location: ../' . $retour . '?erreur=api');
}
exit;
