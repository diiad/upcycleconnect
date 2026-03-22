<?php
require_once __DIR__ . '/../back/Http.php';

$response = Http::get("http://localhost:8080/users/".$_SESSION['id_user']);
$user = $response['data'];