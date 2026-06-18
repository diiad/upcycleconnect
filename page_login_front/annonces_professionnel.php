<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$rObjets      = Http::get('http://localhost:8080/objets',                [], $_SESSION['token'] ?? null);
$rDepots      = Http::get('http://localhost:8080/depots',                [], $_SESSION['token'] ?? null);
$rConteneurs  = Http::get('http://localhost:8080/conteneurs',            [], $_SESSION['token'] ?? null);
$rPending     = Http::get('http://localhost:8080/recuperations-pending/user/' . ($_SESSION['id_user'] ?? ''), [], $_SESSION['token'] ?? null);
$rAllPending  = Http::get('http://localhost:8080/recuperations-pending', [], $_SESSION['token'] ?? null);

$tous_objets     = is_array($rObjets['data']      ?? null) ? $rObjets['data']      : [];
$tous_depots     = is_array($rDepots['data']      ?? null) ? $rDepots['data']      : [];
$tous_conteneurs = is_array($rConteneurs['data']  ?? null) ? $rConteneurs['data']  : [];
$pending         = is_array($rPending['data']     ?? null) ? $rPending['data']     : [];
$all_pending     = is_array($rAllPending['data']  ?? null) ? $rAllPending['data']  : [];

// id_box → conteneur
$conteneurs_map = [];
foreach ($tous_conteneurs as $c) {
    $conteneurs_map[$c['id_box']] = $c;
}

// depots réclamés par n'importe quel pro (pas encore confirmés)
$depots_claimed = [];
foreach ($all_pending as $p) {
    $depots_claimed[$p['id_depot'] ?? ''] = true;
}

// id_objet → depot (tous, pour le filtre "tout")
$tous_depots_map = [];
foreach ($tous_depots as $dep) {
    $tous_depots_map[$dep['id_objet']] = $dep;
}

// depots actifs = pas encore récupérés ET pas réclamés par un pro
$depots_actifs = [];
foreach ($tous_depots as $dep) {
    if (empty($dep['date_recuperation']) && !isset($depots_claimed[$dep['id_depot'] ?? ''])) {
        $depots_actifs[$dep['id_objet']] = $dep;
    }
}

$filtre = $_GET['filtre'] ?? 'conteneur';
if (!in_array($filtre, ['conteneur', 'tout'])) $filtre = 'conteneur';

// objets valides, pas ceux du pro lui-meme
$objets_valides = array_values(array_filter(
    $tous_objets,
    fn($o) => ($o['statut_validation'] ?? '') === 'validé'
              && ($o['id_user'] ?? '') !== ($_SESSION['id_user'] ?? '')
));

if ($filtre === 'conteneur') {
    $objets_affiches = array_values(array_filter(
        $objets_valides,
        fn($o) => isset($depots_actifs[$o['id_objet'] ?? ''])
    ));
} else {
    // filtre "tout" : exclure les objets déjà pris par un pro (récupérés ou réclamés)
    $objets_affiches = array_values(array_filter(
        $objets_valides,
        function ($o) use ($tous_depots_map, $depots_claimed) {
            $dep = $tous_depots_map[$o['id_objet'] ?? ''] ?? null;
            if (!$dep) return true;
            if (!empty($dep['date_recuperation'])) return false;
            if (isset($depots_claimed[$dep['id_depot'] ?? ''])) return false;
            return true;
        }
    ));
}

usort($objets_affiches, fn($a, $b) =>
    strtotime($b['date_depot'] ?? '0') - strtotime($a['date_depot'] ?? '0')
);

$nb_conteneur = count(array_filter(
    $objets_valides,
    fn($o) => isset($depots_actifs[$o['id_objet'] ?? ''])
));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Annonces - UpcycleConnect Pro</title>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <!-- banniere -->
        <div class="accueil__bienvenue carte professionnel">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Annonces des particuliers</h1>
                <p>Consultez les objets disponibles et récupérez ceux placés en conteneur</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-package'></i>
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
                            <p><code style="font-size:.75rem;color:#666;"><?= htmlspecialchars($p['code'] ?? '') ?></code></p>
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

        <!-- filtres -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">
                    <?= $filtre === 'conteneur' ? 'Objets en conteneur' : 'Tous les objets disponibles' ?>
                </h2>
                <div class="filtres">
                    <a href="?filtre=conteneur"
                       class="bouton bouton--petit <?= $filtre === 'conteneur' ? 'actif-filtre' : '' ?>">
                        <i class='bx bx-box'></i>
                        En conteneur
                        <?php if ($nb_conteneur > 0): ?>
                            <span style="background:#2e7d32;color:#fff;border-radius:2rem;padding:.05rem .45rem;font-size:.75rem;margin-left:.3rem;"><?= $nb_conteneur ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="?filtre=tout"
                       class="bouton bouton--petit <?= $filtre === 'tout' ? 'actif-filtre' : '' ?>">
                        <i class='bx bx-list-ul'></i> Tout voir
                    </a>
                </div>
            </div>

            <div class="liste-objets">
                <?php if (empty($objets_affiches)): ?>
                    <p style="color:#999;font-style:italic;padding:1rem 0;">
                        <?= $filtre === 'conteneur'
                            ? 'Aucun objet en conteneur pour le moment.'
                            : 'Aucune annonce disponible pour le moment.' ?>
                    </p>
                <?php else: ?>
                    <?php foreach ($objets_affiches as $o):
                        $id_objet   = $o['id_objet'] ?? '';
                        $est_payant = (float)($o['prix'] ?? 0) > 0;
                        $depot      = $depots_actifs[$id_objet] ?? null;
                        $id_depot   = $depot['id_depot'] ?? '';
                        $id_box     = $depot['id_box']   ?? '';
                        $code       = $depot['code_barre_unique'] ?? '';
                        $cont       = $id_box ? ($conteneurs_map[$id_box] ?? null) : null;
                        $loc        = $cont ? htmlspecialchars($cont['localisation'] ?? '') : null;
                    ?>
                        <article class="carte objet-liste">
                            <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                 alt="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                 class="objet-liste__image"
                                 onerror="this.src='assets/img/user-default.png'">

                            <div class="objet-liste__info">
                                <h3><?= htmlspecialchars($o['titre'] ?? 'Sans titre') ?></h3>
                                <?php if ($loc): ?>
                                    <p><i class='bx bx-map-pin'></i> <?= $loc ?></p>
                                <?php endif; ?>
                                <p>
                                    <?php if ($est_payant): ?>
                                        <i class='bx bx-euro'></i> <?= number_format((float)$o['prix'], 2, ',', '') ?> €
                                    <?php else: ?>
                                        <i class='bx bx-gift'></i> Don gratuit
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($o['description'])): ?>
                                    <p style="font-size:.8rem;color:#888;">
                                        <?= htmlspecialchars(mb_strimwidth($o['description'], 0, 60, '…')) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <?php if ($depot): ?>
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
                            <?php else: ?>
                                <span class="badge-statut en-cours">Pas en conteneur</span>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
