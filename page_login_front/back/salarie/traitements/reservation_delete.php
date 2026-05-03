<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id          = trim($_GET['id']          ?? '');
$id_activite = trim($_GET['id_activite'] ?? '');

if (empty($id)) {
    header('Location: ../inscrits.php?id=' . urlencode($id_activite) . '&erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/reservations/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

header(!$response['error']
    ? 'Location: ../inscrits.php?id=' . urlencode($id_activite) . '&succes=desinscrit'
    : 'Location: ../inscrits.php?id=' . urlencode($id_activite) . '&erreur=api'
);
exit;
