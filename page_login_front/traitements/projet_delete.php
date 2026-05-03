<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../projets_professionnel.php?erreur=champs');
    exit;
}

$response = Http::delete('http://localhost:8080/projets/' . urlencode($id), [], $_SESSION['token']);

header(!$response['error']
    ? 'Location: ../projets_professionnel.php?succes=supprime'
    : 'Location: ../projets_professionnel.php?erreur=api'
);
exit;
