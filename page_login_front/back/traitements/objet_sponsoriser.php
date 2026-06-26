<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';
header('Content-Type: application/json');

$body      = json_decode(file_get_contents('php://input'), true);
$id_objet  = $body['id_objet']  ?? '';
$sponsorise = isset($body['sponsorise']) ? (int)$body['sponsorise'] : 0;
$token     = $_SESSION['token'] ?? '';

if (!$id_objet || !$token) {
    echo json_encode(['success' => false, 'message' => 'Données manquantes.']);
    exit;
}

$rep = Http::put(
    'http://localhost:8080/objets/' . $id_objet . '/sponsoriser',
    ['sponsorise' => $sponsorise],
    [],
    $token
);

if ($rep['status'] === 200) {
    $msg = $sponsorise ? 'Annonce mise en avant.' : 'Mise en avant retirée.';
    echo json_encode(['success' => true, 'message' => $msg]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur API.']);
}
