<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../activites.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/activites/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? 'Location: ../activites.php?succes=supprime'
    : 'Location: ../activites.php?erreur=api'
);
exit;
