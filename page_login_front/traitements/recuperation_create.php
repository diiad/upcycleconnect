<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../accueil_professionnel.php');
    exit;
}

$id_depot = trim($_POST['id_depot'] ?? '');
$id_box   = trim($_POST['id_box']   ?? '');
$code     = trim($_POST['code']     ?? '');
$titre    = trim($_POST['titre']    ?? 'Objet');
$id_user  = $_SESSION['id_user']    ?? '';

if (!$id_depot || !$code || !$id_user) {
    header('Location: ../accueil_professionnel.php?erreur=params');
    exit;
}

$response = Http::post(
    'http://localhost:8080/recuperations-pending',
    [
        'id_depot'    => $id_depot,
        'id_user_pro' => $id_user,
        'titre'       => $titre,
        'code'        => $code,
        'id_box'      => $id_box,
    ],
    [],
    $_SESSION['token'] ?? null
);

if (($response['status'] ?? 0) !== 201) {
    // deja en attente → redir quand meme
    if (($response['status'] ?? 0) === 500) {
        header('Location: ../recuperation_confirmation.php?code=' . urlencode($code) . '&titre=' . urlencode($titre) . '&id_depot=' . urlencode($id_depot) . '&id_box=' . urlencode($id_box));
        exit;
    }
    header('Location: ../accueil_professionnel.php?erreur=api');
    exit;
}

$id_recup = $response['data']['id_recup'] ?? '';
header('Location: ../recuperation_confirmation.php?code=' . urlencode($code) . '&titre=' . urlencode($titre) . '&id_depot=' . urlencode($id_depot) . '&id_box=' . urlencode($id_box) . '&id_recup=' . urlencode($id_recup));
exit;
