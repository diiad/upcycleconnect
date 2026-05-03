<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id       = trim($_GET['id']       ?? '');
$id_sujet = trim($_GET['id_sujet'] ?? '');

$retour = $id_sujet
    ? 'Location: ../forum.php?sujet=' . urlencode($id_sujet)
    : 'Location: ../forum.php';

if (empty($id)) {
    header($retour . '&erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/messages/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? $retour . '&succes=message_supprime'
    : $retour . '&erreur=api'
);
exit;
