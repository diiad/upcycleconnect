<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$titre      = trim($_POST['titre']       ?? '');
$description = trim($_POST['description'] ?? '');
$categorie  = trim($_POST['categorie']   ?? '');

if (empty($titre)) {
    header('Location: ../projets_professionnel.php?erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::post('http://localhost:8080/projets', [
    'titre'       => $titre,
    'description' => $description,
    'categorie'   => $categorie,
    'id_user'     => $_SESSION['id_user'] ?? '',
], [], $token);

header(!$r['error']
    ? 'Location: ../projets_professionnel.php?succes=projet_cree'
    : 'Location: ../projets_professionnel.php?erreur=api'
);
exit;
