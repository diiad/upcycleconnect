<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$nom    = trim($_POST['nom']    ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email']  ?? '');
$mdp    = $_POST['mdp']         ?? '';
$role   = $_POST['role']        ?? 'particulier';

if (!$nom || !$prenom || !$email || !$mdp) {
    header('Location: ../index.php?erreur_inscription=champs#inscription');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../index.php?erreur_inscription=email#inscription');
    exit;
}

if (strlen($mdp) < 6) {
    header('Location: ../index.php?erreur_inscription=mdp#inscription');
    exit;
}

$roles_autorises = ['particulier', 'pro'];
if (!in_array($role, $roles_autorises)) {
    $role = 'particulier';
}

$response = Http::post(
    'http://localhost:8081/users',
    [
        'nom'    => $nom,
        'prenom' => $prenom,
        'email'  => $email,
        'mdp'    => $mdp,
        'role'   => $role,
    ]
);

if ($response['status'] === 409) {
    header('Location: ../index.php?erreur_inscription=email_exists#inscription');
    exit;
}

if ($response['status'] === 201) {
    header('Location: ../index.php?succes=inscrit');
} else {
    header('Location: ../index.php?erreur_inscription=api#inscription');
}
exit;