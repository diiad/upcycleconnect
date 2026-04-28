<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

header('Content-Type: application/json');

if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

$userId = $_SESSION['id_user'];

$responseReservations = Http::get('http://localhost:8081/reservations', [], $_SESSION['token']);
$allReservations = $responseReservations['data'] ?? [];

$responseActivites = Http::get('http://localhost:8081/activites', [], $_SESSION['token']);
$allActivites = $responseActivites['data'] ?? [];

$activitesMap = [];
foreach ($allActivites as $act) {
    $activitesMap[$act['id_activite']] = $act;
}

$userEvents = [];
foreach ($allReservations as $res) {
    if ($res['id_user'] === $userId) {
        $activite = $activitesMap[$res['id_activite']] ?? null;
        if ($activite && !empty($activite['date_activite'])) {
            $date = date('Y-m-d', strtotime($activite['date_activite']));
            if (!isset($userEvents[$date])) {
                $userEvents[$date] = [];
            }
            $userEvents[$date][] = [
                'id_activite' => $activite['id_activite'],
                'titre' => $activite['titre'],
                'description' => $activite['description'] ?? '',
                'date_activite' => $activite['date_activite'],
                'lieu' => $activite['lieu'] ?? 'Lieu non précisé',
                'capacite_max' => $activite['capacite_max'] ?? 'Illimitée',
                'prix' => $activite['prix'] ?? 0,
                'type_activite' => $activite['type_activite'] ?? 'evenement',
                'statut_paiement' => $res['statut_paiement'] ?? 'en_attente'
            ];
        }
    }
}

echo json_encode(['events' => $userEvents]);
exit;