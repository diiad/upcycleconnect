<?php
session_start();
require_once 'traitements/session_info.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

// Navigation du calendrier
$annee = (int)($_GET['annee'] ?? date('Y'));
$mois  = (int)($_GET['mois']  ?? date('n'));
if ($mois < 1)  { $mois = 12; $annee--; }
if ($mois > 12) { $mois = 1;  $annee++; }

$first_ts = mktime(0, 0, 0, $mois, 1, $annee);
$nb_jours = (int)date('t', $first_ts);
$offset   = (int)date('N', $first_ts) - 1;

$mois_prec  = $mois === 1  ? 12 : $mois - 1;
$annee_prec = $mois === 1  ? $annee - 1 : $annee;
$mois_suiv  = $mois === 12 ? 1  : $mois + 1;
$annee_suiv = $mois === 12 ? $annee + 1 : $annee;

$noms_mois = __a('planning_mois');

// Activités (pour récupérer date_activite)
$rAct = Http::get('http://localhost:8080/activites', [], $token);
$activites_map = [];
foreach (is_array($rAct['data'] ?? null) ? $rAct['data'] : [] as $a) {
    $activites_map[$a['id_activite']] = $a;
}

// Réservations événements/formations
$rRes = Http::get('http://localhost:8080/reservations', [], $token);
$toutes_reservations = is_array($rRes['data'] ?? null) ? $rRes['data'] : [];
$reservations = array_values(array_filter(
    $toutes_reservations,
    fn($r) => ($r['id_user'] ?? '') === $id_user
));

// Récupérations en attente du pro
$rRecup = Http::get("http://localhost:8080/recuperations-pending/user/{$id_user}", [], $token);
$recups = is_array($rRecup['data'] ?? null) ? $rRecup['data'] : [];

// Indexer par jour du mois courant
$events_par_jour = [];

foreach ($reservations as $r) {
    $activite  = $activites_map[$r['id_activite'] ?? ''] ?? null;
    $date_str  = $activite['date_activite'] ?? '';
    if (!$date_str) continue;
    $ts = strtotime($date_str);
    if (!$ts) continue;
    if ((int)date('n', $ts) !== $mois || (int)date('Y', $ts) !== $annee) continue;
    $jour = (int)date('j', $ts);
    $events_par_jour[$jour][] = array_merge($r, ['_type_planning' => 'reservation', 'titre' => $activite['titre'] ?? '', 'type_activite' => $activite['type_activite'] ?? '']);
}

foreach ($recups as $rec) {
    $date_str = $rec['date_reclamation'] ?? '';
    if (!$date_str) continue;
    $ts = strtotime($date_str);
    if (!$ts) continue;
    if ((int)date('n', $ts) !== $mois || (int)date('Y', $ts) !== $annee) continue;
    $jour = (int)date('j', $ts);
    $events_par_jour[$jour][] = array_merge($rec, ['_type_planning' => 'recuperation']);
}

$aujourd_hui_j = (int)date('j');
$aujourd_hui_m = (int)date('n');
$aujourd_hui_a = (int)date('Y');

$nb_total = count($reservations) + count($recups);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mon planning - UpcycleConnect</title>
    <style>
        .planning-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 1.5rem;
            flex-wrap: wrap; gap: 1rem;
        }
        .planning-nav { display: flex; gap: 0.5rem; align-items: center; }
        .planning-nav a {
            background: white; border: 1px solid var(--couleur-bordure);
            border-radius: 0.5rem; padding: 0.5rem 0.8rem;
            text-decoration: none; color: var(--texte-sombre);
            transition: all 0.2s; display: flex; align-items: center;
        }
        .planning-nav a:hover { background: var(--premiere-couleur-claire); }
        .planning-mois { font-weight: 700; min-width: 180px; text-align: center; font-size: 1.05rem; }
        .calendrier {
            background: white; border-radius: 1rem;
            border: 1px solid var(--couleur-bordure); overflow: hidden;
        }
        .calendrier-jours {
            display: grid; grid-template-columns: repeat(7, 1fr);
            background: var(--premiere-couleur-claire);
            border-bottom: 1px solid var(--couleur-bordure);
        }
        .calendrier-jour-header {
            padding: 0.75rem; text-align: center;
            font-weight: 700; color: var(--premiere-couleur-foncee);
            font-size: 0.85rem;
        }
        .calendrier-cellules { display: grid; grid-template-columns: repeat(7, 1fr); }
        .cellule-jour {
            min-height: 110px; border-right: 1px solid var(--couleur-bordure);
            border-bottom: 1px solid var(--couleur-bordure); padding: 0.5rem;
        }
        .cellule-jour:nth-child(7n) { border-right: none; }
        .cellule-vide { background: #fafafa; }
        .cellule-aujourd-hui { background: var(--premiere-couleur-claire); }
        .num-jour {
            font-weight: 600; color: #888; margin-bottom: 0.4rem; font-size: 0.85rem;
        }
        .cellule-aujourd-hui .num-jour {
            background: var(--premiere-couleur); color: white;
            display: inline-flex; align-items: center; justify-content: center;
            width: 1.6rem; height: 1.6rem; border-radius: 50%; font-size: 0.8rem;
        }
        .evenement-plannings {
            background: var(--premiere-couleur-claire);
            border-left: 3px solid var(--premiere-couleur);
            padding: 0.2rem 0.4rem; margin-bottom: 0.25rem;
            border-radius: 0.3rem; font-size: 0.72rem; cursor: default;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .evenement-plannings--formation {
            border-left-color: #1565c0; background: #e3f2fd; color: #1565c0;
        }
        .evenement-plannings--atelier {
            border-left-color: #e65100; background: #fff3e0; color: #e65100;
        }
        .evenement-plannings--recuperation {
            border-left-color: #6a1b9a; background: #f3e5f5; color: #6a1b9a;
        }
        .legende {
            display: flex; gap: 1.5rem; margin-top: 1rem;
            padding: 0.9rem 1.25rem; background: white;
            border-radius: 0.8rem; border: 1px solid var(--couleur-bordure);
            flex-wrap: wrap;
        }
        .legende-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.82rem; }
        .legende-couleur { width: 1rem; height: 1rem; border-radius: 0.2rem; }
        .legende-couleur.formation   { background: #e3f2fd; border-left: 3px solid #1565c0; }
        .legende-couleur.atelier     { background: #fff3e0; border-left: 3px solid #e65100; }
        .legende-couleur.event       { background: var(--premiere-couleur-claire); border-left: 3px solid var(--premiere-couleur); }
        .legende-couleur.recuperation { background: #f3e5f5; border-left: 3px solid #6a1b9a; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Mon planning</h1>
                <p>Vos événements, formations et récupérations à venir</p>
            </div>
            <i class='bx bx-calendar' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <div class="planning-header">
            <div class="planning-nav">
                <a href="planning_professionnel.php?mois=<?= $mois_prec ?>&annee=<?= $annee_prec ?>">
                    <i class='bx bx-chevron-left'></i>
                </a>
                <span class="planning-mois"><?= $noms_mois[$mois] ?> <?= $annee ?></span>
                <a href="planning_professionnel.php?mois=<?= $mois_suiv ?>&annee=<?= $annee_suiv ?>">
                    <i class='bx bx-chevron-right'></i>
                </a>
            </div>
            <a href="planning_professionnel.php" class="bouton bouton--secondaire" style="padding:0.5rem 1rem; text-decoration:none;">
                <i class='bx bx-calendar-check'></i> Aujourd'hui
            </a>
        </div>

        <div class="calendrier">
            <?php $jours_semaine = __a('planning_jours'); ?>
            <div class="calendrier-jours">
                <?php foreach ($jours_semaine as $j): ?>
                <div class="calendrier-jour-header"><?= $j ?></div>
                <?php endforeach; ?>
            </div>
            <div class="calendrier-cellules">
                <?php for ($i = 0; $i < $offset; $i++): ?>
                    <div class="cellule-jour cellule-vide"></div>
                <?php endfor; ?>

                <?php for ($j = 1; $j <= $nb_jours; $j++):
                    $est_aujourd_hui = ($j === $aujourd_hui_j && $mois === $aujourd_hui_m && $annee === $aujourd_hui_a);
                    $ev_du_jour = $events_par_jour[$j] ?? [];
                ?>
                    <div class="cellule-jour <?= $est_aujourd_hui ? 'cellule-aujourd-hui' : '' ?>">
                        <div class="num-jour"><?= $j ?></div>
                        <?php foreach ($ev_du_jour as $ev):
                            $type_planning = $ev['_type_planning'] ?? '';
                            if ($type_planning === 'recuperation') {
                                $classe    = 'evenement-plannings--recuperation';
                                $titre_ev  = 'Récup. ' . ($ev['titre'] ?? $ev['code'] ?? 'objet');
                            } else {
                                $type = strtolower($ev['type_activite'] ?? $ev['type'] ?? '');
                                $classe = match($type) {
                                    'formation' => 'evenement-plannings--formation',
                                    'atelier'   => 'evenement-plannings--atelier',
                                    default     => '',
                                };
                                $titre_ev = $ev['titre'] ?? $ev['nom'] ?? $ev['libelle'] ?? 'Événement';
                            }
                        ?>
                            <div class="evenement-plannings <?= $classe ?>" title="<?= htmlspecialchars($titre_ev) ?>">
                                <?= htmlspecialchars(mb_strimwidth($titre_ev, 0, 22, '…')) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <?php if ($nb_total === 0): ?>
            <div class="alerte" style="background:#e8f5e9; color:#2e7d32; border:1px solid #a5d6a7; border-radius:.75rem; padding:0.9rem 1.25rem; margin-top:1rem; font-size:.9rem;">
                <i class='bx bx-info-circle'></i> Aucun événement ou récupération planifié ce mois-ci.
            </div>
        <?php endif; ?>

        <div class="legende">
            <div class="legende-item"><div class="legende-couleur event"></div> Événement</div>
            <div class="legende-item"><div class="legende-couleur formation"></div> Formation</div>
            <div class="legende-item"><div class="legende-couleur atelier"></div> Atelier</div>
            <div class="legende-item"><div class="legende-couleur recuperation"></div> Récupération en attente</div>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
