<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../accueil_professionnel.php');
    exit;
}

$id_depot = trim($_POST['id_depot'] ?? '');
$id_box   = trim($_POST['id_box']   ?? '');
$code     = trim($_POST['code']     ?? '');
$titre    = trim($_POST['titre']    ?? 'Objet');
$id_recup = trim($_POST['id_recup'] ?? '');
$token    = $_SESSION['token'] ?? null;

if (!$id_depot || !$code) {
    header('Location: ../accueil_professionnel.php?erreur=params');
    exit;
}

// recup depot complet
$rDepot = Http::get(
    'http://localhost:8080/depots/' . $id_depot,
    [],
    $token
);

if (($rDepot['status'] ?? 0) !== 200 || empty($rDepot['data'])) {
    header('Location: ../accueil_professionnel.php?erreur=api');
    exit;
}

$depot = $rDepot['data'];

// maj recup
$r = Http::put(
    'http://localhost:8080/depots/' . $id_depot,
    [
        'code_barre_unique' => $depot['code_barre_unique'] ?? $code,
        'date_depot'        => $depot['date_depot']        ?? null,
        'date_recuperation' => date('Y-m-d\TH:i:s\Z'),
        'id_box'            => $depot['id_box']            ?? $id_box,
        'id_objet'          => $depot['id_objet']          ?? '',
    ],
    [],
    $token
);

if ($r['status'] !== 200) {
    header('Location: ../accueil_professionnel.php?erreur=api');
    exit;
}

// libere conteneur
if ($id_box) {
    // get conteneur
    $rBox = Http::get(
        'http://localhost:8080/conteneurs/' . $id_box,
        [],
        $token
    );

    if (($rBox['status'] ?? 0) === 200 && !empty($rBox['data'])) {
        $box = $rBox['data'];
        $box['etat'] = 'libre';

        // update
        Http::put(
            'http://localhost:8080/conteneurs/' . $id_box,
            $box,
            [],
            $token
        );
    }
}

// suppr recup pending
if ($id_recup) {
    Http::delete(
        'http://localhost:8080/recuperations-pending/' . $id_recup,
        [],
        $token
    );
}

// redir confirm
header('Location: ../recuperation_confirmation.php?code=' . urlencode($code) . '&titre=' . urlencode($titre) . '&confirme=1');
exit;
