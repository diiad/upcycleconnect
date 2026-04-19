<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['id_user'])) {
    header('Location: ../annonces_particulier.php');
    exit;
}

$id_depot = trim($_POST['id_depot'] ?? '');
$id_box   = trim($_POST['id_box']   ?? '');
$code     = trim($_POST['code']     ?? '');
$token    = $_SESSION['token'] ?? null;

if (empty($id_depot) || empty($id_box)) {
    header('Location: ../annonces_particulier.php?erreur=api');
    exit;
}

// 1. Récupérer le dépôt actuel
$depotResp = Http::get("http://localhost:8080/depots/{$id_depot}", [], $token);
$depot = $depotResp['data'] ?? null;

if (!$depot) {
    header('Location: ../annonces_particulier.php?erreur=api');
    exit;
}

// 2. Marquer le dépôt comme effectué (date_depot = maintenant)
$depot['date_depot'] = date('Y-m-d\TH:i:s\Z');
Http::put("http://localhost:8080/depots/{$id_depot}", $depot, [], $token);

// 3. Passer le conteneur à "occupe"
$contResp = Http::get("http://localhost:8080/conteneurs/{$id_box}", [], $token);
$cont = $contResp['data'] ?? null;
if ($cont) {
    $cont['etat'] = 'occupe';
    Http::put("http://localhost:8080/conteneurs/{$id_box}", $cont, [], $token);
}

// Rediriger vers barcode.php avec le flag de simulation
$params = http_build_query([
    'code'     => $code,
    'id_depot' => $id_depot,
    'id_box'   => $id_box,
    'simule'   => '1',
]);
header("Location: ../barcode.php?{$params}");
exit;
