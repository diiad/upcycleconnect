<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$libelle     = trim($_POST['libelle']     ?? '');
$prix        = trim($_POST['prix']        ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($libelle) || $prix === '') {
    header('Location: ../configuration.php?erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8081/type-abonnements', [
    'libelle'     => $libelle,
    'prix'        => (float)$prix,
    'description' => $description,
], [], $_SESSION['token'] ?? null);

if ($response['status'] === 201) {
    header('Location: ../configuration.php?succes=abo_cree');
} else {
    header('Location: ../configuration.php?erreur=api');
}
exit;
