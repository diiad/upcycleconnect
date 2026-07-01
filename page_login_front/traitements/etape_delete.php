<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id        = trim($_GET['id']        ?? '');
$id_projet = trim($_GET['id_projet'] ?? '');

if (empty($id)) {
    header('Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::delete('http://localhost:8080/etapes/' . urlencode($id), [], $token);

header(!$r['error']
    ? 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&succes=etape_supprimee'
    : 'Location: ../projets_professionnel.php?projet=' . urlencode($id_projet) . '&erreur=api'
);
exit;
