<?php
session_start();
require_once '../Http.php';

$id_depot = $_GET['id_depot'] ?? '';
$id_box   = $_GET['id_box']   ?? '';

if (!$id_depot) {
    header('Location: ../conteneurs.php?erreur=champs');
    exit;
}

$response = Http::delete(
    'http://localhost:8080/depots/' . $id_depot,
    [],
    $_SESSION['token'] ?? null
);

if ($response['status'] === 200) {
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&succes=depot_supprime');
} else {
    header('Location: ../conteneurs.php?voir_depots=' . $id_box . '&erreur=api');
}
exit;
