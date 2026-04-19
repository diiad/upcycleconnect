<?php
session_start();

$validation_auto     = isset($_POST['validation_auto']) ? 'true' : 'false';
$max_objets_par_user = max(1, (int)($_POST['max_objets_par_user'] ?? 10));
$taille_max_photo_mo = max(1, (int)($_POST['taille_max_photo_mo'] ?? 5));

$contenu = <<<PHP
<?php
// Paramètres généraux — généré automatiquement, ne pas modifier manuellement
return [
    'validation_auto'     => $validation_auto,
    'max_objets_par_user' => $max_objets_par_user,
    'taille_max_photo_mo' => $taille_max_photo_mo,
];
PHP;

$fichier = __DIR__ . '/../config_params.php';

if (file_put_contents($fichier, $contenu) !== false) {
    header('Location: ../configuration.php?succes=config_sauvegardee');
} else {
    header('Location: ../configuration.php?erreur=ecriture');
}
exit;
