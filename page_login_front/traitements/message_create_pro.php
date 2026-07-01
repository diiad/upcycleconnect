<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$contenu  = trim($_POST['contenu']  ?? '');
$id_sujet = trim($_POST['id_sujet'] ?? '');
$id_user  = $_SESSION['id_user'] ?? '';
$token    = $_SESSION['token']   ?? null;

if (empty($contenu) || empty($id_sujet) || empty($id_user)) {
    header('Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&erreur=champs');
    exit;
}

$r = Http::post('http://localhost:8080/messages', [
    'contenu'  => $contenu,
    'id_user'  => $id_user,
    'id_sujet' => $id_sujet,
], [], $token);

header($r['status'] === 201
    ? 'Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&succes=envoye'
    : 'Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&erreur=api'
);
exit;
