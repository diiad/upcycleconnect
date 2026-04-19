<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../abonnements.php?onglet=formules&erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/type-abonnements/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../abonnements.php?onglet=formules&succes=formule_supprimee');
} else {
    header('Location: ../abonnements.php?onglet=formules&erreur=api');
}
exit;
