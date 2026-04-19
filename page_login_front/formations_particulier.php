<?php
session_start();
require_once 'traitements/session_info.php';

$responseActivites = Http::get('http://localhost:8080/activites', [], $_SESSION['token'] ?? null);
$toutes_activites  = $responseActivites['data'] ?? [];

$formations = [];
if (is_array($toutes_activites)) {
    foreach ($toutes_activites as $a) {
        if (strtolower($a['type_activite'] ?? '') === 'formation') {
            $formations[] = $a;
        }
    }
    usort($formations, fn($a, $b) =>
        strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0)
    );
}

function formatJour(string $date): string  { return date('d', strtotime($date)); }
function formatMois(string $date): string  { return strtoupper(date_create($date)->format('M')); }
function formatHeure(string $date): string { return date('H\hi', strtotime($date)); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Formations - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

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
                <h2 class="section__titre">Formations disponibles</h2>
                <span class="section__badge"><?= count($formations) ?> formation<?= count($formations) > 1 ? 's' : '' ?></span>
            </div>

            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($formations)): ?>
                    <p style="color:#999; padding:1rem;">Aucune formation disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($formations as $f): ?>
                        <?php
                            $dateStr = $f['date_activite'] ?? '';
                            $prix    = ($f['prix'] ?? 0) > 0 ? number_format((float)$f['prix'], 2, ',', '') . ' €' : 'Gratuit';
                            $places  = isset($f['capacite_max']) ? (int)$f['capacite_max'] . ' place(s)' : 'Places disponibles';
                        ?>
                        <article class="carte evenement">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $dateStr ? formatJour($dateStr) : '--' ?></span>
                                <span class="carte__mois"><?= $dateStr ? formatMois($dateStr) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <span class="badge-statut en-cours" style="margin-bottom:.5rem; display:inline-block;">
                                    <i class='bx bx-certification'></i> Formation
                                </span>
                                <h3 class="carte__titre"><?= htmlspecialchars($f['titre']) ?></h3>
                                <?php if (!empty($f['description'])): ?>
                                    <p class="carte__info" style="color:#666; font-size:.85rem; margin-bottom:.5rem;">
                                        <?= htmlspecialchars(mb_substr($f['description'], 0, 100)) . (mb_strlen($f['description']) > 100 ? '…' : '') ?>
                                    </p>
                                <?php endif; ?>
                                <p class="carte__info">
                                    <i class='bx bx-map-pin'></i>
                                    <?= htmlspecialchars($f['lieu'] ?? 'Lieu non précisé') ?>
                                </p>
                                <p class="carte__info">
                                    <i class='bx bx-time'></i>
                                    <?= $dateStr ? formatHeure($dateStr) : 'Heure non précisée' ?>
                                </p>
                                <p class="carte__info"><i class='bx bx-euro'></i> <?= $prix ?></p>
                                <div class="carte__footer">
                                    <span class="carte__places"><i class='bx bx-group'></i> <?= $places ?></span>
                                    <form method="post" action="traitements/reservation_create.php">
                                        <input type="hidden" name="id_activite" value="<?= htmlspecialchars($f['id_activite']) ?>">
                                        <input type="hidden" name="retour" value="formations_particulier.php">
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

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
