<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$titre       = trim($_POST['titre']       ?? '');
$description = trim($_POST['description'] ?? '');

if (empty($titre)) {
    header('Location: ../forum.php?erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8080/forums', [
    'titre'       => $titre,
    'description' => $description,
], [], $_SESSION['token'] ?? null);

header($response['status'] === 201
    ? 'Location: ../forum.php?succes=forum_cree'
    : 'Location: ../forum.php?erreur=api'
);
exit;
