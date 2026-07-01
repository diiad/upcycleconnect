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
    header('Location: publicites_professionnel.php');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    $stripe_session = \Stripe\Checkout\Session::retrieve($session_id);
} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: publicites_professionnel.php?erreur=stripe');
    exit;
}

if ($stripe_session->payment_status !== 'paid') {
    header('Location: publicites_professionnel.php?erreur=paiement_incomplet');
    exit;
}

$meta    = $stripe_session->metadata;
$id_pub  = $meta['id_pub']  ?? '';
$prix    = (float)($meta['prix']   ?? 0);
$id_user = $meta['id_user'] ?? $_SESSION['id_user'] ?? '';
$token   = $_SESSION['token'] ?? '';

// Activer la publicité
$r = Http::put("http://localhost:8080/publicites/{$id_pub}/statut", ['statut' => 'active'], [], $token);

if (($r['status'] ?? 0) !== 200) {
    header('Location: publicites_professionnel.php?erreur=api');
    exit;
}

// Créer la facture
Http::post('http://localhost:8080/factures', [
    'montant_ttc' => $prix,
    'libelle'     => 'Publicité bannière',
    'id_user'     => $id_user,
], [], $token);

header('Location: publicites_professionnel.php?succes=paye');
exit;
