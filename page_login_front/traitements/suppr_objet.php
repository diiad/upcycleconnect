<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['id_user']) || empty($_GET['id'])) {
    header('Location: ../annonces_particulier.php?erreur=api');
    exit;
}

$id_objet = $_GET['id'];

$response = Http::delete(
    'http://localhost:8081/objets/' . urlencode($id_objet),
    [],
    $_SESSION['token'] ?? null
);

if (!$response['error']) {
    header('Location: ../annonces_particulier.php?succes=suppression');
} else {
    header('Location: ../annonces_particulier.php?erreur=api');
}
exit;
