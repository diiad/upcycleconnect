<?php
session_start();
require_once 'traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

$rProjets = Http::get('http://localhost:8080/projets', [], $token);
$rUsers   = Http::get('http://localhost:8080/users',   [], $token);

$tous_projets = is_array($rProjets['data'] ?? null) ? $rProjets['data'] : [];
$all_users    = is_array($rUsers['data']   ?? null) ? $rUsers['data']   : [];

$users_map = [];
foreach ($all_users as $u) {
    $users_map[$u['id_user']] = [
        'nom'    => trim(($u['prenom'] ?? '') . ' ' . strtoupper($u['nom'] ?? '')),
        'ville'  => $u['ville'] ?? '',
        'role'   => $u['role'] ?? '',
        'id'     => $u['id_user'] ?? '',
    ];
}

// charger les étapes de chaque projet
$etapes_par_projet = [];
foreach ($tous_projets as $p) {
    $rE = Http::get('http://localhost:8080/projets/' . urlencode($p['id_projet']) . '/etapes', [], $token);
    $et = is_array($rE['data'] ?? null) ? $rE['data'] : [];
    $etapes_par_projet[$p['id_projet']] = $et;
}

// vue détail
$projet_id = trim($_GET['projet'] ?? '');
$projet_detail = null;
if ($projet_id) {
    foreach ($tous_projets as $p) {
        if ($p['id_projet'] === $projet_id) { $projet_detail = $p; break; }
    }
    if (!$projet_detail) {
        header('Location: projets_particulier.php');
        exit;
    }
}

// filtres liste
$filtre = $_GET['filtre'] ?? 'tous';
if (!in_array($filtre, ['tous', 'en_cours', 'termine'])) $filtre = 'tous';

$projets_affiches = $tous_projets;
if ($filtre !== 'tous') {
    $projets_affiches = array_values(array_filter($tous_projets, function($p) use ($filtre, $etapes_par_projet) {
        $et    = $etapes_par_projet[$p['id_projet']] ?? [];
        $total = count($et);
        $fait  = count(array_filter($et, fn($e) => !empty($e['est_fait'])));
        $done  = $total > 0 && $fait === $total;
        return $filtre === 'termine' ? $done : !$done;
    }));
}

usort($projets_affiches, fn($a, $b) =>
    strtotime($b['date_creation'] ?? '0') - strtotime($a['date_creation'] ?? '0')
);

$nb_total   = count($tous_projets);
$nb_termine = count(array_filter($tous_projets, function($p) use ($etapes_par_projet) {
    $et = $etapes_par_projet[$p['id_projet']] ?? [];
    $t  = count($et); $f = count(array_filter($et, fn($e) => !empty($e['est_fait'])));
    return $t > 0 && $f === $t;
}));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Projets des Professionnels - UpcycleConnect</title>
    <style>
        .projets-grille {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1.25rem;
        }
        .projet-carte {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            padding: 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .projet-carte:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.12); transform: translateY(-2px); }
        .projet-carte.termine { border-color: #4caf50; }
        .projet-carte__titre { font-size: 1rem; font-weight: 700; color: #1a1a1a; margin: 0; }
        .projet-carte__pro {
            font-size: 0.82rem; color: #888;
            display: flex; align-items: center; gap: 0.3rem;
        }
        .badge-termine { display:inline-flex; align-items:center; gap:0.3rem; padding:0.18rem 0.65rem; border-radius:2rem; font-size:0.73rem; font-weight:600; background:#e8f5e9; color:#2e7d32; }
        .badge-encours { display:inline-flex; align-items:center; gap:0.3rem; padding:0.18rem 0.65rem; border-radius:2rem; font-size:0.73rem; font-weight:600; background:#fff3e0; color:#e65100; }
        .badge-vide    { display:inline-flex; align-items:center; gap:0.3rem; padding:0.18rem 0.65rem; border-radius:2rem; font-size:0.73rem; font-weight:600; background:#f5f5f5; color:#999; }
        .badge-boost   { display:inline-flex; align-items:center; gap:0.3rem; padding:0.18rem 0.65rem; border-radius:2rem; font-size:0.73rem; font-weight:600; background:#fff8e1; color:#f57f17; }
        .progress-bar-wrap { background:#eee; border-radius:2rem; height:7px; overflow:hidden; }
        .progress-bar-fill { height:100%; border-radius:2rem; background:linear-gradient(90deg,#66bb6a,#2e7d32); }
        .progress-label { font-size:0.78rem; color:#aaa; display:flex; justify-content:space-between; margin-bottom:0.2rem; }
        /* détail */
        .checklist-wrap { max-width: 620px; }
        .checklist-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.85rem 1rem;
            background: #fff; border-radius: 0.75rem;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06);
            margin-bottom: 0.55rem;
        }
        .checklist-item.fait { background: #f1f8f1; }
        .checklist-item__titre { flex:1; font-size:0.93rem; font-weight:500; color:#222; }
        .checklist-item.fait .checklist-item__titre { text-decoration:line-through; color:#aaa; }
        .check-icon { font-size:1.4rem; flex-shrink:0; }
        .progress-cercle {
            width:64px; height:64px; border-radius:50%; flex-shrink:0;
            background: conic-gradient(#4caf50 calc(var(--pct) * 1%), #eee 0);
            display:flex; align-items:center; justify-content:center;
        }
        .progress-cercle span {
            font-size:0.82rem; font-weight:700; color:#2e7d32;
            background:#fff; border-radius:50%;
            width:48px; height:48px;
            display:flex; align-items:center; justify-content:center;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <?php if ($projet_detail): ?>
        <!-- ============ VUE DÉTAIL (lecture seule) ============ -->
        <?php
            $etapes  = $etapes_par_projet[$projet_id] ?? [];
            $nb_t    = count($etapes);
            $nb_f    = count(array_filter($etapes, fn($e) => !empty($e['est_fait'])));
            $termine = $nb_t > 0 && $nb_f === $nb_t;
            $pct     = $nb_t > 0 ? round($nb_f / $nb_t * 100) : 0;
            $pro     = $users_map[$projet_detail['id_user'] ?? ''] ?? ['nom' => '—', 'ville' => ''];
        ?>
        <div class="accueil__section">
            <p style="margin-bottom:1.25rem; font-size:0.9rem; color:#888;">
                <a href="projets_particulier.php" style="color:var(--premiere-couleur);">← Tous les projets</a>
            </p>

            <div style="display:flex; align-items:flex-start; gap:1.25rem; flex-wrap:wrap; margin-bottom:1.75rem;">
                <div class="progress-cercle" style="--pct:<?= $pct ?>;">
                    <span><?= $pct ?>%</span>
                </div>
                <div style="flex:1; min-width:200px;">
                    <h2 style="margin:0 0 0.3rem; font-size:1.4rem;"><?= htmlspecialchars($projet_detail['titre']) ?></h2>
                    <div class="projet-carte__pro" style="margin-bottom:0.5rem;">
                        <i class='bx bx-user-circle'></i>
                        <?= htmlspecialchars($pro['nom']) ?>
                        <?php if ($pro['ville']): ?>
                            · <i class='bx bx-map-pin'></i> <?= htmlspecialchars($pro['ville']) ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($projet_detail['description'])): ?>
                        <p style="margin:0 0 0.5rem; color:#555; font-size:0.93rem; line-height:1.5;">
                            <?= nl2br(htmlspecialchars($projet_detail['description'])) ?>
                        </p>
                    <?php endif; ?>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
                        <?php if ($termine): ?>
                            <span class="badge-termine"><i class='bx bx-check-circle'></i> Projet terminé</span>
                        <?php elseif ($nb_t === 0): ?>
                            <span class="badge-vide">Aucune étape</span>
                        <?php else: ?>
                            <span class="badge-encours"><i class='bx bx-loader-alt'></i> En cours — <?= $nb_f ?>/<?= $nb_t ?> étape<?= $nb_t > 1 ? 's' : '' ?></span>
                        <?php endif; ?>
                        <?php if (!empty($projet_detail['categorie'])): ?>
                            <span style="font-size:0.8rem; color:#aaa;"><i class='bx bx-tag'></i> <?= htmlspecialchars($projet_detail['categorie']) ?></span>
                        <?php endif; ?>
                        <?php if (($pro['role'] ?? '') === 'pro' && !empty($pro['id'])): ?>
                            <a href="vitrine_pro.php?id=<?= htmlspecialchars($pro['id']) ?>"
                               target="_blank"
                               class="bouton bouton--secondaire"
                               style="font-size:0.82rem; padding:0.3rem 0.85rem;">
                                <i class='bx bx-store'></i> Voir la vitrine
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Checklist en lecture seule -->
            <div class="checklist-wrap">
                <h3 style="margin:0 0 1rem; font-size:0.95rem; font-weight:600; color:#555; text-transform:uppercase; letter-spacing:0.04em;">
                    <i class='bx bx-list-check'></i> Étapes du projet
                </h3>
                <?php if (empty($etapes)): ?>
                    <p style="color:#bbb; font-style:italic;">Ce projet n'a pas encore d'étapes renseignées.</p>
                <?php else: ?>
                    <?php foreach ($etapes as $e): ?>
                        <?php $fait = !empty($e['est_fait']); ?>
                        <div class="checklist-item <?= $fait ? 'fait' : '' ?>">
                            <i class='bx <?= $fait ? "bx-check-circle" : "bxs-circle" ?> check-icon'
                               style="color:<?= $fait ? '#4caf50' : '#ddd' ?>;"></i>
                            <span class="checklist-item__titre"><?= htmlspecialchars($e['titre']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php else: ?>
        <!-- ============ VUE LISTE ============ -->

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Projets des professionnels</h1>
                <p>Découvrez les projets d'upcycling portés par nos artisans et pros partenaires</p>
            </div>
            <i class='bx bx-folder-open' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">
                    <?= $filtre === 'termine' ? 'Projets terminés' : ($filtre === 'en_cours' ? 'Projets en cours' : 'Tous les projets') ?>
                </h2>
                <div class="filtres">
                    <a href="?filtre=tous"     class="bouton bouton--petit <?= $filtre === 'tous'     ? 'actif-filtre' : '' ?>">Tous (<?= $nb_total ?>)</a>
                    <a href="?filtre=en_cours" class="bouton bouton--petit <?= $filtre === 'en_cours' ? 'actif-filtre' : '' ?>">En cours (<?= $nb_total - $nb_termine ?>)</a>
                    <a href="?filtre=termine"  class="bouton bouton--petit <?= $filtre === 'termine'  ? 'actif-filtre' : '' ?>">Terminés (<?= $nb_termine ?>)</a>
                </div>
            </div>

            <?php if (empty($projets_affiches)): ?>
                <p style="color:#999; padding:1rem;">Aucun projet pour ce filtre.</p>
            <?php else: ?>
                <div class="projets-grille">
                    <?php foreach ($projets_affiches as $p):
                        $pid   = $p['id_projet'];
                        $et    = $etapes_par_projet[$pid] ?? [];
                        $total = count($et);
                        $fait  = count(array_filter($et, fn($e) => !empty($e['est_fait'])));
                        $done  = $total > 0 && $fait === $total;
                        $pct_p = $total > 0 ? round($fait / $total * 100) : 0;
                        $pro   = $users_map[$p['id_user'] ?? ''] ?? ['nom' => '—', 'ville' => ''];
                    ?>
                    <a href="projets_particulier.php?projet=<?= urlencode($pid) ?>"
                       class="projet-carte <?= $done ? 'termine' : '' ?>">

                        <?php if (!empty($p['promo'])): ?>
                            <div style="margin-bottom:0.5rem;">
                                <span class="badge-boost"><i class='bx bx-rocket'></i> Boosté</span>
                            </div>
                        <?php endif; ?>

                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                            <h3 class="projet-carte__titre"><?= htmlspecialchars($p['titre']) ?></h3>
                            <?php if ($done): ?>
                                <span class="badge-termine"><i class='bx bx-check-circle'></i> Terminé</span>
                            <?php elseif ($total === 0): ?>
                                <span class="badge-vide">—</span>
                            <?php else: ?>
                                <span class="badge-encours"><?= $fait ?>/<?= $total ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="projet-carte__pro">
                            <i class='bx bx-user-circle'></i> <?= htmlspecialchars($pro['nom']) ?>
                            <?php if ($pro['ville']): ?>
                                · <i class='bx bx-map-pin'></i> <?= htmlspecialchars($pro['ville']) ?>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($p['description'])): ?>
                            <p style="font-size:0.85rem; color:#666; margin:0; line-height:1.4;">
                                <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 90, '…')) ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($total > 0): ?>
                            <div>
                                <div class="progress-label">
                                    <span><?= $fait ?> étape<?= $fait > 1 ? 's' : '' ?> sur <?= $total ?></span>
                                    <span><?= $pct_p ?>%</span>
                                </div>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar-fill" style="width:<?= $pct_p ?>%;"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($p['categorie'])): ?>
                            <span style="font-size:0.77rem; color:#bbb;"><i class='bx bx-tag'></i> <?= htmlspecialchars($p['categorie']) ?></span>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
</body>
</html>
