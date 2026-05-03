<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$nom         = trim($_POST['nom']         ?? '');
$prix        = trim($_POST['prix']        ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($nom) || $prix === '') {
    header('Location: ../abonnements.php?onglet=formules&erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8080/type-abonnements', [
    'libelle'     => $nom,
    'nom'         => $nom,
    'prix'        => (float)$prix,
    'description' => $description,
], [], $_SESSION['token'] ?? null);

if ($response['status'] === 201) {
    header('Location: ../abonnements.php?onglet=formules&succes=formule_creee');
} else {
    header('Location: ../abonnements.php?onglet=formules&erreur=api');
}
exit;
