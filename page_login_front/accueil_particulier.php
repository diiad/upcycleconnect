<?php
session_start();
require_once 'traitements/session_info.php';

$responseObjets = Http::get('http://localhost:8080/objets',    [], $_SESSION['token'] ?? null);
$tous_objets    = $responseObjets['data'] ?? [];
if (!is_array($tous_objets)) $tous_objets = [];

// events, 2 prochains
$responseActiv = Http::get('http://localhost:8080/activites', [], $_SESSION['token'] ?? null);
$rUsersAccueil = Http::get('http://localhost:8080/users',     [], $_SESSION['token'] ?? null);
$toutes_activ  = is_array($responseActiv['data']    ?? null) ? $responseActiv['data']    : [];
$users_accueil = [];
foreach (is_array($rUsersAccueil['data'] ?? null) ? $rUsersAccueil['data'] : [] as $u) {
    $users_accueil[$u['id_user']] = $u;
}
$a_venir = array_values(array_filter($toutes_activ, fn($a) => strtotime($a['date_activite'] ?? '0') > time()));
usort($a_venir, fn($a,$b) => strtotime($a['date_activite'] ?? '0') - strtotime($b['date_activite'] ?? '0'));
$proch_events = array_slice($a_venir, 0, 2);

// articles, 2 recents
$responseArticles = Http::get('http://localhost:8080/articles', [], $_SESSION['token'] ?? null);
$tous_articles    = is_array($responseArticles['data'] ?? null) ? $responseArticles['data'] : [];
usort($tous_articles, fn($a,$b) => strtotime($b['date_publi'] ?? '0') - strtotime($a['date_publi'] ?? '0'));
$conseils = array_slice($tous_articles, 0, 2);

// valides des autres
$objets_valides = [];
// Mes annonces
$mes_objets     = [];

foreach ($tous_objets as $o) {
    if (($o['id_user'] ?? '') === ($_SESSION['id_user'] ?? '')) {
        $mes_objets[] = $o;
    } elseif (($o['statut_validation'] ?? '') === 'validé') {
        $objets_valides[] = $o;
    }
}

// tri date desc
usort($objets_valides, function ($a, $b) {
    return strtotime($b['date_depot'] ?? '0') - strtotime($a['date_depot'] ?? '0');
});

// css statut
function classeStatutAccueil(string $statut): string {
    $s = strtolower($statut);
    if (str_contains($s, 'valid'))  return 'validee';
    if (str_contains($s, 'attente')) return 'en-attente';
    if (str_contains($s, 'récup'))  return 'recupere';
    if (str_contains($s, 'refus'))  return 'refus';
    return 'en-attente';
}

function labelStatutAccueil(string $statut): string {
    $s = strtolower($statut);
    if (str_contains($s, 'valid'))   return 'Validée';
    if (str_contains($s, 'attente')) return 'En attente';
    if (str_contains($s, 'récup'))   return 'Récupéré';
    if (str_contains($s, 'refus'))   return 'Refusée';
    return ucfirst($statut);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Accueil Particulier - UpcycleConnect</title>
</head>
<body>
<?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">


        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Salut <?= htmlspecialchars($user['prenom'] ?? '') ?> !</h1>
                <p class="accueil__score">
                    <i class='bx bx-leaf'></i> Ton score Upcycling : <strong><?= htmlspecialchars($user['upcycling_score'] ?? 0) ?> kg</strong> de déchets évités cette année
                </p>
                <p class="accueil__sous-score">Économie de CO₂ : <strong><?= round(($user['upcycling_score'] ?? 0) * 2.5) ?> kg</strong> 🌱</p>
            </div>
            <div class="accueil__badge-vert">
                <i class='bx bx-recycle accueil__icone-score'></i>
            </div>
        </div>


        <div class="accueil__actions">
            <button class="bouton bouton--principal" onclick="window.location.href='annonces_particulier.php'">
                <i class='bx bx-plus-circle'></i> Déposer un objet
            </button>
            <button class="bouton bouton--secondaire" onclick="window.location.href='annonces_particulier.php'">
                <i class='bx bx-search'></i> Chercher un objet
            </button>
            <button class="bouton bouton--validation" onclick="window.location.href='formations_particulier.php'">
                <i class='bx bx-calendar'></i> Mes cours
            </button>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Objets disponibles près de chez toi</h2>
                <a href="annonces_particulier.php" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($objets_valides)): ?>
                    <p style="color:#999; padding:1rem; grid-column:1/-1;">Aucun objet disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach (array_slice($objets_valides, 0, 6) as $o): ?>
                        <article class="carte objet">
                            <div class="carte__image">
                                <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                     alt="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                     onerror="this.src='assets/img/user-default.png'">
                            </div>
                            <div class="carte__contenu">
                                <h3 class="carte__titre"><?= htmlspecialchars($o['titre'] ?? '') ?></h3>
                                <p class="carte__donneur">
                                    <?= ($o['prix'] ?? 0) > 0
                                        ? '<i class=\'bx bx-euro\'></i> ' . htmlspecialchars($o['prix']) . ' €'
                                        : '<i class=\'bx bx-gift\'></i> Don gratuit' ?>
                                </p>
                                <?php if (!empty($o['description'])): ?>
                                    <p style="font-size:0.82rem; color:#777; margin:0.3rem 0 0;">
                                        <?= htmlspecialchars(mb_strimwidth($o['description'], 0, 55, '…')) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="carte__footer">
                                    <span class="carte__etat etat--disponible">Disponible</span>
                                    <button class="carte__favori"><i class='bx bx-heart'></i></button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Prochains événements</h2>
                <a href="evenements_particulier.php" class="section__lien">Voir l'agenda <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux">
                <?php if (empty($proch_events)): ?>
                    <p style="color:#999; padding:1rem; grid-column:1/-1;">Aucun événement à venir pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($proch_events as $ev):
                        $ts    = strtotime($ev['date_activite'] ?? '');
                        $nb    = (int)($ev['capacite_max'] ?? 0);
                        $type  = strtolower($ev['type_activite'] ?? '');
                        $gratuit = (float)($ev['prix'] ?? 0) <= 0;
                        $creat_ev = $users_accueil[$ev['id_salarie'] ?? ''] ?? null;
                        $nom_creat_ev = $creat_ev ? htmlspecialchars(($creat_ev['prenom'] ?? '') . ' ' . strtoupper($creat_ev['nom'] ?? '')) : null;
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
                                <p class="carte__info">
                                    <i class='bx bx-euro'></i>
                                    <?= $gratuit ? 'Gratuit' : number_format((float)$ev['prix'], 2, ',', '') . ' €' ?>
                                </p>
                                <?php if ($nb > 0): ?>
                                    <span class="carte__badge info"><?= $nb ?> place(s)</span>
                                <?php endif; ?>
                                <?php if ($nom_creat_ev): ?>
                                    <p class="carte__info" style="font-size:.78rem; color:#aaa; margin-top:.3rem;"><i class='bx bx-user'></i> <?= $nom_creat_ev ?></p>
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
                <a href="annonces_particulier.php" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <?php if (empty($mes_objets)): ?>
                <p style="color:#999; padding:1rem;">Aucune annonce déposée pour le moment.
                    <a href="annonces_particulier.php" style="color:var(--premiere-couleur); font-weight:600;">Déposer ma première annonce →</a>
                </p>
            <?php else: ?>
                <div class="grille-cartes grille-cartes--trois">
                    <?php foreach (array_slice($mes_objets, 0, 3) as $o): ?>
                        <div class="carte carte--statut">
                            <div style="display:flex; gap:0.75rem; align-items:center; flex:1; min-width:0;">
                                <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                     alt="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                     onerror="this.src='assets/img/user-default.png'"
                                     style="width:3rem; height:3rem; border-radius:0.5rem; object-fit:cover; flex-shrink:0;">
                                <div style="min-width:0;">
                                    <p class="carte__titre-petit" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        <?= htmlspecialchars($o['titre'] ?? '') ?>
                                    </p>
                                    <p class="carte__soustitre">
                                        <?= isset($o['date_depot'])
                                            ? 'Déposée le ' . date('d/m/Y', strtotime($o['date_depot']))
                                            : (($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . ' €' : 'Don') ?>
                                    </p>
                                </div>
                            </div>
                            <span class="badge-statut <?= classeStatutAccueil($o['statut_validation'] ?? '') ?>">
                                <?= labelStatutAccueil($o['statut_validation'] ?? 'En attente') ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Conseils du moment</h2>
                <a href="conseils_particulier.php" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux">
                <?php if (empty($conseils)): ?>
                    <p style="color:#999; padding:1rem; grid-column:1/-1;">Aucun article publié pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($conseils as $article):
                        $type = strtolower($article['type_article'] ?? '');
                        $icone = match($type) {
                            'conseil'            => 'bx-bulb',
                            'astuce'             => 'bx-wrench',
                            'tutoriel', 'tuto'   => 'bx-palette',
                            'formation'          => 'bx-certification',
                            default              => 'bx-leaf',
                        };
                    ?>
                        <article class="carte conseil">
                            <i class='bx <?= $icone ?> carte__icone-conseil'></i>
                            <div>
                                <h3 class="carte__titre"><?= htmlspecialchars($article['titre'] ?? '') ?></h3>
                                <p class="carte__extrait"><?= htmlspecialchars(mb_strimwidth($article['contenu'] ?? '', 0, 80, '…')) ?></p>
                                <a href="conseils_particulier.php" class="carte__lien">Lire l'article →</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>

    <script src="assets/js/accueil.js"></script>
</body>
</html>
