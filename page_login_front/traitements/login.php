<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp   = $_POST['mdp']   ?? '';

    $response = Http::request('http://localhost:8080/login', 'GET', [
        'email' => $email,
        'mdp'   => $mdp
    ]);

    if (!$response['error']) {
        $_SESSION['token']   = $response['data']['token'];
        $_SESSION['id_user'] = $response['data']['id_user'];

        $userResponse = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'], [], $_SESSION['token']);
        $role = $userResponse['data']['role'] ?? 'particulier';

        $redirections = [
            'particulier' => 'accueil_particulier.php',
            'pro'         => 'accueil_professionnel.php',
            'salarie'     => 'accueil_salarie.php',
            'admin'       => 'back/backoffice.php'
        ];

        header('Location: ' . ($redirections[$role] ?? 'accueil_particulier.php'));
        exit;
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}
