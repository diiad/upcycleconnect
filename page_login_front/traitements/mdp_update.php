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

$mdp         = $_POST['mdp']         ?? '';
$mdp_confirm = $_POST['mdp_confirm'] ?? '';

if (!$mdp || !$mdp_confirm) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

if ($mdp !== $mdp_confirm) {
    header('Location: ../' . $retour . '?erreur=mdp');
    exit;
}

if (strlen($mdp) < 6) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

// Récupérer les infos actuelles de l'utilisateur
$rUser = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'], [], $_SESSION['token'] ?? null);
$user  = $rUser['data'] ?? [];

$response = Http::put(
    'http://localhost:8080/users/' . $_SESSION['id_user'],
    [
        'nom'    => $user['nom']    ?? '',
        'prenom' => $user['prenom'] ?? '',
        'email'  => $user['email']  ?? '',
        'role'   => $user['role']   ?? 'particulier',
        'mdp'    => $mdp,
    ],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../' . $retour . '?succes=mdp');
} else {
    header('Location: ../' . $retour . '?erreur=api');
}
exit;
