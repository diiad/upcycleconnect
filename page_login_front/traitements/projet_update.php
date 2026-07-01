<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id          = trim($_POST['id']          ?? '');
$titre       = trim($_POST['titre']       ?? '');
$description = trim($_POST['description'] ?? '');
$categorie   = trim($_POST['categorie']   ?? '');

if (empty($id) || empty($titre)) {
    header('Location: ../projets_professionnel.php?erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::put('http://localhost:8080/projets/' . urlencode($id), [
    'titre'       => $titre,
    'description' => $description,
    'categorie'   => $categorie,
    'id_user'     => $_SESSION['id_user'] ?? '',
], [], $token);

header(!$r['error']
    ? 'Location: ../projets_professionnel.php?projet=' . urlencode($id) . '&succes=projet_modifie'
    : 'Location: ../projets_professionnel.php?projet=' . urlencode($id) . '&erreur=api'
);
exit;
