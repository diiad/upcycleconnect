<?php
session_start();
require_once 'session_salarie.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

// Navigation mois
$mois = (int)($_GET['mois'] ?? date('n'));
$an   = (int)($_GET['an']   ?? date('Y'));
if ($mois < 1)  { $mois = 12; $an--; }
if ($mois > 12) { $mois = 1;  $an++; }

$mois_prev = $mois - 1; $an_prev = $an;
if ($mois_prev < 1)  { $mois_prev = 12; $an_prev--; }
$mois_next = $mois + 1; $an_next = $an;
if ($mois_next > 12) { $mois_next = 1;  $an_next++; }

$noms_mois = ['','Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
$noms_jours = ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'];

// Activités du salarié
$rAct = Http::get('http://localhost:8080/activites', [], $token);
$toutes = is_array($rAct['data'] ?? null) ? $rAct['data'] : [];
$mes_act = array_filter($toutes, fn($a) => ($a['id_salarie'] ?? '') === $id_user);

// Indexer par jour (YYYY-MM-DD)
$par_jour = [];
foreach ($mes_act as $a) {
    $ts = strtotime($a['date_activite'] ?? '');
    if (!$ts) continue;
    $jour = date('Y-m-d', $ts);
    $par_jour[$jour][] = $a;
}

// Activités à venir (liste)
$now = time();
$a_venir = array_values(array_filter($mes_act, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));
usort($a_venir, fn($a, $b) => strtotime($a['date_activite']) - strtotime($b['date_activite']));

// Réservations pour compter les inscrits
$rRes = Http::get('http://localhost:8080/reservations', [], $token);
$reservations = is_array($rRes['data'] ?? null) ? $rRes['data'] : [];
$inscrits_count = [];
foreach ($reservations as $r) {
    $ida = $r['id_activite'] ?? '';
    $inscrits_count[$ida] = ($inscrits_count[$ida] ?? 0) + 1;
}

// Calcul calendrier
$premier_jour_mois = mktime(0, 0, 0, $mois, 1, $an);
$nb_jours = (int)date('t', $premier_jour_mois);
$jour_semaine_debut = (int)date('N', $premier_jour_mois); // 1=lun … 7=dim

function couleurType(string $t): array {
    return match($t) {
        'formation' => ['#1976d2', '#e3f2fd', 'Formation'],
        'atelier'   => ['#2e7d32', '#e8f5e9', 'Atelier'],
        'evenement' => ['#e65100', '#fff3e0', 'Événement'],
        default     => ['#757575', '#f5f5f5', ucfirst($t)],
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Planning - UpcycleConnect Salarié</title>
    <style>
        /* ── Calendrier ── */
        .planning-wrapper { display: grid; grid-template-columns: 1fr 320px; gap: 1.5rem; align-items: start; }
        @media (max-width: 900px) { .planning-wrapper { grid-template-columns: 1fr; } }

        .cal-nav {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1rem;
        }
        .cal-nav h2 { font-size: 1.2rem; font-weight: 700; color: var(--premiere-couleur-foncee); }
        .cal-nav a {
            display: inline-flex; align-items: center; gap:.25rem;
            padding: .4rem .9rem; border-radius: .5rem; font-size: .85rem; font-weight: 600;
            background: var(--premiere-couleur-claire); color: var(--premiere-couleur-foncee);
            text-decoration: none; transition: background .2s;
        }
        .cal-nav a:hover { background: var(--premiere-couleur); color: white; }

        .cal-grille { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; }
        .cal-entete {
            text-align: center; font-size: .75rem; font-weight: 700;
            padding: .5rem 0; color: #888; text-transform: uppercase;
        }
        .cal-jour {
            min-height: 90px; background: white;
            border: 1px solid var(--couleur-bordure, #e0e0e0);
            border-radius: .5rem; padding: .4rem .35rem;
            position: relative;
        }
        .cal-jour--vide { background: #fafafa; }
        .cal-jour--today { border-color: var(--premiere-couleur); border-width: 2px; }
        .cal-num {
            font-size: .78rem; font-weight: 700; color: #aaa;
            display: block; text-align: right; margin-bottom: .25rem;
        }
        .cal-jour--today .cal-num { color: var(--premiere-couleur); }
        .cal-event {
            display: block; border-radius: .3rem; padding: .1rem .3rem;
            font-size: .68rem; font-weight: 600; margin-bottom: 2px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            cursor: pointer; text-decoration: none;
        }
        .cal-more { font-size: .65rem; color: #aaa; padding: .1rem .3rem; }

        /* ── Légende ── */
        .legende { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .legende-item { display: flex; align-items: center; gap: .35rem; font-size: .78rem; font-weight: 600; }
        .legende-dot { width: 10px; height: 10px; border-radius: 50%; }

        /* ── Panneau latéral ── */
        .panel-lateral { display: flex; flex-direction: column; gap: 1rem; }
        .panel-card { background: white; border-radius: 1rem; border: 1px solid var(--couleur-bordure); padding: 1.25rem; }
        .panel-card h3 { font-size: .95rem; font-weight: 700; margin: 0 0 1rem; color: var(--premiere-couleur-foncee); }

        .event-item {
            display: flex; align-items: flex-start; gap: .6rem;
            padding: .6rem 0; border-bottom: 1px solid #f0f0f0;
        }
        .event-item:last-child { border-bottom: none; padding-bottom: 0; }
        .event-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; margin-top: .3rem; }
        .event-info { flex: 1; min-width: 0; }
        .event-titre { font-size: .85rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .event-meta { font-size: .75rem; color: #888; }
        .event-inscrits { font-size: .72rem; font-weight: 600; color: var(--premiere-couleur); }

        .stats-mini { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
        .stat-mini { text-align: center; background: var(--premiere-couleur-claire, #e8f5e9); border-radius: .75rem; padding: .75rem; }
        .stat-mini .val { font-size: 1.4rem; font-weight: 800; color: var(--premiere-couleur); display: block; }
        .stat-mini .lbl { font-size: .72rem; color: #666; }

        .btn-creer-planning {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            width: 100%; padding: .7rem; border-radius: .75rem;
            background: var(--premiere-couleur); color: white;
            font-weight: 700; font-size: .9rem; text-decoration: none;
            transition: background .2s;
        }
        .btn-creer-planning:hover { background: var(--premiere-couleur-foncee); }

        .vide-mois { text-align: center; padding: 2rem 1rem; color: #aaa; grid-column: 1/-1; }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <div class="accueil__bienvenue carte" style="margin-bottom:1.5rem;">
                    <div>
                        <h1 class="accueil__titre">Planning</h1>
                        <p style="margin:0; color:#666;">Vue calendrier de vos activités planifiées</p>
                    </div>
                    <i class='bx bx-calendar-check' style="font-size:2.5rem; color:var(--premiere-couleur);"></i>
                </div>

                <div class="planning-wrapper">

                    <!-- Calendrier -->
                    <div>
                        <!-- Navigation -->
                        <div class="cal-nav">
                            <a href="planning.php?mois=<?= $mois_prev ?>&an=<?= $an_prev ?>">
                                <i class='bx bx-chevron-left'></i> Préc.
                            </a>
                            <h2><?= $noms_mois[$mois] ?> <?= $an ?></h2>
                            <a href="planning.php?mois=<?= $mois_next ?>&an=<?= $an_next ?>">
                                Suiv. <i class='bx bx-chevron-right'></i>
                            </a>
                        </div>

                        <!-- Légende -->
                        <div class="legende">
                            <?php foreach (['formation'=>'Formation','atelier'=>'Atelier','evenement'=>'Événement'] as $k => $lbl):
                                [$col] = couleurType($k); ?>
                            <div class="legende-item">
                                <span class="legende-dot" style="background:<?= $col ?>;"></span>
                                <?= $lbl ?>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Grille -->
                        <div class="cal-grille">
                            <?php foreach ($noms_jours as $j): ?>
                                <div class="cal-entete"><?= $j ?></div>
                            <?php endforeach; ?>

                            <?php
                            // Cases vides avant le 1er
                            for ($v = 1; $v < $jour_semaine_debut; $v++): ?>
                                <div class="cal-jour cal-jour--vide"></div>
                            <?php endfor; ?>

                            <?php
                            $today = date('Y-m-d');
                            for ($d = 1; $d <= $nb_jours; $d++):
                                $date_str = sprintf('%04d-%02d-%02d', $an, $mois, $d);
                                $events   = $par_jour[$date_str] ?? [];
                                $is_today = ($date_str === $today);
                            ?>
                            <div class="cal-jour <?= $is_today ? 'cal-jour--today' : '' ?>">
                                <span class="cal-num"><?= $d ?></span>
                                <?php
                                $max_affichage = 3;
                                foreach (array_slice($events, 0, $max_affichage) as $ev):
                                    $type = $ev['type_activite'] ?? 'evenement';
                                    [$col, $bg, $lbl_t] = couleurType($type);
                                    $ts_ev = strtotime($ev['date_activite'] ?? '');
                                    $heure = $ts_ev ? date('H\hi', $ts_ev) : '';
                                ?>
                                <span class="cal-event"
                                      style="background:<?= $bg ?>; color:<?= $col ?>;"
                                      title="<?= htmlspecialchars($ev['titre'] ?? '') ?> — <?= htmlspecialchars($heure) ?>">
                                    <?= htmlspecialchars(mb_substr($ev['titre'] ?? '', 0, 14)) ?><?= mb_strlen($ev['titre'] ?? '') > 14 ? '…' : '' ?>
                                </span>
                                <?php endforeach; ?>
                                <?php if (count($events) > $max_affichage): ?>
                                    <span class="cal-more">+<?= count($events) - $max_affichage ?> autre<?= count($events) - $max_affichage > 1 ? 's' : '' ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endfor; ?>

                            <?php
                            // Cases vides après le dernier jour
                            $dernier_jour_sem = (int)date('N', mktime(0,0,0,$mois,$nb_jours,$an));
                            for ($v = $dernier_jour_sem; $v < 7; $v++): ?>
                                <div class="cal-jour cal-jour--vide"></div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Panneau latéral -->
                    <div class="panel-lateral">

                        <!-- Bouton créer -->
                        <a href="activites.php" class="btn-creer-planning">
                            <i class='bx bx-plus'></i> Nouvelle activité
                        </a>

                        <!-- Stats du mois -->
                        <?php
                        $act_ce_mois = array_filter($mes_act, function($a) use ($an, $mois) {
                            $ts = strtotime($a['date_activite'] ?? '');
                            return $ts && (int)date('n', $ts) === $mois && (int)date('Y', $ts) === $an;
                        });
                        $nb_mois = count($act_ce_mois);
                        $inscrits_mois = 0;
                        foreach ($act_ce_mois as $a) {
                            $inscrits_mois += $inscrits_count[$a['id_activite'] ?? ''] ?? 0;
                        }
                        ?>
                        <div class="panel-card">
                            <h3><i class='bx bx-bar-chart-alt'></i> <?= $noms_mois[$mois] ?></h3>
                            <div class="stats-mini">
                                <div class="stat-mini">
                                    <span class="val"><?= $nb_mois ?></span>
                                    <span class="lbl">activité<?= $nb_mois > 1 ? 's' : '' ?></span>
                                </div>
                                <div class="stat-mini">
                                    <span class="val"><?= $inscrits_mois ?></span>
                                    <span class="lbl">inscrit<?= $inscrits_mois > 1 ? 's' : '' ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Prochaines activités -->
                        <div class="panel-card">
                            <h3><i class='bx bx-time-five'></i> Prochaines activités</h3>
                            <?php if (empty($a_venir)): ?>
                                <p style="color:#aaa; font-size:.85rem; margin:0;">Aucune activité à venir.</p>
                            <?php else: ?>
                            <?php foreach (array_slice($a_venir, 0, 6) as $ev):
                                $type = $ev['type_activite'] ?? 'evenement';
                                [$col] = couleurType($type);
                                $ts_ev = strtotime($ev['date_activite'] ?? '');
                                $date_fmt = $ts_ev ? date('d/m/Y', $ts_ev) : '—';
                                $heure    = $ts_ev ? date('H\hi', $ts_ev)  : '';
                                $nb_ins   = $inscrits_count[$ev['id_activite'] ?? ''] ?? 0;
                                $cap      = $ev['capacite_max'] ?? null;
                            ?>
                            <div class="event-item">
                                <span class="event-dot" style="background:<?= $col ?>;"></span>
                                <div class="event-info">
                                    <div class="event-titre"><?= htmlspecialchars($ev['titre'] ?? '') ?></div>
                                    <div class="event-meta"><?= $date_fmt ?><?= $heure ? ' · '.$heure : '' ?><?= $ev['lieu'] ? ' · '.htmlspecialchars(mb_substr($ev['lieu'], 0, 20)) : '' ?></div>
                                    <div class="event-inscrits">
                                        <i class='bx bx-group'></i>
                                        <?= $nb_ins ?> inscrit<?= $nb_ins > 1 ? 's' : '' ?>
                                        <?php if ($cap !== null): ?> / <?= $cap ?> pl.<?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (count($a_venir) > 6): ?>
                                <p style="text-align:center; margin:.75rem 0 0; font-size:.8rem;">
                                    <a href="activites.php?quand=avenir" style="color:var(--premiere-couleur); font-weight:600;">
                                        Voir toutes (<?= count($a_venir) ?>)
                                    </a>
                                </p>
                            <?php endif; ?>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
