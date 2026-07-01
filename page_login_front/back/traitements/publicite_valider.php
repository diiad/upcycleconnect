<?php
session_start();
require_once __DIR__ . '/../Http.php';
require_once __DIR__ . '/../../traitements/session_info.php';

if (($user['role'] ?? '') !== 'admin') {
    http_response_code(403); exit;
}

$id_pub = trim($_POST['id_pub'] ?? '');
$action = trim($_POST['action'] ?? '');

if (!$id_pub || !in_array($action, ['valider', 'refuser', 'supprimer'])) {
    header('Location: ../publicites.php');
    exit;
}

if ($action === 'supprimer') {
    $r = Http::delete("http://localhost:8080/publicites/{$id_pub}", [], $_SESSION['token']);
    $ok = ($r['status'] ?? 0) === 200;
    header('Location: ../publicites.php?' . ($ok ? 'succes=supprimee' : 'erreur=api'));
    exit;
}

if ($action === 'valider') {
    $prix = max(100, min(500, (float)($_POST['prix'] ?? 100)));
    $r    = Http::put("http://localhost:8080/publicites/{$id_pub}/statut", ['statut' => 'validee', 'prix' => $prix], [], $_SESSION['token']);
} else {
    $r = Http::put("http://localhost:8080/publicites/{$id_pub}/statut", ['statut' => 'refusee'], [], $_SESSION['token']);
}
$ok = ($r['status'] ?? 0) === 200;
$statut = $action === 'valider' ? 'validee' : 'refusee';
header('Location: ../publicites.php?' . ($ok ? "succes={$statut}" : 'erreur=api'));
