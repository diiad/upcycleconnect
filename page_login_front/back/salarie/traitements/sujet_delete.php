<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id       = trim($_GET['id']       ?? '');
$id_forum = trim($_GET['id_forum'] ?? '');

$retour = $id_forum
    ? 'Location: ../forum.php?forum=' . urlencode($id_forum)
    : 'Location: ../forum.php';

if (empty($id)) {
    header($retour . '&erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/sujets/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? $retour . '&succes=sujet_supprime'
    : $retour . '&erreur=api'
);
exit;
