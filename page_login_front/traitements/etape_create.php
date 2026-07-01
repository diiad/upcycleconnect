<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id_projet = trim($_POST['id_projet'] ?? '');
$titre     = trim($_POST['titre']     ?? '');

if (empty($id_projet) || empty($titre)) {
    header('Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::post('http://localhost:8080/etapes', [
    'id_projet' => $id_projet,
    'titre'     => $titre,
    'ordre'     => 0,
], [], $token);

header(!$r['error']
    ? 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&succes=etape_ajoutee'
    : 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=api'
);
exit;
