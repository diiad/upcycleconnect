<?php
session_start();

$lang_dir = __DIR__ . '/../../lang/';
$langue   = trim($_POST['langue'] ?? '');
$keys     = $_POST['keys'] ?? [];

if (!$langue || !preg_match('/^[a-z]{2,5}$/', $langue)) {
    header('Location: ../langues.php?erreur=code+invalide');
    exit;
}

$ref_file = $lang_dir . 'fr.php';
if (!file_exists($ref_file)) {
    header('Location: ../langues.php?erreur=fichier+de+référence+introuvable');
    exit;
}
$ref_keys = require $ref_file;

// Reconstruction du tableau de traductions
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

function get_groupe_name(string $key, array $groupes): string {
    foreach ($groupes as $nom => $pattern) {
        if (preg_match('/^(' . $pattern . ')/', $key)) return $nom;
    }
    return 'Autre';
}

$current_groupe = null;
$separator = str_repeat('─', 56);

foreach ($ref_keys as $key => $ref_val) {
    $g = get_groupe_name($key, $groupes);
    if ($g !== $current_groupe) {
        $current_groupe = $g;
        $lines[] = "    // ── {$g} " . str_repeat('─', max(0, 50 - mb_strlen($g))) ;
    }

    $raw = $keys[$key] ?? null;

    if (is_array($ref_val)) {
        // Tableau : reconstruire depuis pipe-separated
        $parts = $raw !== null ? explode('|', $raw) : $ref_val;
        $items = [];
        foreach ($parts as $p) {
            $items[] = "'" . addslashes(trim($p)) . "'";
        }
        $lines[] = "    '" . $key . "' => [" . implode(', ', $items) . "],";
    } else {
        $val = $raw !== null ? $raw : '';
        $lines[] = "    '" . $key . "' => '" . addslashes($val) . "',";
    }
}

$lines[] = "";
$lines[] = "];";
$lines[] = "";

$content = implode("\n", $lines);
$target  = $lang_dir . $langue . '.php';

if (file_put_contents($target, $content) === false) {
    header('Location: ../langues.php?erreur=impossible+d\'écrire+le+fichier&langue=' . $langue);
    exit;
}

// Mettre à jour lang.php si la langue n'est pas encore dans $langues_dispo
$lang_php = file_get_contents($lang_dir . 'lang.php');
if ($lang_php !== false && strpos($lang_php, "'$langue'") === false) {
    $lang_php = preg_replace(
        "/(\\\$langues_dispo\s*=\s*\[)([^\]]+)(\])/",
        function($m) use ($langue) {
            $inner = rtrim($m[2]);
            if (!str_ends_with($inner, ',')) $inner .= ',';
            return $m[1] . $inner . " '$langue'" . $m[3];
        },
        $lang_php
    );
    file_put_contents($lang_dir . 'lang.php', $lang_php);
}

header('Location: ../langues.php?succes=1&langue=' . $langue);
exit;
