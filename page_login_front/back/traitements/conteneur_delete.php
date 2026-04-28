<?php
session_start();
require_once '../Http.php';

$id = $_GET['id'] ?? '';

if (!$id) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8081/conteneurs/' . $id,
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../conteneurs.php?succes=conteneur_supprime');
} else {
    header('Location: ../conteneurs.php?erreur=api');
}
exit;
