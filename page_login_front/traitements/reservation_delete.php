<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

$retour = $_GET['retour'] ?? 'evenements_particulier.php';
$pages_autorisees = ['evenements_particulier.php', 'formations_particulier.php'];
if (!in_array($retour, $pages_autorisees)) $retour = 'evenements_particulier.php';

$id = trim($_GET['id'] ?? '');

if (empty($id) || empty($_SESSION['token'])) {
    header('Location: ../' . $retour . '?erreur=champs');
    exit;
}

$token = $_SESSION['token'] ?? null;

$r = Http::delete(
    'http://localhost:8080/reservations/' . urlencode($id),
    [],
    $token
);

header(!$r['error']
    ? 'Location: ../' . $retour . '?succes=desinscrit'
    : 'Location: ../' . $retour . '?erreur=api'
);
exit;
