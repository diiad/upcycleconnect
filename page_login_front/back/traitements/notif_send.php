<?php
session_start();
require_once __DIR__ . '/../Http.php';

if (($user['role'] ?? $_SESSION['role'] ?? '') !== 'admin') {
    // Re-vérifie via session
}
$token = $_SESSION['token'] ?? '';

$destinataire = trim($_POST['destinataire'] ?? '');
$titre        = trim($_POST['titre']        ?? '');
$message      = trim($_POST['message']      ?? '');
$type         = trim($_POST['type']         ?? 'info');

if (!$titre || !$message || !$destinataire) {
    header('Location: ../notifications.php?erreur=champs');
    exit;
}

if ($destinataire === 'tous') {
    // Récupère tous les users et envoie à chacun
    $rUsers = Http::get('http://localhost:8080/users', [], $token);
    $users  = is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [];
    $ok = true;
    foreach ($users as $u) {
        $r = Http::post('http://localhost:8080/notifications', [
            'id_user' => $u['id_user'],
            'titre'   => $titre,
            'message' => $message,
            'type'    => $type,
        ], [], $token);
        if (($r['status'] ?? 0) !== 201) $ok = false;
    }
    header('Location: ../notifications.php?succes=tous');
} else {
    $r = Http::post('http://localhost:8080/notifications', [
        'id_user' => $destinataire,
        'titre'   => $titre,
        'message' => $message,
        'type'    => $type,
    ], [], $token);

    if (($r['status'] ?? 0) === 201) {
        header('Location: ../notifications.php?succes=1');
    } else {
        header('Location: ../notifications.php?erreur=api');
    }
}
exit;
