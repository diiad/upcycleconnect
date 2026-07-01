<?php
session_start();
require_once __DIR__ . '/../back/Http.php';
if (empty($_SESSION['token'])) { http_response_code(401); exit; }

$id    = trim($_POST['id']    ?? '');
$promo = (int)($_POST['promo'] ?? 0);

if (!$id) { http_response_code(400); exit; }

$token = $_SESSION['token'] ?? null;

Http::put(
    "http://localhost:8080/projets/{$id}/promo",
    ['promo' => $promo, 'duree' => 0],
    [],
    $token
);
header('Location: ../projets_professionnel.php?succes=promo');
exit;
