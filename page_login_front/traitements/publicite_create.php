<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['token']) || ($_SESSION['role'] ?? '') !== 'pro') {
    http_response_code(401); exit;
}

$lien = trim($_POST['lien'] ?? '');
if (empty($_FILES['image']['tmp_name'])) {
    header('Location: ../publicites_professionnel.php?erreur=champs');
    exit;
}

// Upload image
$ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
if (!in_array($ext, $allowed) || $_FILES['image']['size'] > 2 * 1024 * 1024) {
    header('Location: ../publicites_professionnel.php?erreur=upload');
    exit;
}

$filename  = bin2hex(random_bytes(16)) . '.' . $ext;
$dest_dir  = __DIR__ . '/../assets/uploads/publicites/';
$dest_path = $dest_dir . $filename;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest_path)) {
    header('Location: ../publicites_professionnel.php?erreur=upload');
    exit;
}

$image_url = 'assets/uploads/publicites/' . $filename;

$token = $_SESSION['token'] ?? null;

$r = Http::post('http://localhost:8080/publicites', [
    'id_user_pro' => $_SESSION['id_user'],
    'image_url'   => $image_url,
    'lien'        => $lien,
    'date_debut'  => trim($_POST['date_debut'] ?? ''),
    'date_fin'    => trim($_POST['date_fin']   ?? ''),
], [], $token);

if (($r['status'] ?? 0) !== 201) {
    unlink($dest_path);
    header('Location: ../publicites_professionnel.php?erreur=api');
    exit;
}

header('Location: ../publicites_professionnel.php?succes=cree');
