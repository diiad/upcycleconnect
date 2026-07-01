<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../stripe_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    header('Location: ../projets_professionnel.php');
    exit;
}

$id_projet = trim($_POST['id_projet'] ?? '');
if (!$id_projet) {
    header('Location: ../projets_professionnel.php');
    exit;
}

$token   = $_SESSION['token'] ?? null;
$rProjet = Http::get("http://localhost:8080/projets/{$id_projet}", [], $token);
$titre   = $rProjet['data']['titre'] ?? 'Projet';

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$base_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']
    . dirname(dirname($_SERVER['PHP_SELF']));

try {
    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency'     => 'eur',
                'unit_amount'  => 500,
                'product_data' => ['name' => 'Promotion 15 jours — ' . $titre],
            ],
            'quantity' => 1,
        ]],
        'mode'        => 'payment',
        'success_url' => $base_url . '/promo_paiement_succes.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => $base_url . '/payer_promo.php?id=' . urlencode($id_projet) . '&erreur=annule',
        'metadata'    => [
            'id_projet' => $id_projet,
            'titre'     => $titre,
            'id_user'   => $_SESSION['id_user'] ?? '',
        ],
    ]);

    header('Location: ' . $session->url);
    exit;

} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: ../payer_promo.php?id=' . urlencode($id_projet) . '&erreur=stripe');
    exit;
}
