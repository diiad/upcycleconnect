<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}



$rObjets     = Http::get('http://localhost:8080/objets', [], $_SESSION['token'] ?? null);
$tous_objets = is_array($rObjets['data'] ?? null) ? $rObjets['data'] : [];

$objets_dispo = [];
$mes_objets   = [];
foreach ($tous_objets as $o) {
    if (($o['id_user'] ?? '') === ($_SESSION['id_user'] ?? '')) {
        $mes_objets[] = $o;
    } elseif (($o['statut_validation'] ?? '') === 'validé') {
        $objets_dispo[] = $o;
    }
}
usort($objets_dispo, fn($a,$b) => strtotime($b['date_depot'] ?? '0') - strtotime($a['date_depot'] ?? '0'));

$rDepots     = Http::get('http://localhost:8080/depots',                [], $_SESSION['token'] ?? null);
$rConteneurs = Http::get('http://localhost:8080/conteneurs',            [], $_SESSION['token'] ?? null);
$rPending    = Http::get('http://localhost:8080/recuperations-pending/user/' . ($_SESSION['id_user'] ?? ''), [], $_SESSION['token'] ?? null);
$rAllPending = Http::get('http://localhost:8080/recuperations-pending', [], $_SESSION['token'] ?? null);
$pending         = is_array($rPending['data']    ?? null) ? $rPending['data']    : [];
$tous_depots     = is_array($rDepots['data']     ?? null) ? $rDepots['data']     : [];
$tous_conteneurs = is_array($rConteneurs['data'] ?? null) ? $rConteneurs['data'] : [];
$all_pending     = is_array($rAllPending['data'] ?? null) ? $rAllPending['data'] : [];

// id_box → conteneur
$conteneurs_map = [];
foreach ($tous_conteneurs as $c) {
    $conteneurs_map[$c['id_box']] = $c;
}

// depots réclamés par n'importe quel pro
$depots_claimed = [];
foreach ($all_pending as $p) {
    $depots_claimed[$p['id_depot'] ?? ''] = true;
}

// depots encore disponibles = pas récupérés ET pas réclamés
$depots_actifs = [];
foreach ($tous_depots as $dep) {
    if (empty($dep['date_recuperation']) && !isset($depots_claimed[$dep['id_depot'] ?? ''])) {
        $depots_actifs[$dep['id_objet']] = $dep;
    }
}

// valides en box et non pris
$objets_conteneur = array_values(
    array_filter($tous_objets, fn($o) =>
        ($o['statut_validation'] ?? '') === 'validé' &&
        isset($depots_actifs[$o['id_objet'] ?? ''])
    )
);

// abo actif
$rAbos      = Http::get('http://localhost:8080/abonnements', [], $_SESSION['token'] ?? null);
$tous_abos  = is_array($rAbos['data'] ?? null) ? $rAbos['data'] : [];
$rTypes     = Http::get('http://localhost:8080/type-abonnements', [], $_SESSION['token'] ?? null);
$tous_types = is_array($rTypes['data'] ?? null) ? $rTypes['data'] : [];
$types_map  = [];
foreach ($tous_types as $t) {
    $types_map[$t['id_type_abonnement'] ?? ''] = $t;
}

$mon_abo   = null;
$abo_actif = false;
foreach ($tous_abos as $a) {
    if (($a['id_user_pro'] ?? '') === ($_SESSION['id_user'] ?? '')) {
        if ($mon_abo === null || strtotime($a['date_fin'] ?? '0') > strtotime($mon_abo['date_fin'] ?? '0')) {
            $mon_abo = $a;
        }
    }
}
$abo_type  = null;
$abo_jours = 0;
if ($mon_abo) {
    $abo_actif = strtotime($mon_abo['date_fin']) >= time();
    $abo_type  = $types_map[$mon_abo['id_type_abonnement'] ?? ''] ?? null;
    $abo_jours = max(0, (int) ceil((strtotime($mon_abo['date_fin']) - time()) / 86400));
}


$rActiv    = Http::get('http://localhost:8080/activites', [], $_SESSION['token'] ?? null);
$activites = is_array($rActiv['data'] ?? null) ? $rActiv['data'] : [];
$a_venir   = array_values(array_filter($activites, fn($a) => strtotime($a['date_activite'] ?? '0') > time()));
usort($a_venir, fn($a,$b) => strtotime($a['date_activite'] ?? '0') - strtotime($b['date_activite'] ?? '0'));


$nb_dispo  = count($objets_dispo);
$nb_events = count($a_venir);
$score     = (int)($user['upcycling_score'] ?? 0);
$co2       = round($score * 2.5);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Accueil Professionnel - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <!-- bienvenue -->
        <div class="accueil__bienvenue carte professionnel">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Bonjour <?= htmlspecialchars($user['prenom'] ?? '') ?> !</h1>
                <div class="accueil__badge-abonnement">
                    <?php if ($mon_abo && $abo_actif): ?>
                        <span class="badge premium">
                            <i class='bx bx-badge-check'></i>
                            <?= htmlspecialchars($abo_type['nom'] ?? 'Abonnement actif') ?>
                        </span>
                    <?php elseif ($mon_abo && !$abo_actif): ?>
                        <span class="badge" style="background:#fdecea;color:#c62828;">
                            <i class='bx bx-x-circle'></i> Abonnement expiré
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#f5f5f5;color:#888;">
                            <i class='bx bx-info-circle'></i> Aucun abonnement
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($mon_abo && $abo_actif && $abo_type): ?>
                    <p class="accueil__info-abonnement">
                        Valide jusqu'au <?= date('d/m/Y', strtotime($mon_abo['date_fin'])) ?>
                        &bull; <?= number_format((float)($abo_type['prix'] ?? 0), 2, ',', '') ?> €
                        &bull; <strong><?= $abo_jours ?> j restants</strong>
                    </p>
                <?php elseif ($mon_abo && !$abo_actif): ?>
                    <p class="accueil__info-abonnement">
                        Expiré le <?= date('d/m/Y', strtotime($mon_abo['date_fin'])) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="accueil__stats-rapides">
                <div class="stat-chiffre">
                    <span class="stat-valeur"><?= count($mes_objets) ?></span>
                    <span class="stat-label">Mes annonces</span>
                </div>
                <div class="stat-chiffre">
                    <span class="stat-valeur"><?= $score ?></span>
                    <span class="stat-label">Score UpcycleConnect</span>
                </div>
            </div>
        </div>

        <div class="kpi-grille">
            <div class="carte carte--kpi">
                <i class='bx bx-package'></i>
                <div>
                    <span class="kpi-valeur"><?= $nb_dispo ?></span>
                    <span class="kpi-label">Objets disponibles</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-calendar-event'></i>
                <div>
                    <span class="kpi-valeur"><?= $nb_events ?></span>
                    <span class="kpi-label">Événements à venir</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-tag'></i>
                <div>
                    <span class="kpi-valeur"><?= count($mes_objets) ?></span>
                    <span class="kpi-label">Mes annonces</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-leaf'></i>
                <div>
                    <span class="kpi-valeur"><?= $score ?> kg</span>
                    <span class="kpi-label">Score écologique</span>
                </div>
            </div>
        </div>


        <!-- pending -->
        <?php if (!empty($pending)): ?>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">
                    <i class='bx bx-time-five'></i> À récupérer
                    <span style="background:#f9a825;color:#fff;border-radius:2rem;padding:.1rem .55rem;font-size:.8rem;margin-left:.4rem;"><?= count($pending) ?></span>
                </h2>
                <a href="annonces_professionnel.php" class="section__lien">Voir toutes les annonces <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="liste-objets">
                <?php foreach ($pending as $p): ?>
                    <article class="carte objet-liste" style="border-left:4px solid #f9a825;">
                        <div class="objet-liste__info">
                            <h3><?= htmlspecialchars($p['titre'] ?? 'Objet') ?></h3>
                            <p style="font-size:.8rem;color:#888;">
                                <i class='bx bx-time'></i>
                                Réclamé le <?= date('d/m/Y à H:i', strtotime($p['date_reclamation'] ?? 'now')) ?>
                            </p>
                            <p>
                                <code style="font-size:.75rem;color:#666;"><?= htmlspecialchars($p['code'] ?? '') ?></code>
                            </p>
                        </div>
                        <span class="badge-statut en-cours">En attente</span>
                        <div style="display:flex;flex-direction:column;gap:.4rem;align-items:flex-end;">
                            <a href="recuperation_confirmation.php?code=<?= urlencode($p['code'] ?? '') ?>&titre=<?= urlencode($p['titre'] ?? '') ?>&id_depot=<?= urlencode($p['id_depot'] ?? '') ?>&id_box=<?= urlencode($p['id_box'] ?? '') ?>&id_recup=<?= urlencode($p['id_recup'] ?? '') ?>"
                               class="bouton bouton--petit">
                                <i class='bx bx-barcode'></i> Code-barre
                            </a>
                            <form method="POST" action="traitements/recuperation_confirmer.php">
                                <input type="hidden" name="id_depot" value="<?= htmlspecialchars($p['id_depot'] ?? '') ?>">
                                <input type="hidden" name="id_box"   value="<?= htmlspecialchars($p['id_box']   ?? '') ?>">
                                <input type="hidden" name="code"     value="<?= htmlspecialchars($p['code']     ?? '') ?>">
                                <input type="hidden" name="titre"    value="<?= htmlspecialchars($p['titre']    ?? '') ?>">
                                <input type="hidden" name="id_recup" value="<?= htmlspecialchars($p['id_recup'] ?? '') ?>">
                                <button type="submit" class="bouton bouton--petit bouton--validation">
                                    <i class='bx bx-check'></i> J'ai scanné
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- conteneur -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">
                    <i class='bx bx-box'></i> Objets disponibles en conteneur
                </h2>
                <a href="annonces_professionnel.php" class="section__lien">Toutes les annonces <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="liste-objets">
                <?php if (empty($objets_conteneur)): ?>
                    <p style="color:#999;font-style:italic;">
                        Aucun objet validé en conteneur pour le moment.
                        <?php if (empty($tous_depots)): ?>
                            <br><small>Aucun dépôt trouvé — déposez un objet dans un conteneur depuis le back-office.</small>
                        <?php elseif (empty(array_filter($tous_depots, fn($d) => empty($d['date_recuperation'])))): ?>
                            <br><small>Tous les dépôts ont déjà été récupérés.</small>
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <?php foreach (array_slice($objets_conteneur, 0, 6) as $o):
                        $id_objet = $o['id_objet'] ?? '';
                        $depot    = $depots_actifs[$id_objet];
                        $id_depot = $depot['id_depot'] ?? '';
                        $id_box   = $depot['id_box']   ?? '';
                        $code     = $depot['code_barre_unique'] ?? '';
                        $cont     = $conteneurs_map[$id_box] ?? null;
                        $loc      = $cont ? htmlspecialchars($cont['localisation'] ?? 'Emplacement inconnu') : 'Emplacement inconnu';
                        $est_payant = (float)($o['prix'] ?? 0) > 0;
                    ?>
                        <article class="carte objet-liste">
                            <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                 alt="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                 class="objet-liste__image"
                                 onerror="this.style.display='none'">
                            <div class="objet-liste__info">
                                <h3><?= htmlspecialchars($o['titre'] ?? 'Sans titre') ?></h3>
                                <p>
                                    <i class='bx bx-map-pin'></i> <?= $loc ?>
                                </p>
                                <p>
                                    <?php if ($est_payant): ?>
                                        <i class='bx bx-euro'></i> <?= number_format((float)$o['prix'], 2, ',', '') ?> €
                                    <?php else: ?>
                                        <i class='bx bx-gift'></i> Don gratuit
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="badge-statut dispo">En conteneur</span>
                            <?php if ($est_payant): ?>
                                <a href="paiement_simulation.php?id_depot=<?= urlencode($id_depot) ?>&id_objet=<?= urlencode($id_objet) ?>&id_box=<?= urlencode($id_box) ?>&code=<?= urlencode($code) ?>&titre=<?= urlencode($o['titre'] ?? '') ?>&prix=<?= urlencode($o['prix'] ?? '0') ?>"
                                   class="bouton bouton--petit">
                                    <i class='bx bx-credit-card'></i> Payer
                                </a>
                            <?php else: ?>
                                <form method="POST" action="traitements/recuperation_create.php" style="display:inline;">
                                    <input type="hidden" name="id_depot" value="<?= htmlspecialchars($id_depot) ?>">
                                    <input type="hidden" name="id_box"   value="<?= htmlspecialchars($id_box) ?>">
                                    <input type="hidden" name="code"     value="<?= htmlspecialchars($code) ?>">
                                    <input type="hidden" name="titre"    value="<?= htmlspecialchars($o['titre'] ?? '') ?>">
                                    <button type="submit" class="bouton bouton--petit">
                                        <i class='bx bx-check'></i> Récupérer
                                    </button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Prochains événements & formations</h2>
                <a href="evenements_professionnel.php" class="section__lien">Voir l'agenda <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux">
                <?php if (empty($a_venir)): ?>
                    <p style="color:#999;font-style:italic;grid-column:1/-1;">Aucun événement à venir pour le moment.</p>
                <?php else: ?>
                    <?php foreach (array_slice($a_venir, 0, 2) as $ev):
                        $ts   = strtotime($ev['date_activite'] ?? '');
                        $type = strtolower($ev['type_activite'] ?? 'atelier');
                        $nb   = (int)($ev['capacite_max'] ?? 0);
                    ?>
                        <article class="carte evenement">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $ts ? date('d', $ts) : '--' ?></span>
                                <span class="carte__mois"><?= $ts ? strtoupper(date('M', $ts)) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <h3 class="carte__titre"><?= htmlspecialchars($ev['titre'] ?? '') ?></h3>
                                <p class="carte__info">
                                    <i class='bx bx-map-pin'></i>
                                    <?= htmlspecialchars($ev['lieu'] ?? '') ?>
                                    <?= $ts ? ' - ' . date('H\hi', $ts) : '' ?>
                                </p>
                                <?php if ($nb > 0): ?>
                                    <span class="carte__badge info"><?= $nb ?> place(s)</span>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Mes annonces en cours</h2>
                <a href="annonces_professionnel.php" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <?php if (empty($mes_objets)): ?>
                <p style="color:#999; padding:1rem;">Aucune annonce déposée pour le moment.
                    <a href="annonces_professionnel.php" style="color:var(--premiere-couleur);font-weight:600;">Déposer ma première annonce →</a>
                </p>
            <?php else: ?>
                <div class="grille-cartes grille-cartes--deux">
                    <?php foreach (array_slice($mes_objets, 0, 2) as $o):
                        $statut = strtolower($o['statut_validation'] ?? '');
                        $cls    = str_contains($statut, 'valid') ? 'dispo'
                                : (str_contains($statut, 'attente') ? 'en-cours'
                                : (str_contains($statut, 'refus') ? 'alerte' : 'en-cours'));
                        $label  = str_contains($statut, 'valid') ? 'Validée'
                                : (str_contains($statut, 'attente') ? 'En attente'
                                : (str_contains($statut, 'refus') ? 'Refusée' : ucfirst($statut)));
                    ?>
                        <article class="carte objet-liste">
                            <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                 alt="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                 class="objet-liste__image"
                                 onerror="this.style.display='none'">
                            <div class="objet-liste__info">
                                <h3><?= htmlspecialchars($o['titre'] ?? 'Sans titre') ?></h3>
                                <p>
                                    <?= isset($o['date_depot'])
                                        ? 'Déposée le ' . date('d/m/Y', strtotime($o['date_depot']))
                                        : (($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . ' €' : 'Don') ?>
                                </p>
                            </div>
                            <span class="badge-statut <?= $cls ?>"><?= $label ?></span>
                            <a href="annonces_professionnel.php" class="bouton bouton--petit">Voir</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre">Impact écologique</h2>
            <div class="stats-impact">
                <div class="carte carte--impact">
                    <i class='bx bx-trash'></i>
                    <div>
                        <span class="impact-valeur"><?= $score ?> kg</span>
                        <span class="impact-label">Déchets évités</span>
                    </div>
                </div>
                <div class="carte carte--impact">
                    <i class='bx bx-cloud'></i>
                    <div>
                        <span class="impact-valeur"><?= $co2 ?> kg</span>
                        <span class="impact-label">CO₂ évité</span>
                    </div>
                </div>
                <div class="carte carte--impact">
                    <i class='bx bx-package'></i>
                    <div>
                        <span class="impact-valeur"><?= count($mes_objets) + $nb_dispo ?></span>
                        <span class="impact-label">Objets en circulation</span>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>

    <script src="assets/js/accueil.js"></script>
</body>
</html>
