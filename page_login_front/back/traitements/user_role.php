<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id_user = $_GET['id'] ?? '';
$new_role = $_GET['role'] ?? '';

if (empty($id_user) || empty($new_role)) {
    header('Location: ../users.php?erreur=api');
    exit;
}


$current = Http::get('http://localhost:8081/users/' . urlencode($id_user), [], $_SESSION['token'] ?? null);
$userData = $current['data'] ?? null;

if (!$userData) {
    header('Location: ../users.php?erreur=api');
    exit;
}

// maj du rôle
$response = Http::put('http://localhost:8081/users/' . urlencode($id_user), [
    'nom'    => $userData['nom'] ?? '',
    'prenom' => $userData['prenom'] ?? '',
    'email'  => $userData['email'] ?? '',
    'role'   => $new_role,
], [], $_SESSION['token'] ?? null);

if (!$response['error']) {
    header('Location: ../users.php?succes=modification');
} else {
    header('Location: ../users.php?erreur=api');
}
exit;
