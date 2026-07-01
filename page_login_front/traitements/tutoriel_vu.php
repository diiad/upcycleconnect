<?php
session_start();
if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    http_response_code(401);
    exit;
}
require_once __DIR__ . '/../back/Http.php';
$token = $_SESSION['token'] ?? null;
Http::post('http://localhost:8080/users/' . $_SESSION['id_user'] . '/tutoriel-vu', [], [], $token);
http_response_code(200);
