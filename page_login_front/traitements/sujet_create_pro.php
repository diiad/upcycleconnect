<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$titre    = trim($_POST['titre']    ?? '');
$id_forum = trim($_POST['id_forum'] ?? '');
$id_user  = $_SESSION['id_user'] ?? '';
$token    = $_SESSION['token']   ?? null;

if (empty($titre) || empty($id_forum) || empty($id_user)) {
    header('Location: ../forum_professionnel.php?forum=' . urlencode($id_forum) . '&erreur=champs');
    exit;
}

$r = Http::post('http://localhost:8080/sujets', [
    'titre'    => $titre,
    'id_user'  => $id_user,
    'id_forum' => $id_forum,
], [], $token);

if ($r['status'] === 201) {
    $id_sujet = $r['data']['id_sujet'] ?? '';
    header('Location: ../sujet_professionnel.php?id=' . urlencode($id_sujet) . '&succes=cree');
} else {
    header('Location: ../forum_professionnel.php?forum=' . urlencode($id_forum) . '&erreur=api');
}
exit;
