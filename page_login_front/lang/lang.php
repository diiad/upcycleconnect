<?php
// i18n — expose __($key), __a($key), lang_switcher(). Fichiers : lang/fr.php, en.php, es.php, it.php.

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'fr';
$langues_dispo = ['fr', 'en', 'es', 'it'];
if (!in_array($lang, $langues_dispo)) $lang = 'fr';

$translations = require __DIR__ . '/' . $lang . '.php';

function __($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

function __a($key) {
    global $translations;
    return isset($translations[$key]) && is_array($translations[$key]) ? $translations[$key] : [];
}

function lang_switcher() {
    global $lang;
    $params_fr = http_build_query(array_merge($_GET, ['lang' => 'fr']));
    $params_en = http_build_query(array_merge($_GET, ['lang' => 'en']));
    $url = strtok($_SERVER['REQUEST_URI'], '?');
    echo '<div class="lang-switcher">';
    echo '<a href="' . htmlspecialchars($url . '?' . $params_fr) . '" class="lang-btn' . ($lang === 'fr' ? ' actif' : '') . '">🇫🇷 FR</a>';
    echo '<a href="' . htmlspecialchars($url . '?' . $params_en) . '" class="lang-btn' . ($lang === 'en' ? ' actif' : '') . '">🇬🇧 EN</a>';
    echo '</div>';
}
