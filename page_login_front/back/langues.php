<?php
session_start();
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$lang_dir   = __DIR__ . '/../lang/';
$ref_file   = $lang_dir . 'fr.php';

// langues dispo
$all_files  = glob($lang_dir . '*.php');
$langues    = [];
foreach ($all_files as $f) {
    $code = basename($f, '.php');
    if ($code !== 'lang') $langues[] = $code;
}
sort($langues);

$ref_keys   = require $ref_file; // fr.php = référence des clés

// Langue active dans l'éditeur
$lang_active = $_GET['langue'] ?? 'fr';
if (!in_array($lang_active, $langues)) $lang_active = 'fr';

$current_translations = file_exists($lang_dir . $lang_active . '.php')
    ? (require $lang_dir . $lang_active . '.php')
    : [];

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// groupes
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

function get_groupe(string $key, array $groupes): string {
    foreach ($groupes as $nom => $pattern) {
        if (preg_match('/^(' . $pattern . ')/', $key)) return $nom;
    }
    return 'Autre';
}

// Organiser les clés par groupe
$par_groupe = [];
foreach ($ref_keys as $key => $val) {
    $g = get_groupe($key, $groupes);
    $par_groupe[$g][$key] = $val;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Gestion des traductions — Back-office</title>
    <style>
        .lang-tabs { display: flex; gap: .5rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: center; }
        .lang-tab {
            padding: .5rem 1.1rem;
            border-radius: .5rem;
            border: 1.5px solid #c5cae9;
            background: #fff;
            color: #3949ab;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            transition: all .15s;
        }
        .lang-tab:hover { background: #e8eaf6; }
        .lang-tab--actif { background: #1a237e; color: #fff; border-color: #1a237e; }
        .lang-tab--ajouter { border-color: #2e7d32; color: #2e7d32; }
        .lang-tab--ajouter:hover { background: #e8f5e9; }

        .groupe-section { margin-bottom: 1.75rem; }
        .groupe-titre {
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #7986cb;
            padding: .4rem 0;
            border-bottom: 1.5px solid #e8eaf6;
            margin-bottom: .75rem;
        }

        .trad-grille {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: .4rem 1rem;
        }
        .trad-key {
            font-family: monospace;
            font-size: .82rem;
            color: #555;
            padding: .45rem .6rem;
            background: #f5f5f5;
            border-radius: .35rem;
            align-self: center;
            word-break: break-all;
        }
        .trad-input {
            width: 100%;
            padding: .45rem .7rem;
            border: 1.5px solid #dde;
            border-radius: .35rem;
            font-size: .88rem;
            transition: border-color .15s;
            font-family: inherit;
            resize: vertical;
        }
        .trad-input:focus { outline: none; border-color: #3949ab; }
        .trad-input--array {
            background: #fffde7;
            border-color: #ffe082;
            font-size: .78rem;
            min-height: 56px;
        }
        .trad-input--manquante { border-color: #ef9a9a; background: #fff5f5; }

        .btn-save {
            padding: .75rem 2rem;
            background: linear-gradient(135deg, #1565c0, #1a237e);
            color: #fff;
            border: none;
            border-radius: .6rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .btn-save:hover { opacity: .9; }

        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.actif { display: flex; }
        .modal {
            background: #fff;
            border-radius: 1rem;
            padding: 2rem;
            width: 380px;
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
        }
        .modal h3 { margin: 0 0 1rem; color: #1a237e; }
        .modal input {
            width: 100%;
            padding: .65rem .9rem;
            border: 1.5px solid #c5cae9;
            border-radius: .5rem;
            font-size: .95rem;
            margin-bottom: 1rem;
        }
        .modal input:focus { outline: none; border-color: #1a237e; }
        .modal-actions { display: flex; gap: .75rem; justify-content: flex-end; }
        .btn-annuler {
            padding: .6rem 1.2rem;
            border: 1.5px solid #ccc;
            background: #fff;
            border-radius: .5rem;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-creer {
            padding: .6rem 1.4rem;
            background: #2e7d32;
            color: #fff;
            border: none;
            border-radius: .5rem;
            cursor: pointer;
            font-weight: 700;
        }

        .badge-manquant {
            font-size: .72rem;
            background: #ffebee;
            color: #c62828;
            border-radius: 2rem;
            padding: .1rem .5rem;
            margin-left: .4rem;
            font-weight: 700;
        }

        .sticky-bar {
            position: sticky;
            bottom: 1.5rem;
            display: flex;
            justify-content: flex-end;
            padding-top: 1rem;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Gestion des traductions</h1>
                <p>Modifiez les traductions ou ajoutez une nouvelle langue</p>
            </div>
            <div class="profil-icone-avatar"><i class='bx bx-globe'></i></div>
        </div>

        <?php if ($succes === '1'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Traductions sauvegardées.</div>
        <?php elseif ($succes === 'new'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Nouvelle langue créée.</div>
        <?php elseif ($erreur): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur : <?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- Onglets de langue -->
        <div class="lang-tabs">
            <?php foreach ($langues as $code): ?>
                <?php
                $nb_manquants = 0;
                $trad = file_exists($lang_dir . $code . '.php') ? (require $lang_dir . $code . '.php') : [];
                foreach ($ref_keys as $k => $v) {
                    if (!is_array($v) && !isset($trad[$k])) $nb_manquants++;
                }
                ?>
                <a href="?langue=<?= $code ?>"
                   class="lang-tab <?= $code === $lang_active ? 'lang-tab--actif' : '' ?>">
                    <?= strtoupper($code) ?>
                    <?php if ($nb_manquants > 0 && $code !== 'fr'): ?>
                        <span class="badge-manquant"><?= $nb_manquants ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
            <a href="#" class="lang-tab lang-tab--ajouter" onclick="ouvrirModal(); return false;">
                <i class='bx bx-plus'></i> Ajouter une langue
            </a>
        </div>

        <!-- Formulaire d'édition -->
        <form method="POST" action="traitements/langues_save.php">
            <input type="hidden" name="langue" value="<?= htmlspecialchars($lang_active) ?>">

            <?php foreach ($par_groupe as $groupe => $cles): ?>
                <div class="groupe-section carte">
                    <div class="groupe-titre"><?= htmlspecialchars($groupe) ?></div>
                    <div class="trad-grille">
                        <?php foreach ($cles as $key => $ref_val): ?>
                            <?php
                            $current_val = $current_translations[$key] ?? null;
                            $is_array    = is_array($ref_val);
                            $manquante   = !$is_array && $current_val === null;
                            ?>
                            <div class="trad-key"><?= htmlspecialchars($key) ?></div>
                            <?php if ($is_array): ?>
                                <textarea
                                    name="keys[<?= htmlspecialchars($key) ?>]"
                                    class="trad-input trad-input--array"
                                    title="Tableau — séparez les valeurs par | (pipe). Laissez une valeur vide au début si le tableau commence à l'index 1."
                                    placeholder="val0|val1|val2|…"
                                ><?= htmlspecialchars(implode('|', is_array($current_val) ? $current_val : $ref_val)) ?></textarea>
                            <?php else: ?>
                                <input
                                    type="text"
                                    name="keys[<?= htmlspecialchars($key) ?>]"
                                    value="<?= htmlspecialchars($current_val ?? '') ?>"
                                    class="trad-input <?= $manquante ? 'trad-input--manquante' : '' ?>"
                                    placeholder="<?= htmlspecialchars($ref_val) ?>"
                                >
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="sticky-bar">
                <button type="submit" class="btn-save">
                    <i class='bx bx-save'></i> Sauvegarder <?= strtoupper($lang_active) ?>
                </button>
            </div>
        </form>

    </main>

    <!-- Modal ajout langue -->
    <div class="modal-overlay" id="modal-langue">
        <div class="modal">
            <h3><i class='bx bx-globe'></i> Ajouter une langue</h3>
            <form method="POST" action="traitements/langue_add.php">
                <label style="font-size:.85rem;font-weight:600;color:#555;display:block;margin-bottom:.35rem;">
                    Code ISO (2 lettres) — ex : <code>es</code>, <code>de</code>, <code>it</code>
                </label>
                <input type="text" name="code" maxlength="5" placeholder="es" required pattern="[a-z]{2,5}">
                <div class="modal-actions">
                    <button type="button" class="btn-annuler" onclick="fermerModal()">Annuler</button>
                    <button type="submit" class="btn-creer"><i class='bx bx-plus'></i> Créer</button>
                </div>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <script>
    function ouvrirModal() {
        document.getElementById('modal-langue').classList.add('actif');
    }
    function fermerModal() {
        document.getElementById('modal-langue').classList.remove('actif');
    }
    document.getElementById('modal-langue').addEventListener('click', function(e) {
        if (e.target === this) fermerModal();
    });
    </script>
</body>
</html>
