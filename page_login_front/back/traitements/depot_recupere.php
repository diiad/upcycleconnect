<?php
session_start();
require_once '../Http.php';

$id_depot = $_GET['id_depot'] ?? '';
$id_box   = $_GET['id_box']   ?? '';

if (!$id_depot || !$id_box) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::put(
    'http://localhost:8081/depots/' . $id_depot,
    [
        'id_box'            => $id_box,
        'date_recuperation' => date('Y-m-d\TH:i:s\Z'),
    ],
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&succes=depot_recupere');
} else {
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&erreur=api');
}
exit;
