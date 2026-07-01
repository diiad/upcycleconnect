<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['id_user']) || empty($_GET['id'])) {
    header('Location: ../annonces_particulier.php?erreur=api');
    exit;
}

$id_objet = $_GET['id'];

$token = $_SESSION['token'] ?? null;

$r = Http::delete(
    'http://localhost:8080/objets/' . urlencode($id_objet),
    [],
    $token
);

if (!$r['error']) {
    header('Location: ../annonces_particulier.php?succes=suppression');
} else {
    header('Location: ../annonces_particulier.php?erreur=api');
}
exit;
