<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users.php');
    exit;
}

$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email'] ?? '');
$mdp    = $_POST['mdp'] ?? '';
$role   = $_POST['role'] ?? 'particulier';

if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
    header('Location: ../users.php?erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8080/users', [
    'nom'    => $nom,
    'prenom' => $prenom,
    'email'  => $email,
    'mdp'    => $mdp,
    'role'   => $role,
], [], $_SESSION['token'] ?? null);

if (!$response['error']) {
    header('Location: ../users.php?succes=creation');
} else {
    header('Location: ../users.php?erreur=api');
}
exit;
