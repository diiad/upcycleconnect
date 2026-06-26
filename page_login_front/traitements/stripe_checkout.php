<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../stripe_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../accueil_professionnel.php');
    exit;
}

$id_depot = trim($_POST['id_depot'] ?? '');
$id_objet = trim($_POST['id_objet'] ?? '');
$id_box   = trim($_POST['id_box']   ?? '');
$code     = trim($_POST['code']     ?? '');
$titre    = trim($_POST['titre']    ?? 'Objet');
$prix     = (float)($_POST['prix']  ?? 0);
$id_user  = $_SESSION['id_user']    ?? '';
$token    = $_SESSION['token']      ?? '';

if (!$id_depot || !$code || !$id_user || $prix <= 0) {
    header('Location: ../accueil_professionnel.php?erreur=params');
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
                'product_data' => ['name' => $titre],
            ],
            'quantity' => 1,
        ]],
        'mode'        => 'payment',
        'success_url' => $base_url . '/paiement_succes.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => $base_url . '/paiement_simulation.php?id_depot=' . urlencode($id_depot)
                         . '&id_box=' . urlencode($id_box)
                         . '&code='   . urlencode($code)
                         . '&titre='  . urlencode($titre)
                         . '&prix='   . urlencode($prix),
        'metadata' => [
            'id_depot'  => $id_depot,
            'id_objet'  => $id_objet,
            'id_box'    => $id_box,
            'code'      => $code,
            'titre'     => $titre,
            'id_user'   => $id_user,
        ],
    ]);

    header('Location: ' . $session->url);
    exit;

} catch (\Stripe\Exception\ApiErrorException $e) {
    header('Location: ../paiement_simulation.php?id_depot=' . urlencode($id_depot)
        . '&id_box=' . urlencode($id_box)
        . '&code='   . urlencode($code)
        . '&titre='  . urlencode($titre)
        . '&prix='   . urlencode($prix)
        . '&erreur=stripe');
    exit;
}
