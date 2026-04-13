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

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Formations disponibles</h2>
                <span class="section__badge"><?= count($formations) ?> formation<?= count($formations) > 1 ? 's' : '' ?></span>
            </div>
            <div class="grille-cartes grille-cartes--trois" id="formations-dispo">
                <?php if (empty($formations)): ?>
                    <p style="color:#999; padding:1rem;">Aucune formation disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($formations as $f): ?>
                        <?php
                            $dateStr  = $f['date_activite'] ?? '';
                            $dateAff  = $dateStr ? date('d/m/Y', strtotime($dateStr)) : 'Date à confirmer';
                            $heureAff = $dateStr ? date('H\hi', strtotime($dateStr)) : '';
                            $prix     = ($f['prix'] ?? 0) > 0 ? htmlspecialchars($f['prix']) . '€' : 'Gratuit';
                            $places   = isset($f['capacite_max']) ? htmlspecialchars($f['capacite_max']) . ' place(s)' : null;
                        ?>
                        <div class="carte formation">
                            <i class='bx bx-certification' style="font-size:2rem; color:var(--premiere-couleur);"></i>
                            <h3><?= htmlspecialchars($f['titre']) ?></h3>
                            <p><?= htmlspecialchars($f['lieu'] ?? '') ?> — débute le <?= $dateAff ?><?= $heureAff ? ' à ' . $heureAff : '' ?></p>
                            <?php if (!empty($f['description'])): ?>
                                <p style="font-size:0.85rem; color:#666;">
                                    <?= htmlspecialchars(mb_strimwidth($f['description'], 0, 80, '...')) ?>
                                </p>
                            <?php endif; ?>
                            <p><i class='bx bx-euro'></i> <?= $prix ?></p>
                            <?php if ($places): ?>
                                <p style="font-size:0.8rem; color:var(--couleur-rappel); font-weight:600;"><?= $places ?></p>
                            <?php endif; ?>
                            <form method="post" action="traitements/inscription.php">
                                <input type="hidden" name="id_activite" value="<?= htmlspecialchars($f['id_activite']) ?>">
                                <button type="submit" class="bouton bouton--petit bouton--principal">S'inscrire</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>

    <script src="assets/js/accueil.js"></script>
</body>
</html>
