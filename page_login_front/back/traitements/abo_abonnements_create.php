<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id_user_pro = trim($_POST['id_user_pro']       ?? '');
$id_type_abo = trim($_POST['id_type_abo'] ?? '');
$date_debut  = trim($_POST['date_debut']         ?? '');
$date_fin    = trim($_POST['date_fin']           ?? '');

if (empty($id_user_pro) || empty($id_type_abo) || empty($date_debut) || empty($date_fin)) {
    header('Location: ../abonnements.php?onglet=nouveau&erreur=champs');
    exit;
}

$response = Http::post('http://localhost:8081/abonnements', [
    'id_user_pro' => $id_user_pro,
    'id_type_abo' => $id_type_abo,
    'date_debut'  => $date_debut . 'T00:00:00Z',
    'date_fin'    => $date_fin   . 'T00:00:00Z',
], [], $_SESSION['token'] ?? null);

if ($response['status'] === 201) {
    header('Location: ../abonnements.php?succes=cree');
} else {
    header('Location: ../abonnements.php?onglet=nouveau&erreur=api');
}
exit;
