<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$titre       = trim($_POST['titre']        ?? '');
$contenu     = trim($_POST['contenu']      ?? '');
$type        = trim($_POST['type_article'] ?? '');
$date_publi  = trim($_POST['date_publi']   ?? date('Y-m-d'));

if (empty($titre) || empty($contenu) || empty($type)) {
    header('Location: ../articles.php?onglet=nouveau&erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8081/articles', [
    'titre'        => $titre,
    'contenu'      => $contenu,
    'type_article' => $type,
    'id_salarie'   => $_SESSION['id_user'] ?? '',
], [], $_SESSION['token'] ?? null);

if ($response['status'] === 201) {
    header('Location: ../articles.php?succes=cree');
} else {
    header('Location: ../articles.php?onglet=nouveau&erreur=api');
}
exit;
