<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../stripe_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    header('Location: ../publicites_professionnel.php');
    exit;
}

$id_pub = trim($_POST['id_pub'] ?? '');
$prix   = max(100, min(500, (float)($_POST['prix'] ?? 100)));

if (!$id_pub || $prix <= 0) {
    header('Location: ../publicites_professionnel.php?erreur=params');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$base_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']
    . dirname(dirname($_SERVER['PHP_SELF']));

try {
    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency'     => 'eur',
                'unit_amount'  => (int)round($prix * 100),
                'product_data' => ['name' => 'Publicité bannière — UpcycleConnect'],
            ],
            'quantity' => 1,
        ]],
        'mode'        => 'payment',
        'success_url' => $base_url . '/publicite_paiement_succes.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => $base_url . '/publicites_professionnel.php?erreur=annule',
        'metadata'    => [
            'id_pub'  => $id_pub,
            'prix'    => $prix,
            'id_user' => $_SESSION['id_user'] ?? '',
        ],
    ]);

    header('Location: ' . $session->url);
    exit;

} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: ../publicites_professionnel.php?erreur=stripe');
    exit;
}
