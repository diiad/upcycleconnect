<?php
session_start();
require_once '../Http.php';

$id           = $_POST['id'] ?? '';
$localisation = trim($_POST['localisation'] ?? '');
$etat         = $_POST['etat'] ?? 'libre';

if (!$id || !$localisation) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::put(
    'http://localhost:8080/conteneurs/' . $id,
    ['localisation' => $localisation, 'etat' => $etat],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../conteneurs.php?succes=conteneur_modifie');
} else {
    header('Location: ../conteneurs.php?erreur=api');
}
exit;
