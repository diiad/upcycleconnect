<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    http_response_code(401); exit;
}

$id_projet = trim($_POST['id_projet'] ?? '');
if (!$id_projet) {
    header('Location: ../projets_professionnel.php');
    exit;
}

$token = $_SESSION['token'] ?? null;

// Récupérer le titre du projet pour le libellé de facture
$rProjet = Http::get("http://localhost:8080/projets/{$id_projet}", [], $token);
$titre_projet = $rProjet['data']['titre'] ?? 'Projet';

// Activer la promo 15 jours
$r = Http::put(
    "http://localhost:8080/projets/{$id_projet}/promo",
    ['promo' => 1, 'duree' => 15],
    [],
    $token
);

if (($r['status'] ?? 0) !== 200) {
    header('Location: ../payer_promo.php?id=' . urlencode($id_projet) . '&erreur=api');
    exit;
}

// Créer la facture de promotion
Http::post(
    "http://localhost:8080/factures",
    [
        'id_facture'   => sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)),
        'montant_ttc'  => 5.00,
        'libelle'      => 'Promotion — ' . $titre_projet,
        'id_user'      => $_SESSION['id_user'],
    ],
    [],
    $token
);

header('Location: ../projets_professionnel.php?succes=promo');
exit;
