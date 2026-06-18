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
    header('Location: accueil_professionnel.php');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);
} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: accueil_professionnel.php?erreur=stripe');
    exit;
}

if ($session->payment_status !== 'paid') {
    header('Location: accueil_professionnel.php?erreur=paiement_incomplet');
    exit;
}

$meta     = $session->metadata;
$id_depot = $meta['id_depot'] ?? '';
$id_objet = $meta['id_objet'] ?? '';
$id_box   = $meta['id_box']   ?? '';
$code     = $meta['code']     ?? '';
$titre    = $meta['titre']    ?? 'Objet';
$id_user  = $meta['id_user']  ?? $_SESSION['id_user'] ?? '';
$token    = $_SESSION['token'] ?? '';

$response = Http::post(
    'http://localhost:8080/recuperations-pending',
    [
        'id_depot'    => $id_depot,
        'id_user_pro' => $id_user,
        'titre'       => $titre,
        'code'        => $code,
        'id_box'      => $id_box,
    ],
    [],
    $token
);

if (($response['status'] ?? 0) === 429) {
    header('Location: accueil_professionnel.php?erreur=quota_depasse');
    exit;
}

$id_recup = $response['data']['id_recup'] ?? '';

// fallback : récupère id_objet depuis le dépôt si absent des metadata
if (!$id_objet && $id_depot) {
    $rDepot   = Http::get('http://localhost:8080/depots/' . $id_depot, [], $token);
    $id_objet = $rDepot['data']['id_objet'] ?? '';
}

$montant = $session->amount_total / 100;

// Récupère le taux de commission de la formule du pro (fallback 5% si pas d'abo actif)
$rAbo   = Http::get('http://localhost:8080/users/' . $id_user . '/abonnement-actif', [], $token);
$taux   = (float)($rAbo['data']['taux_commission'] ?? 5.0) / 100;

if ($id_objet) {
    $rTrans = Http::post('http://localhost:8080/transactions', [
        'montant'     => $montant,
        'commission'  => round($montant * $taux, 2),
        'id_objet'    => $id_objet,
        'id_acheteur' => $id_user,
    ], [], $token);

    $id_transaction = $rTrans['data']['id_transaction'] ?? '';
    if ($id_transaction) {
        Http::post('http://localhost:8080/factures', [
            'montant_ttc'    => $montant,
            'libelle'        => 'Achat — ' . $titre,
            'id_transaction' => $id_transaction,
        ], [], $token);
    }
}

header('Location: recuperation_confirmation.php'
    . '?code='     . urlencode($code)
    . '&titre='    . urlencode($titre)
    . '&id_depot=' . urlencode($id_depot)
    . '&id_box='   . urlencode($id_box)
    . '&id_recup=' . urlencode($id_recup)
    . '&confirme=1');
exit;
