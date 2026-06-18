<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

$id          = trim($_POST['id']              ?? '');
$libelle     = trim($_POST['libelle']         ?? '');
$prix        = trim($_POST['prix']            ?? '');
$description = trim($_POST['description']    ?? '');
$quota       = (int)($_POST['quota_mensuel'] ?? 1);
$commission  = (float)($_POST['taux_commission'] ?? 5.0);

if (empty($id) || empty($libelle) || $prix === '') {
    header('Location: ../configuration.php?erreur=champs');
    exit;
}

$response = Http::put('http://localhost:8080/type-abonnements/' . urlencode($id), [
    'libelle'         => $libelle,
    'prix'            => (float)$prix,
    'description'     => $description,
    'quota_mensuel'   => $quota,
    'taux_commission' => $commission,
], [], $_SESSION['token'] ?? null);

if (!$response['error']) {
    header('Location: ../configuration.php?succes=abo_modifie');
} else {
    header('Location: ../configuration.php?erreur=api');
}
exit;
