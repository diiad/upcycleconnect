<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../professionnels.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/abonnements/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../professionnels.php?succes=abo_supprime');
} else {
    header('Location: ../professionnels.php?erreur=api');
}
exit;
