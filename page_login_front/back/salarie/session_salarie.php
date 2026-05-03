<?php
// Appelé depuis salarie/*.php après session_start()
require_once __DIR__ . '/../Http.php';

if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    header('Location: ../../index.php?erreur=session');
    exit;
}

$response = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'], [], $_SESSION['token']);

if (in_array($response['status'] ?? 0, [401, 403, 404]) || empty($response['data'])) {
    session_destroy();
    header('Location: ../../index.php?erreur=session');
    exit;
}

$user = $response['data'];

if (($user['role'] ?? '') !== 'salarie') {
    header('Location: ../../index.php?erreur=acces');
    exit;
}
