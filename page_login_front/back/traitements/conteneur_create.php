<?php
session_start();
require_once '../Http.php';

$localisation = trim($_POST['localisation'] ?? '');
$etat         = $_POST['etat'] ?? 'libre';

if (!$localisation) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::post(
    'http://localhost:8081/conteneurs',
    ['localisation' => $localisation, 'etat' => $etat],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 201) {
    header('Location: ../conteneurs.php?succes=conteneur_cree');
} else {
    header('Location: ../conteneurs.php?erreur=api');
}
exit;
