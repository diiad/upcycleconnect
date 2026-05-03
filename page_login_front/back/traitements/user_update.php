<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users.php');
    exit;
}

$id_user = $_POST['id_user'] ?? '';
$nom     = trim($_POST['nom'] ?? '');
$prenom  = trim($_POST['prenom'] ?? '');
$email   = trim($_POST['email'] ?? '');
$role    = $_POST['role'] ?? 'particulier';

if (empty($id_user) || empty($nom) || empty($prenom) || empty($email)) {
    header('Location: ../users.php?erreur=champs');
    exit;
}

$response = Http::put('http://localhost:8080/users/' . urlencode($id_user), [
    'nom'    => $nom,
    'prenom' => $prenom,
    'email'  => $email,
    'role'   => $role,
], [], $_SESSION['token'] ?? null);

if (!$response['error']) {
    header('Location: ../users.php?succes=modification');
} else {
    header('Location: ../users.php?erreur=api');
}
exit;
