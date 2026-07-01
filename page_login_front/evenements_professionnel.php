<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$token = $_SESSION['token'] ?? null;

$rActivites       = Http::get('http://localhost:8080/activites', [], $token);
$toutes_activites = $rActivites['data'] ?? [];

$filtre = $_GET['type'] ?? 'tout';
$filtres_valides = ['tout', 'atelier', 'evenement'];
if (!in_array($filtre, $filtres_valides)) $filtre = 'tout';

$evenements = [];
if (is_array($toutes_activites)) {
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
}

function formatJourEv(string $date): string  { return date('d', strtotime($date)); }
function formatMoisEv(string $date): string  { return strtoupper(date_create($date)->format('M')); }
function formatHeureEv(string $date): string { return date('H\hi', strtotime($date)); }

$labels = ['tout' => 'Tous', 'atelier' => 'Ateliers', 'evenement' => 'Événements'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Événements - UpcycleConnect Pro</title>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <?php if (($_GET['succes'] ?? '') === 'inscrit'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Inscription confirmée !</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de l'inscription. Vous êtes peut-être déjà inscrit.</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Données manquantes, veuillez réessayer.</div>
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
                    <?php foreach ($evenements as $a): ?>
                        <?php
                            $dateStr = $a['date_activite'] ?? '';
                            $type    = strtolower($a['type_activite'] ?? '');
                            $prix    = ($a['prix'] ?? 0) > 0 ? number_format((float)$a['prix'], 2, ',', '') . ' €' : 'Gratuit';
                            $places  = isset($a['capacite_max']) ? (int)$a['capacite_max'] . ' place(s)' : 'Places disponibles';
                        ?>
                        <article class="carte evenement">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $dateStr ? formatJourEv($dateStr) : '--' ?></span>
                                <span class="carte__mois"><?= $dateStr ? formatMoisEv($dateStr) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <span class="badge-statut <?= $type === 'atelier' ? 'en-cours' : 'dispo' ?>" style="margin-bottom:.5rem;display:inline-block;">
                                    <?= htmlspecialchars(ucfirst($type)) ?>
                                </span>
                                <h3 class="carte__titre"><?= htmlspecialchars($a['titre']) ?></h3>
                                <?php if (!empty($a['description'])): ?>
                                    <p class="carte__info" style="color:#666;font-size:.85rem;margin-bottom:.5rem;">
                                        <?= htmlspecialchars(mb_substr($a['description'], 0, 80)) . (mb_strlen($a['description']) > 80 ? '…' : '') ?>
                                    </p>
                                <?php endif; ?>
                                <p class="carte__info"><i class='bx bx-map-pin'></i> <?= htmlspecialchars($a['lieu'] ?? 'Lieu non précisé') ?></p>
                                <p class="carte__info"><i class='bx bx-time'></i> <?= $dateStr ? formatHeureEv($dateStr) : 'Heure non précisée' ?></p>
                                <p class="carte__info"><i class='bx bx-euro'></i> <?= $prix ?></p>
                                <div class="carte__footer">
                                    <span class="carte__places"><i class='bx bx-group'></i> <?= $places ?></span>
                                    <form method="post" action="traitements/reservation_create.php">
                                        <input type="hidden" name="id_activite" value="<?= htmlspecialchars($a['id_activite']) ?>">
                                        <input type="hidden" name="retour" value="evenements_professionnel.php">
                                        <button type="submit" class="bouton bouton--petit bouton--principal">S'inscrire</button>
                                    </form>
                                </div>
                            </div>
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
