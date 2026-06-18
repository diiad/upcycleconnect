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
    header('Location: abonnement.php');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);
} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: abonnement.php?erreur=stripe');
    exit;
}

if ($session->payment_status !== 'paid') {
    header('Location: abonnement.php?erreur=paiement_incomplet');
    exit;
}

$meta        = $session->metadata;
$id_type_abo = $meta['id_type_abo'] ?? '';
$libelle_abo = $meta['libelle']     ?? 'Abonnement';
$prix_abo    = (float)($meta['prix'] ?? ($session->amount_total / 100));
$id_user     = $meta['id_user']     ?? $_SESSION['id_user'] ?? '';
$token       = $_SESSION['token']   ?? '';

$rep = Http::post(
    'http://localhost:8080/abonnements',
    [
        'id_user_pro' => $id_user,
        'id_type_abo' => $id_type_abo,
        'date_debut'  => date('Y-m-d\TH:i:s\Z'),
        'date_fin'    => date('Y-m-d\TH:i:s\Z', strtotime('+30 days')),
    ],
    [],
    $token
);

if (($rep['status'] ?? 0) === 201) {
    $id_abo = $rep['data']['id_abo'] ?? '';
    if ($id_abo) {
        Http::post('http://localhost:8080/factures', [
            'montant_ttc'   => $prix_abo,
            'libelle'       => 'Abonnement — ' . $libelle_abo,
            'id_abonnement' => $id_abo,
        ], [], $token);
    }
    header('Location: abonnement.php?succes=abo');
} else {
    header('Location: abonnement.php?erreur=api');
}
exit;
