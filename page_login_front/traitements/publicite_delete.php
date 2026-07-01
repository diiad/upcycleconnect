<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    http_response_code(401); exit;
}

$id_pub = trim($_POST['id_pub'] ?? '');
if (!$id_pub) {
    header('Location: ../publicites_professionnel.php');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::delete("http://localhost:8080/publicites/{$id_pub}", [], $token);

if (($r['status'] ?? 0) !== 200) {
    header('Location: ../publicites_professionnel.php?erreur=api');
    exit;
}

header('Location: ../publicites_professionnel.php?succes=supprime');
