<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}

require_once 'vendor/autoload.php';
require_once 'stripe_config.php';
require_once 'back/Http.php';

$session_id = trim($_GET['session_id'] ?? '');
if (!$session_id) {
    header('Location: projets_professionnel.php');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    $stripe_session = \Stripe\Checkout\Session::retrieve($session_id);
} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: projets_professionnel.php?erreur=stripe');
    exit;
}

if ($stripe_session->payment_status !== 'paid') {
    header('Location: projets_professionnel.php?erreur=paiement_incomplet');
    exit;
}

$meta      = $stripe_session->metadata;
$id_projet = $meta['id_projet'] ?? '';
$titre     = $meta['titre']     ?? 'Projet';
$id_user   = $meta['id_user']   ?? $_SESSION['id_user'] ?? '';
$token     = $_SESSION['token'] ?? '';

// Activer la promotion 15 jours
$r = Http::put(
    "http://localhost:8080/projets/{$id_projet}/promo",
    ['promo' => 1, 'duree' => 15],
    [],
    $token
);

if (($r['status'] ?? 0) !== 200) {
    header('Location: projets_professionnel.php?erreur=api');
    exit;
}

// Créer la facture
Http::post('http://localhost:8080/factures', [
    'montant_ttc' => 5.00,
    'libelle'     => 'Promotion — ' . $titre,
    'id_user'     => $id_user,
], [], $token);

header('Location: projets_professionnel.php?succes=promo');
exit;
