<?php
session_start();
require_once __DIR__ . '/../../Http.php';

$id_objet = trim($_POST['id_objet'] ?? '');
$action   = trim($_POST['action']   ?? '');

if (empty($id_objet) || !in_array($action, ['valider', 'rejeter'])) {
    header('Location: ../objets.php?erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$getResponse = Http::get('http://localhost:8080/objets/' . urlencode($id_objet), [], $token);

if ($getResponse['error'] || empty($getResponse['data'])) {
    header('Location: ../objets.php?erreur=api');
    exit;
}

$objet          = $getResponse['data'];
$nouveau_statut = $action === 'valider' ? 'validé' : 'rejete';

$putResponse = Http::put(
    'http://localhost:8080/objets/' . urlencode($id_objet),
    [
        'titre'             => $objet['titre']            ?? '',
        'description'       => $objet['description']      ?? '',
        'photo_url'         => $objet['photo_url']         ?? '',
        'prix'              => $objet['prix']              ?? 0,
        'type_transaction'  => $objet['type_transaction']  ?? 'don',
        'statut_validation' => $nouveau_statut,
        'id_user'           => $objet['id_user']           ?? '',
        'id_box'            => $objet['id_box']            ?? null,
    ],
    [],
    $token
);

header(!$putResponse['error']
    ? 'Location: ../objets.php?succes=' . ($action === 'valider' ? 'valide' : 'rejete')
    : 'Location: ../objets.php?erreur=api'
);
exit;
