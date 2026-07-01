<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
require_once __DIR__ . '/../lang/lang.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp   = $_POST['mdp']   ?? '';

    $rLogin = Http::post('http://localhost:8080/login', [
        'email' => $email,
        'mdp'   => $mdp
    ]);

    if (!$rLogin['error']) {
        $_SESSION['token']   = $rLogin['data']['token'];
        $_SESSION['id_user'] = $rLogin['data']['id_user'];

        $rUser      = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'], [], $_SESSION['token']);
        $role       = $rUser['data']['role']        ?? 'particulier';
        $tutorielVu = $rUser['data']['tutoriel_vu'] ?? 0;
        $_SESSION['role'] = $role;

        if ($role === 'particulier' && $tutorielVu == 0) {
            header('Location: tutoriel.php');
            exit;
        }

        $redirections = [
            'particulier' => 'accueil_particulier.php',
            'pro'         => 'accueil_professionnel.php',
            'salarie'     => 'back/salarie/dashboard.php',
            'admin'       => 'back/backoffice.php'
        ];

        header('Location: ' . ($redirections[$role] ?? 'accueil_particulier.php'));
        exit;
    } else {
        $erreur = __('login_erreur');
    }
}
