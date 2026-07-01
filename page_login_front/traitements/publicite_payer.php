<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    http_response_code(401); exit;
}

$id_pub = trim($_POST['id_pub'] ?? '');
$prix   = max(100, min(500, (float)($_POST['prix'] ?? 100)));
if (!$id_pub) {
    header('Location: ../publicites_professionnel.php');
    exit;
}

$token = $_SESSION['token'] ?? null;

// Activer la publicité
$r = Http::put("http://localhost:8080/publicites/{$id_pub}/statut", ['statut' => 'active'], [], $token);

if (($r['status'] ?? 0) !== 200) {
    header('Location: ../publicites_professionnel.php?erreur=api');
    exit;
}

// Créer la facture avec le prix fixé par l'admin
Http::post('http://localhost:8080/factures', [
    'montant_ttc' => $prix,
    'libelle'     => 'Publicité bannière',
    'id_user'     => $_SESSION['id_user'],
], [], $token);

header('Location: ../publicites_professionnel.php?succes=paye');
