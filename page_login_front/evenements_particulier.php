<?php
session_start();
require_once 'traitements/session_info.php';

$id_user = $_SESSION['id_user'] ?? '';
$token   = $_SESSION['token'] ?? null;

$rActivites = Http::get('http://localhost:8080/activites',    [], $token);
$rReservations     = Http::get('http://localhost:8080/reservations', [], $token);
$rUsers            = Http::get('http://localhost:8080/users',        [], $token);

$toutes_activites = is_array($rActivites['data'] ?? null) ? $rActivites['data'] : [];
$toutes_reserv    = is_array($rReservations['data']    ?? null) ? $rReservations['data']    : [];

$users_map = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_map[$u['id_user']] = $u;
}

// inscrits par activité + mes inscriptions
$inscrits_count   = [];
$mes_inscriptions = []; // id_activite → id_reservation
foreach ($toutes_reserv as $r) {
    $ida = $r['id_activite'] ?? '';
    if (!isset($inscrits_count[$ida])) $inscrits_count[$ida] = 0;
    $inscrits_count[$ida]++;
    if (($r['id_user'] ?? '') === $id_user) {
        $mes_inscriptions[$ida] = $r['id_reservation'] ?? '';
    }
}

$filtre = $_GET['type'] ?? 'tout';
$filtres_valides = ['tout', 'atelier', 'evenement'];
if (!in_array($filtre, $filtres_valides)) $filtre = 'tout';

$evenements = [];
foreach ($toutes_activites as $a) {
    if (($a['statut_validation'] ?? '') !== 'validee') continue;
    $type = strtolower($a['type_activite'] ?? '');
    if ($type === 'formation') continue;
    if ($filtre !== 'tout' && $type !== $filtre) continue;
    $evenements[] = $a;
}
usort($evenements, fn($a, $b) =>
    strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0)
);

function formatJour(string $date): string  { return date('d', strtotime($date)); }
function formatMois(string $date): string  { return strtoupper(date_create($date)->format('M')); }
function formatHeure(string $date): string { return date('H\hi', strtotime($date)); }

$labels = ['tout' => 'Tous', 'atelier' => 'Ateliers', 'evenement' => 'Événements'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Événements - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <?php if (($_GET['succes'] ?? '') === 'inscrit'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Inscription confirmée !</div>
        <?php elseif (($_GET['succes'] ?? '') === 'desinscrit'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Désinscription effectuée.</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de l'opération. Veuillez réessayer.</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Données manquantes, veuillez réessayer.</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'complet'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Cet événement est complet.</div>
        <?php endif; ?>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Événements à venir</h2>
                <div class="filtres">
                    <?php foreach ($labels as $val => $label): ?>
                        <a href="?type=<?= $val ?>"
                           class="bouton bouton--petit <?= $filtre === $val ? 'actif-filtre' : '' ?>">
                            <?= $label ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($evenements)): ?>
                    <p style="color:#999; padding:1rem;">Aucun événement à venir pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($evenements as $a):
                        $id_activite  = $a['id_activite'] ?? '';
                        $dateStr      = $a['date_activite'] ?? '';
                        $type         = strtolower($a['type_activite'] ?? '');
                        $prix         = ($a['prix'] ?? 0) > 0 ? number_format((float)$a['prix'], 2, ',', '') . ' €' : 'Gratuit';
                        $createur     = $users_map[$a['id_salarie'] ?? ''] ?? null;
                        $nom_createur = $createur ? htmlspecialchars(($createur['prenom'] ?? '') . ' ' . strtoupper($createur['nom'] ?? '')) : null;
                        $capacite     = (int)($a['capacite_max'] ?? 0);
                        $nb_inscrits  = $inscrits_count[$id_activite] ?? 0;
                        $places_dispo = $capacite > 0 ? max(0, $capacite - $nb_inscrits) : null;
                        $complet      = $capacite > 0 && $places_dispo === 0;
                        $id_reservation = $mes_inscriptions[$id_activite] ?? null;
                        $deja_inscrit   = $id_reservation !== null;
                    ?>
                        <article class="carte evenement">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $dateStr ? formatJour($dateStr) : '--' ?></span>
                                <span class="carte__mois"><?= $dateStr ? formatMois($dateStr) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <span class="badge-statut <?= $type === 'atelier' ? 'en-cours' : 'dispo' ?>" style="margin-bottom:.5rem; display:inline-block;">
                                    <?= htmlspecialchars(ucfirst($type)) ?>
                                </span>
                                <h3 class="carte__titre"><?= htmlspecialchars($a['titre']) ?></h3>
                                <?php if (!empty($a['description'])): ?>
                                    <p class="carte__info" style="color:#666; font-size:.85rem; margin-bottom:.5rem;">
                                        <?= htmlspecialchars(mb_substr($a['description'], 0, 80)) . (mb_strlen($a['description']) > 80 ? '…' : '') ?>
                                    </p>
                                <?php endif; ?>
                                <p class="carte__info"><i class='bx bx-map-pin'></i> <?= htmlspecialchars($a['lieu'] ?? 'Lieu non précisé') ?></p>
                                <p class="carte__info"><i class='bx bx-time'></i> <?= $dateStr ? formatHeure($dateStr) : 'Heure non précisée' ?></p>
                                <p class="carte__info"><i class='bx bx-euro'></i> <?= $prix ?></p>
                                <?php if ($nom_createur): ?>
                                    <p class="carte__info" style="font-size:.78rem; color:#aaa;"><i class='bx bx-user'></i> <?= $nom_createur ?></p>
                                <?php endif; ?>
                                <div class="carte__footer">
                                    <?php if ($places_dispo !== null): ?>
                                        <span class="carte__places <?= $complet ? 'places--complet' : ($places_dispo <= 3 ? 'places--urgent' : '') ?>">
                                            <i class='bx bx-group'></i>
                                            <?= $complet ? 'Complet' : $places_dispo . ' place' . ($places_dispo > 1 ? 's' : '') . ' restante' . ($places_dispo > 1 ? 's' : '') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="carte__places"><i class='bx bx-group'></i> Places disponibles</span>
                                    <?php endif; ?>

                                    <?php if ($deja_inscrit): ?>
                                        <form method="GET" action="traitements/reservation_delete.php"
                                              onsubmit="return confirm('Se désinscrire de cet événement ?');">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($id_reservation) ?>">
                                            <input type="hidden" name="retour" value="evenements_particulier.php">
                                            <button type="submit" class="bouton bouton--petit bouton--desinscription">
                                                <i class='bx bx-log-out'></i> Se désinscrire
                                            </button>
                                        </form>
                                    <?php elseif ($complet): ?>
                                        <span class="bouton bouton--petit bouton--inscrit-grise" title="Événement complet">
                                            <i class='bx bx-x-circle'></i> Complet
                                        </span>
                                    <?php else: ?>
                                        <form method="post" action="traitements/reservation_create.php">
                                            <input type="hidden" name="id_activite" value="<?= htmlspecialchars($id_activite) ?>">
                                            <input type="hidden" name="retour" value="evenements_particulier.php">
                                            <button type="submit" class="bouton bouton--petit bouton--principal">S'inscrire</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <style>
    .bouton--inscrit-grise {
        background: #e0e0e0;
        color: #999;
        cursor: default;
        pointer-events: none;
        border: none;
    }
    .bouton--desinscription {
        background: #fdecea;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }
    .bouton--desinscription:hover {
        background: #ffcdd2;
    }
    .carte__places { font-size: .82rem; color: #888; display: flex; align-items: center; gap: .3rem; }
    .places--urgent { color: #e65100; font-weight: 700; }
    .places--complet { color: #c62828; font-weight: 700; }
    </style>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
