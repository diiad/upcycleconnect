<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../forum.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/forums/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? 'Location: ../forum.php?succes=forum_supprime'
    : 'Location: ../forum.php?erreur=api'
);
exit;
