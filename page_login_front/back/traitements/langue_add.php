<?php
session_start();

$lang_dir = __DIR__ . '/../../lang/';
$code     = strtolower(trim($_POST['code'] ?? ''));

if (!$code || !preg_match('/^[a-z]{2,5}$/', $code)) {
    header('Location: ../langues.php?erreur=code+invalide');
    exit;
}

if ($code === 'lang') {
    header('Location: ../langues.php?erreur=nom+réservé');
    exit;
}

$target = $lang_dir . $code . '.php';
if (file_exists($target)) {
    header('Location: ../langues.php?langue=' . $code . '&erreur=langue+déjà+existante');
    exit;
}

// Charger les clés de référence (fr)
$ref_keys = require $lang_dir . 'fr.php';

$lines = ["<?php", "return [", ""];

$groupes = [
    'Navigation'       => 'nav_',
    'Footer'           => 'footer_',
    'Login'            => 'login_|inscription_',
    'Score upcycling'  => 'score_',
    'Planning'         => 'planning_',
    'Notifications'    => 'notif_',
    'Factures'         => 'facture_',
    'Forum'            => 'forum_|sujet_',
    'Contact'          => 'contact_',
    'Tutoriel'         => 'tuto_',
    'Mot de passe'     => 'mdp_',
    'Messagerie'       => 'msg_',
    'Qui sommes-nous'  => 'qsn_',
];

$current_groupe = null;
foreach ($ref_keys as $key => $ref_val) {
    foreach ($groupes as $nom => $pattern) {
        if (preg_match('/^(' . $pattern . ')/', $key)) {
            if ($nom !== $current_groupe) {
                $current_groupe = $nom;
                $lines[] = "    // ── {$nom} " . str_repeat('─', max(0, 50 - mb_strlen($nom)));
            }
            break;
        }
    }
    if (is_array($ref_val)) {
        $items = array_map(fn($v) => "''", $ref_val);
        $lines[] = "    '" . $key . "' => [" . implode(', ', $items) . "],";
    } else {
        $lines[] = "    '" . $key . "' => '',";
    }
}

$lines[] = "";
$lines[] = "];";
$lines[] = "";

if (file_put_contents($target, implode("\n", $lines)) === false) {
    header('Location: ../langues.php?erreur=impossible+d\'écrire+le+fichier');
    exit;
}

// Ajouter la langue dans lang.php
$lang_php = file_get_contents($lang_dir . 'lang.php');
if ($lang_php !== false && strpos($lang_php, "'$code'") === false) {
    $lang_php = preg_replace_callback(
        "/(\\\$langues_dispo\s*=\s*\[)([^\]]+)(\])/",
        function($m) use ($code) {
            $inner = rtrim($m[2]);
            if (!str_ends_with($inner, ',')) $inner .= ',';
            return $m[1] . $inner . " '$code'" . $m[3];
        },
        $lang_php
    );
    file_put_contents($lang_dir . 'lang.php', $lang_php);
}

header('Location: ../langues.php?succes=new&langue=' . $code);
exit;
