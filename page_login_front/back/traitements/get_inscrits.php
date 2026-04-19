<?php
session_start();
require_once __DIR__ . '/../Http.php';

header('Content-Type: application/json');

if (empty($_SESSION['token']) || empty($_GET['id_activite'])) {
    http_response_code(400);
    echo json_encode([]);
    exit;
}

$id = $_GET['id_activite'];
$response = Http::get(
    'http://localhost:8080/activites/' . urlencode($id) . '/reservations',
    [],
    $_SESSION['token']
);

echo json_encode($response['data'] ?? []);
