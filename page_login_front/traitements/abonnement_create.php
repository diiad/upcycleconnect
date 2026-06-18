<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../abonnement.php');
    exit;
}

$id_type_abo = trim($_POST['id_type_abo'] ?? '');
$id_user     = $_SESSION['id_user'] ?? '';
$token       = $_SESSION['token']   ?? '';

if (!$id_type_abo || !$id_user || !$token) {
    header('Location: ../abonnement.php?erreur=api');
    exit;
}

$date_debut = date('Y-m-d\TH:i:s\Z');
$date_fin   = date('Y-m-d\TH:i:s\Z', strtotime('+30 days'));

$rep = Http::post(
    'http://localhost:8080/abonnements',
    [
        'id_user_pro'  => $id_user,
        'id_type_abo'  => $id_type_abo,
        'date_debut'   => $date_debut,
        'date_fin'     => $date_fin,
    ],
    [],
    $token
);

if (($rep['status'] ?? 0) === 201) {
    header('Location: ../abonnement.php?succes=abo');
} else {
    header('Location: ../abonnement.php?erreur=api');
}
exit;
