<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../articles.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/articles/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../articles.php?succes=supprime');
} else {
    header('Location: ../articles.php?erreur=api');
}
exit;
