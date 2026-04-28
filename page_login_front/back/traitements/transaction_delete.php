<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../transactions.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8081/transactions/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../transactions.php?onglet=transactions&succes=supprime');
} else {
    header('Location: ../transactions.php?onglet=transactions&erreur=api');
}
exit;
