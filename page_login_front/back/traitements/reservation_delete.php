<?php
session_start();
require_once __DIR__ . '/../Http.php';

header('Content-Type: application/json');

if (empty($_SESSION['token']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Paramètres manquants']);
    exit;
}

$id = $_GET['id'];
$response = Http::delete(
    'http://localhost:8080/reservations/' . urlencode($id),
    [],
    $_SESSION['token']
);

if (($response['status'] ?? 0) === 200) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur API']);
}
