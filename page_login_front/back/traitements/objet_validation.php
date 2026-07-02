<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$input    = json_decode(file_get_contents('php://input'), true);
$id_objet = trim($input['id_objet'] ?? '');
$action   = trim($input['action'] ?? '');

if (empty($id_objet) || !in_array($action, ['valider', 'rejeter'])) {
    echo json_encode(['success' => false, 'message' => 'Données invalides.']);
    exit;
}

$token          = $_SESSION['token'] ?? null;
$nouveau_statut = $action === 'valider' ? 'validé' : 'rejete';

// 1. Récupérer l'objet complet (PUT nécessite tous les champs)
$getResponse = Http::get(
    'http://localhost:8080/objets/' . urlencode($id_objet),
    [],
    $token
);

if ($getResponse['error'] || empty($getResponse['data'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Objet introuvable. (HTTP ' . ($getResponse['status'] ?? '?') . ')',
    ]);
    exit;
}

$objet = $getResponse['data'];


$body = [
    'titre'             => $objet['titre']             ?? '',
    'description'       => $objet['description']       ?? '',
    'photo_url'         => $objet['photo_url']          ?? '',
    'prix'              => $objet['prix']               ?? 0,
    'type_transaction'  => $objet['type_transaction']   ?? 'don',
    'statut_validation' => $nouveau_statut,
    'categorie'         => $objet['categorie']          ?? '',
    'etat'              => $objet['etat']               ?? '',
    'id_user'           => $objet['id_user']            ?? '',
    'id_box'            => $objet['id_box']             ?? null,
];


$putResponse = Http::put(
    'http://localhost:8080/objets/' . urlencode($id_objet),
    $body,
    [],
    $token
);

if (!$putResponse['error']) {
    echo json_encode([
        'success' => true,
        'message' => $action === 'valider' ? 'Annonce approuvée.' : 'Annonce rejetée.',
        'statut'  => $nouveau_statut,
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur API (HTTP ' . ($putResponse['status'] ?? '?') . ') : ' . ($putResponse['error'] ?? 'inconnue'),
        'debug'   => $putResponse['data'] ?? null,
    ]);
}
exit;
