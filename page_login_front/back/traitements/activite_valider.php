<?php
session_start();
require_once __DIR__ . '/../../back/Http.php';

if (empty($_SESSION['token'])) {
    header('Location: ../../index.php');
    exit;
}

$id     = trim($_POST['id']     ?? '');
$statut = trim($_POST['statut'] ?? '');

if (empty($id) || !in_array($statut, ['validee', 'refusee', 'en_attente'])) {
    header('Location: ../activites.php?erreur=champs');
    exit;
}

$response = Http::put(
    "http://localhost:8080/activites/{$id}/valider",
    ['statut' => $statut],
    [],
    $_SESSION['token'] ?? null
);

if (($response['status'] ?? 0) === 200) {
    $msg = $statut === 'validee' ? 'validee' : ($statut === 'refusee' ? 'refusee' : 'modifie');
    header("Location: ../activites.php?succes={$msg}");
} else {
    header('Location: ../activites.php?erreur=api');
}
exit;
