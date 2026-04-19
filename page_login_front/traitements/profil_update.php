<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

// Page de retour autorisée selon le rôle
$pages_autorisees = ['profil_particulier.php', 'profil_professionnel.php'];
$retour = in_array($_POST['retour'] ?? '', $pages_autorisees)
    ? $_POST['retour']
    : 'profil_particulier.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../' . $retour);
    exit;
}

$nom    = trim($_POST['nom']    ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email']  ?? '');

if (!$nom || !$prenom || !$email) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

$response = Http::put(
    'http://localhost:8080/users/' . $_SESSION['id_user'],
    [
        'nom'    => $nom,
        'prenom' => $prenom,
        'email'  => $email,
        'role'   => $_SESSION['role'] ?? 'particulier',
    ],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../' . $retour . '?succes=profil');
} else {
    header('Location: ../' . $retour . '?erreur=api');
}
exit;
