<?php
session_start();
require_once __DIR__ . '/../../Http.php';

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

header(!$response['error']
    ? 'Location: ../articles.php?succes=supprime'
    : 'Location: ../articles.php?erreur=api'
);
exit;
