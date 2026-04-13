<?php
session_start();
require_once 'traitements/session_info.php';

$responseActivites = Http::get('http://localhost:8080/activites', [], $_SESSION['token'] ?? null);
$toutes_activites  = $responseActivites['data'] ?? [];

// on prend tout sauf fonrmation
$evenements = [];
if (is_array($toutes_activites)) {
    foreach ($toutes_activites as $a) {
        if (strtolower($a['type_activite'] ?? '') !== 'formation') {
            $evenements[] = $a;
        }
    }

    usort($evenements, fn($a, $b) =>
        strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0)
    );
}

// Utilitaire : formater la date d'une activité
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
    <title>Événements - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <!-- Tous les événements à venir -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Événements à venir</h2>
                <div class="filtres">
                    <button class="bouton bouton--petit actif-filtre" data-filtre="tout">Tous</button>
                    <button class="bouton bouton--petit" data-filtre="atelier">Ateliers</button>
                    <button class="bouton bouton--petit" data-filtre="conference">Conférences</button>
                    <button class="bouton bouton--petit" data-filtre="rencontre">Rencontres</button>
                </div>
            </div>
            <div class="grille-cartes grille-cartes--trois" id="tous-evenements">
                <?php if (empty($evenements)): ?>
                    <p style="color:#999; padding:1rem;">Aucun événement à venir pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($evenements as $a): ?>
                        <?php
                            $dateStr = $a['date_activite'] ?? '';
                            $type    = strtolower($a['type_activite'] ?? 'atelier');
                            $prix    = ($a['prix'] ?? 0) > 0 ? htmlspecialchars($a['prix']) . '€' : 'Gratuit';
                            $places  = isset($a['capacite_max']) ? htmlspecialchars($a['capacite_max']) . ' place(s)' : 'Places disponibles';
                        ?>
                        <article class="carte evenement" data-type="<?= htmlspecialchars($type) ?>">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $dateStr ? formatJour($dateStr) : '--' ?></span>
                                <span class="carte__mois"><?= $dateStr ? formatMois($dateStr) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <h3 class="carte__titre"><?= htmlspecialchars($a['titre']) ?></h3>
                                <p class="carte__info">
                                    <i class='bx bx-map-pin'></i>
                                    <?= htmlspecialchars($a['lieu'] ?? '') ?>
                                    <?= $dateStr ? '- ' . formatHeure($dateStr) : '' ?>
                                </p>
                                <p class="carte__info"><i class='bx bx-euro'></i> <?= $prix ?></p>
                                <div class="carte__footer">
                                    <span class="carte__places"><?= $places ?></span>
                                    <form method="post" action="traitements/inscription.php" style="display:inline;">
                                        <input type="hidden" name="id_activite" value="<?= htmlspecialchars($a['id_activite']) ?>">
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

    <style>
        .filtres { display:flex; gap:0.5rem; }
        .actif-filtre { background-color:var(--premiere-couleur); color:white; }
        .carte__footer { display:flex; justify-content:space-between; align-items:center; margin-top:0.5rem; }
        .carte__places { font-size:0.8rem; color:var(--couleur-rappel); font-weight:600; }
        @media screen and (max-width:768px) { .filtres { flex-wrap:wrap; } }
    </style>

    <script src="assets/js/accueil.js"></script>
    <script>
        document.querySelectorAll('[data-filtre]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-filtre]').forEach(b => b.classList.remove('actif-filtre'));
                btn.classList.add('actif-filtre');
                const filtre = btn.dataset.filtre;
                document.querySelectorAll('#tous-evenements .carte').forEach(carte => {
                    carte.style.display = (filtre === 'tout' || carte.dataset.type === filtre) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
