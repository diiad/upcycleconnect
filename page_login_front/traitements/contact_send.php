<?php
session_start();
require_once __DIR__ . '/../back/Http.php';

if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$nom     = trim($_POST['nom']     ?? '');
$email   = trim($_POST['email']   ?? '');
$sujet   = trim($_POST['sujet']   ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($nom) || empty($email) || empty($message)) {
    header('Location: ../contact.php?erreur=champs');
    exit;
}

// pas d'API contact
header('Location: ../contact.php?succes=1');
exit;
