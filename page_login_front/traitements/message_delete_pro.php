<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$id_message = trim($_GET['id']       ?? '');
$id_sujet   = trim($_GET['id_sujet'] ?? '');

if (empty($id_message)) {
    header('Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::delete(
    'http://localhost:8080/messages/' . urlencode($id_message),
    [],
    $token
);

header(!$r['error']
    ? 'Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&succes=supprime'
    : 'Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&erreur=api'
);
exit;
