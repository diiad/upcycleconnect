<?php
session_start();
require_once __DIR__ . '/../Http.php';

$id          = trim($_POST['id']          ?? '');
$titre       = trim($_POST['titre']       ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($id) || empty($titre)) {
    header('Location: ../forum.php?erreur=champs');
    exit;
}

$response = Http::put('http://localhost:8080/forums/' . urlencode($id), [
    'titre'       => $titre,
    'description' => $description,
], [], $_SESSION['token'] ?? null);

header(!$response['error']
    ? 'Location: ../forum.php?succes=forum_modifie'
    : 'Location: ../forum.php?erreur=api'
);
exit;
