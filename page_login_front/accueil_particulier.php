<?php
session_start();
require_once 'traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

$rObjets     = Http::get('http://localhost:8080/objets',    [], $token);
$tous_objets = $rObjets['data'] ?? [];
if (!is_array($tous_objets)) $tous_objets = [];

// prochains événements (2)
$rActivites    = Http::get('http://localhost:8080/activites', [], $token);
$rUsers        = Http::get('http://localhost:8080/users',     [], $token);
$toutes_activ  = is_array($rActivites['data'] ?? null) ? $rActivites['data'] : [];
$users_accueil = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_accueil[$u['id_user']] = $u;
}
$a_venir = array_values(array_filter($toutes_activ, fn($a) => strtotime($a['date_activite'] ?? '0') > time()));
usort($a_venir, fn($a,$b) => strtotime($a['date_activite'] ?? '0') - strtotime($b['date_activite'] ?? '0'));
$proch_events = array_slice($a_venir, 0, 2);

// publicité active (aléatoire)
$rPub       = Http::get('http://localhost:8080/publicites/active', [], $token);
$pub_active = (($rPub['status'] ?? 0) === 200 && !empty($rPub['data'])) ? $rPub['data'] : null;

// projets pros (3 récents, boostés en priorité)
$rProjets     = Http::get('http://localhost:8080/projets', [], $token);
$tous_projets = is_array($rProjets['data'] ?? null) ? $rProjets['data'] : [];
usort($tous_projets, fn($a, $b) => (int)($b['sponsorise'] ?? 0) - (int)($a['sponsorise'] ?? 0));
$projets_vitrine = array_slice($tous_projets, 0, 3);

// articles (2 plus récents)
$rArticles     = Http::get('http://localhost:8080/articles', [], $token);
$tous_articles = is_array($rArticles['data'] ?? null) ? $rArticles['data'] : [];
usort($tous_articles, fn($a,$b) => strtotime($b['date_publi'] ?? '0') - strtotime($a['date_publi'] ?? '0'));
$conseils = array_slice($tous_articles, 0, 2);

// séparer mes objets / objets dispo des autres
$objets_valides = [];
$mes_objets     = [];

foreach ($tous_objets as $o) {
    if (($o['id_user'] ?? '') === ($_SESSION['id_user'] ?? '')) {
        $mes_objets[] = $o;
    } elseif (($o['statut_validation'] ?? '') === 'validé' && ($o['statut'] ?? 'disponible') === 'disponible') {
        $objets_valides[] = $o;
    }
}

usort($objets_valides, function ($a, $b) {
    return strtotime($b['date_depot'] ?? '0') - strtotime($a['date_depot'] ?? '0');
});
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


        <?php if ($pub_active): ?>
        <a href="<?= htmlspecialchars($pub_active['lien'] ?? '#') ?>" target="_blank" rel="noopener"
           style="display:block; border-radius:1rem; overflow:hidden; margin-bottom:1.5rem; box-shadow:0 2px 12px rgba(0,0,0,.08); position:relative;">
            <img src="<?= htmlspecialchars($pub_active['image_url'] ?? '') ?>"
                 alt="Publicité partenaire"
                 style="width:100%; max-height:120px; object-fit:cover; display:block;">
            <span style="position:absolute; bottom:.4rem; right:.5rem; background:rgba(0,0,0,.45); color:#fff; font-size:.65rem; padding:.15rem .45rem; border-radius:.3rem;">Sponsorisé</span>
        </a>
        <?php endif; ?>

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Salut <?= htmlspecialchars($user['prenom'] ?? '') ?> !</h1>
                <p class="accueil__score">
                    <i class='bx bx-leaf'></i> Ton Upcycling score : <strong><?= htmlspecialchars($user['upcycling_score'] ?? 0) ?></strong>
                </p>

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
                            <span class="badge-statut <?= statut_css($o['statut_validation'] ?? '') ?>">
                                <?= statut_label($o['statut_validation'] ?? '') ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Projets des pros</h2>
                <a href="projets_particulier.php" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($projets_vitrine)): ?>
                    <p style="color:#999; padding:1rem; grid-column:1/-1;">Aucun projet disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($projets_vitrine as $p):
                        $pro = $users_accueil[$p['id_user'] ?? ''] ?? null;
                        $nom_pro = $pro ? htmlspecialchars(($pro['prenom'] ?? '') . ' ' . strtoupper($pro['nom'] ?? '')) : 'Pro';
                    ?>
                        <a href="projets_particulier.php?projet=<?= htmlspecialchars($p['id_projet'] ?? '') ?>" style="text-decoration:none; color:inherit;">
                            <article class="carte" style="height:100%; display:flex; flex-direction:column; gap:0.5rem; cursor:pointer; transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 18px rgba(0,0,0,0.10)'" onmouseout="this.style.boxShadow=''">
                                <?php if (!empty($p['promo'])): ?>
                                    <div><span style="display:inline-flex; align-items:center; gap:0.3rem; padding:0.15rem 0.6rem; border-radius:2rem; font-size:0.72rem; font-weight:600; background:#fff8e1; color:#f57f17;"><i class='bx bx-rocket'></i> Boosté</span></div>
                                <?php endif; ?>
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                                    <h3 class="carte__titre" style="margin:0; font-size:0.97rem;"><?= htmlspecialchars($p['titre'] ?? '') ?></h3>
                                </div>
                                <?php if (!empty($p['description'])): ?>
                                    <p style="font-size:0.82rem; color:#666; line-height:1.4; margin:0;"><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 90, '…')) ?></p>
                                <?php endif; ?>
                                <p style="font-size:0.78rem; color:#aaa; margin:auto 0 0;"><i class='bx bx-user'></i> <?= $nom_pro ?></p>
                            </article>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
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

<?php if (($user['tutoriel_vu'] ?? 1) == 0): ?>
    <div id="tutoriel-overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.85);z-index:1000;display:flex;align-items:center;justify-content:center;">
        <div style="background:white;border-radius:1.5rem;max-width:500px;width:90%;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3);animation:slideUp .3s ease;">
            <div style="background:var(--premiere-couleur);color:white;padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;">
                <h3 style="margin:0;font-size:1.1rem;"><i class='bx bx-rocket'></i> Bienvenue sur UpcycleConnect !</h3>
                <button id="tuto-close" style="background:none;border:none;color:white;font-size:1.5rem;cursor:pointer;">&times;</button>
            </div>
            <div style="padding:1.5rem;">
                <div class="tuto-step" style="display:block;">
                    <div style="font-weight:700;font-size:1.1rem;color:var(--premiere-couleur);margin-bottom:.8rem;">Étape 1 : Publier une annonce</div>
                    <div style="background:var(--fond-clair);border-radius:.8rem;padding:1rem;text-align:center;margin:.8rem 0;"><i class='bx bx-plus-circle' style="font-size:3rem;color:var(--premiere-couleur);"></i></div>
                    <p style="line-height:1.6;color:#444;">Cliquez sur <strong>"Déposer une annonce"</strong> pour partager vos objets à donner ou vendre.</p>
                    <p style="line-height:1.6;color:#444;">Renseignez les infos (titre, description, photo) et choisissez le type de transaction.</p>
                </div>
                <div class="tuto-step" style="display:none;">
                    <div style="font-weight:700;font-size:1.1rem;color:var(--premiere-couleur);margin-bottom:.8rem;">Étape 2 : Utiliser un conteneur</div>
                    <div style="background:var(--fond-clair);border-radius:.8rem;padding:1rem;text-align:center;margin:.8rem 0;"><i class='bx bx-cube' style="font-size:3rem;color:var(--premiere-couleur);"></i></div>
                    <p style="line-height:1.6;color:#444;">Après validation de votre annonce, vous pouvez déposer votre objet dans un conteneur.</p>
                    <p style="line-height:1.6;color:#444;">Un code-barres unique vous sera envoyé pour ouvrir le conteneur.</p>
                </div>
                <div class="tuto-step" style="display:none;">
                    <div style="font-weight:700;font-size:1.1rem;color:var(--premiere-couleur);margin-bottom:.8rem;">Étape 3 : Participer aux événements</div>
                    <div style="background:var(--fond-clair);border-radius:.8rem;padding:1rem;text-align:center;margin:.8rem 0;"><i class='bx bx-calendar-event' style="font-size:3rem;color:var(--premiere-couleur);"></i></div>
                    <p style="line-height:1.6;color:#444;">Consultez les formations, ateliers et événements près de chez vous.</p>
                    <p style="line-height:1.6;color:#444;">Inscrivez-vous en un clic et suivez votre agenda personnalisé.</p>
                </div>
                <div class="tuto-step" style="display:none;">
                    <div style="font-weight:700;font-size:1.1rem;color:var(--premiere-couleur);margin-bottom:.8rem;">Étape 4 : Suivre votre impact</div>
                    <div style="background:var(--fond-clair);border-radius:.8rem;padding:1rem;text-align:center;margin:.8rem 0;"><i class='bx bx-leaf' style="font-size:3rem;color:var(--premiere-couleur);"></i></div>
                    <p style="line-height:1.6;color:#444;">Votre <strong>Upcycling Score</strong> mesure les déchets évités grâce à vos actions.</p>
                    <p style="line-height:1.6;color:#444;">Plus vous donnez, récupérez et participez, plus votre score monte !</p>
                </div>
            </div>
            <div style="padding:1rem 1.5rem;border-top:1px solid var(--couleur-bordure);display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:.8rem;color:#888;">Étape <span id="tuto-current">1</span> / 4</span>
                <div>
                    <button id="tuto-skip" style="background:none;border:none;color:#999;cursor:pointer;padding:.5rem 1rem;">Passer</button>
                    <button id="tuto-next" style="background:var(--premiere-couleur);color:white;border:none;padding:.5rem 1.2rem;border-radius:.5rem;cursor:pointer;font-weight:600;">Suivant</button>
                </div>
            </div>
        </div>
    </div>
    <style>@keyframes slideUp{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}</style>
    <script>
    (function(){
        var step = 1, total = 4;
        var overlay = document.getElementById('tutoriel-overlay');
        var steps   = document.querySelectorAll('.tuto-step');
        var nextBtn = document.getElementById('tuto-next');
        var skipBtn = document.getElementById('tuto-skip');
        var closeBtn= document.getElementById('tuto-close');
        var counter = document.getElementById('tuto-current');

        function goTo(n) {
            steps.forEach(function(s){ s.style.display = 'none'; });
            steps[n-1].style.display = 'block';
            counter.textContent = n;
            nextBtn.textContent = n === total ? 'Terminer' : 'Suivant';
        }

        function close() {
            overlay.style.display = 'none';
            fetch('traitements/tutoriel_vu.php', { method: 'POST' });
        }

        nextBtn.addEventListener('click', function(){
            if (step < total) { step++; goTo(step); }
            else close();
        });
        skipBtn.addEventListener('click', close);
        closeBtn.addEventListener('click', close);
    })();
    </script>
<?php endif; ?>
</body>
</html>
