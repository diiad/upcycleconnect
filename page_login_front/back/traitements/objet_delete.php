<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../objets.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8081/objets/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../objets.php?succes=suppression');
} else {
    header('Location: ../objets.php?erreur=api');
}
exit;
