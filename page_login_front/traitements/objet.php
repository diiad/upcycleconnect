<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['id_user'])) {
    header('Location: ../annonces_particulier.php');
    exit;
}

$titre           = trim($_POST['titre'] ?? '');
$description     = trim($_POST['description'] ?? '');
$type_transaction = $_POST['type_transaction'] ?? 'don';
$prix            = $type_transaction === 'don' ? 0.0 : (float)($_POST['prix'] ?? 0);
$id_box          = !empty($_POST['id_box']) ? $_POST['id_box'] : null;

if (empty($titre)) {
    header('Location: ../annonces_particulier.php?erreur=titre_manquant');
    exit;
}

// --- Gestion de l'upload d'image ---
$photo_url = '';

if (!empty($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $fichierTmp  = $_FILES['photo']['tmp_name'];
    $nomOriginal = $_FILES['photo']['name'];
    $taille      = $_FILES['photo']['size'];

    // Vérification de la taille (max 5 Mo)
    if ($taille > 5 * 1024 * 1024) {
        header('Location: ../annonces_particulier.php?erreur=image_trop_grande');
        exit;
    }


    $mimeAutorise = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime = mime_content_type($fichierTmp);
    if (!in_array($mime, $mimeAutorise)) {
        header('Location: ../annonces_particulier.php?erreur=format_image');
        exit;
    }


    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $ext = $extensions[$mime] ?? 'jpg';


    $nomFichier = uniqid('obj_', true) . '.' . $ext;
    $dossierDest = __DIR__ . '/../assets/img/';

    // Créer le dossier s'il n'existe pas
    if (!is_dir($dossierDest)) {
        mkdir($dossierDest, 0755, true);
    }

    $cheminComplet = $dossierDest . $nomFichier;

    if (move_uploaded_file($fichierTmp, $cheminComplet)) {
        $photo_url = 'assets/img/' . $nomFichier;
    }
}


$response = Http::post('http://localhost:8080/objets', [
    'titre'            => $titre,
    'description'      => $description,
    'photo_url'        => $photo_url,
    'prix'             => $prix,
    'type_transaction' => $type_transaction,
    'statut_validation' => 'en_attente',
    'id_user'          => $_SESSION['id_user'],
    'id_box'           => $id_box,
], [], $_SESSION['token'] ?? null);

if (!$response['error']) {
    header('Location: ../annonces_particulier.php?succes=annonce');
} else {
    header('Location: ../annonces_particulier.php?erreur=api');
}
exit;
