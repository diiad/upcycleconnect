<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$retour = $_POST['retour'] ?? 'evenements_particulier.php';
$pages_autorisees = ['evenements_particulier.php', 'formations_particulier.php'];
if (!in_array($retour, $pages_autorisees)) $retour = 'evenements_particulier.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../' . $retour);
    exit;
}

if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$id_activite = trim($_POST['id_activite'] ?? '');
$id_user     = $_SESSION['id_user'];
$token       = $_SESSION['token'];

if (empty($id_activite)) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

// vérification capacité et doublon
$rActivite = Http::get('http://localhost:8080/activites/' . urlencode($id_activite), [], $token);
$activite  = $rActivite['data'] ?? null;

$rReservs  = Http::get('http://localhost:8080/activites/' . urlencode($id_activite) . '/reservations', [], $token);
$reservs   = is_array($rReservs['data'] ?? null) ? $rReservs['data'] : [];

// déjà inscrit ?
foreach ($reservs as $r) {
    if (($r['id_user'] ?? '') === $id_user) {
        header('Location: ../' . $retour . '?erreur=api');
        exit;
    }
}

// complet ?
$capacite = (int)($activite['capacite_max'] ?? 0);
if ($capacite > 0 && count($reservs) >= $capacite) {
    header('Location: ../' . $retour . '?erreur=complet');
    exit;
}

$response = Http::post('http://localhost:8080/reservations', [
    'id_user'     => $id_user,
    'id_activite' => $id_activite,
], [], $token);

if (($response['status'] ?? 0) === 201) {
    header('Location: ../' . $retour . '?succes=inscrit');
} else {
    header('Location: ../' . $retour . '?erreur=api');
}
exit;
