<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../stripe_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../abonnement.php');
    exit;
}

$id_type_abo = trim($_POST['id_type_abo'] ?? '');
$libelle     = trim($_POST['libelle']     ?? 'Abonnement');
$prix        = (float)($_POST['prix']     ?? 0);
$id_user     = $_SESSION['id_user']       ?? '';

if (!$id_type_abo || !$id_user || $prix <= 0) {
    header('Location: ../abonnement.php?erreur=params');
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
                'product_data' => ['name' => 'Abonnement ' . $libelle . ' — 30 jours'],
            ],
            'quantity' => 1,
        ]],
        'mode'        => 'payment',
        'success_url' => $base_url . '/abonnement_succes.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => $base_url . '/abonnement.php',
        'metadata'    => [
            'id_type_abo' => $id_type_abo,
            'libelle'     => $libelle,
            'id_user'     => $id_user,
        ],
    ]);

    header('Location: ' . $session->url);
    exit;

} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: ../abonnement.php?erreur=stripe');
    exit;
}
