<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

if (empty($_GET['id'])) {
    header('Location: ../users.php?erreur=api');
    exit;
}

$id_user = $_GET['id'];

$response = Http::delete(
    'http://localhost:8081/users/' . urlencode($id_user),
    [],
    $_SESSION['token'] ?? null
);

if (!$response['error']) {
    header('Location: ../users.php?succes=suppression');
} else {
    header('Location: ../users.php?erreur=api');
}
exit;
