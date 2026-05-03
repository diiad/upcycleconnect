<?php
session_start();
require_once __DIR__ . '/../Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../projets.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/projets/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? 'Location: ../projets.php?succes=supprime'
    : 'Location: ../projets.php?erreur=api'
);
exit;
