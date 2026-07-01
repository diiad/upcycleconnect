<?php
// i18n — expose __($key), __a($key), lang_switcher(). Fichiers : lang/fr.php, en.php, es.php, it.php.

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'fr';
$langues_dispo = ['fr', 'en', 'es', 'it', 'de'];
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
    global $lang, $langues_dispo;
    $url = strtok($_SERVER['REQUEST_URI'], '?');
    $labels = ['fr' => 'FR', 'en' => 'EN', 'es' => 'ES', 'it' => 'IT'];
    $params = array_merge($_GET);
    unset($params['lang']);
    $base = $url . ($params ? '?' . http_build_query($params) . '&' : '?') . 'lang=';
    echo '<select class="lang-select" onchange="location.href=\'' . htmlspecialchars($base) . '\'+this.value">';
    foreach ($langues_dispo as $code) {
        $label = $labels[$code] ?? strtoupper($code);
        $sel = $lang === $code ? ' selected' : '';
        echo '<option value="' . $code . '"' . $sel . '>' . $label . '</option>';
    }
    echo '</select>';
}
