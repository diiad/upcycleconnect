<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp   = $_POST['mdp']   ?? '';
    $roleSelectionne = $_POST['role'] ?? 'particulier';

    $response = Http::post('http://localhost:8081/login', [
        'email' => $email,
        'mdp'   => $mdp
    ]);

    if (!$response['error']) {
        $token = $response['data']['token'];
        $idUser = $response['data']['id_user'];

        $userResponse = Http::get('http://localhost:8081/users/' . $idUser, [], $token);
        $roleReel = $userResponse['data']['role'] ?? 'particulier';

        if ($roleSelectionne !== $roleReel) {
            if ($roleReel === 'pro') {
                $erreur = 'Cette adresse email correspond à un compte professionnel. Veuillez sélectionner "PROFESSIONNEL".';
            } elseif ($roleReel === 'particulier') {
                $erreur = 'Cette adresse email correspond à un compte particulier. Veuillez sélectionner "PARTICULIER".';
            } elseif ($roleReel === 'admin' || $roleReel === 'salarie') {
                $erreur = 'Cette adresse email correspond à un compte administrateur/salarié. Veuillez vous connecter via l\'espace dédié.';
            } else {
                $erreur = 'Rôle incorrect. Veuillez sélectionner le bon type de compte.';
            }
        } else {
            $_SESSION['token']   = $token;
            $_SESSION['id_user'] = $idUser;

            $redirections = [
                'particulier' => 'accueil_particulier.php',
                'pro'         => 'accueil_professionnel.php',
                'salarie'     => 'back/backoffice.php',
                'admin'       => 'back/backoffice.php'
            ];

            header('Location: ' . ($redirections[$roleReel] ?? 'accueil_particulier.php'));
            exit;
        }
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}