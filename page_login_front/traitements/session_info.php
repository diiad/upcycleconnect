<?php
require_once __DIR__ . '/../back/Http.php';

// Pas de session active → login
if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    header('Location: ' . (str_contains($_SERVER['PHP_SELF'], '/back/') ? '../index.php' : 'index.php') . '?erreur=session');
    exit;
}

$response = Http::get('http://localhost:8081/users/' . $_SESSION['id_user'], [], $_SESSION['token']);

// token invalide ou user 404
if (in_array($response['status'] ?? 0, [401, 403, 404]) || empty($response['data'])) {
    session_destroy();
    header('Location: ' . (str_contains($_SERVER['PHP_SELF'], '/back/') ? '../index.php' : 'index.php') . '?erreur=session');
    exit;
}

$user = $response['data'];
