<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id        = trim($_POST['id']        ?? '');
$id_projet = trim($_POST['id_projet'] ?? '');
$titre     = trim($_POST['titre']     ?? '');
$est_fait  = trim($_POST['est_fait']  ?? '0');

if (empty($id) || empty($id_projet)) {
    header('Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=champs');
    exit;
}

$response = Http::put('http://localhost:8080/etapes/' . urlencode($id), [
    'titre'    => $titre,
    'est_fait' => $est_fait === '1',
], [], $_SESSION['token']);

header(!$response['error']
    ? 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&succes=etape_cochee'
    : 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=api'
);
exit;
