<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header('Location: ../configuration.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8081/type-abonnements/' . urlencode($id),
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200 || $response['status'] === 204) {
    header('Location: ../configuration.php?succes=abo_supprime');
} else {
    header('Location: ../configuration.php?erreur=api');
}
exit;
