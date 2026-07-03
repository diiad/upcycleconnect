<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


// graphs ia — ia_output/ vit sous page_login_front/ (inclus dans le build Docker), un seul niveau au-dessus de back/
$graphs = [
    [
        'fichier' => '../ia_output/camembert_roles.png',
        'titre'   => 'Répartition des rôles',
        'desc'    => 'Distribution particuliers / professionnels',
    ],
    [
        'fichier' => '../ia_output/distrib_age.png',
        'titre'   => 'Distribution des âges',
        'desc'    => 'Histogramme de l\'âge des utilisateurs',
    ],
    [
        'fichier' => '../ia_output/avg_budget.png',
        'titre'   => 'Budget moyen',
        'desc'    => 'Budget moyen par catégorie d\'utilisateur',
    ],
    [
        'fichier' => '../ia_output/repart_presta.png',
        'titre'   => 'Répartition des prestations',
        'desc'    => 'Types de transactions (don / vente / échange)',
    ],
    [
        'fichier' => '../ia_output/repartition_lvl_exp.png',
        'titre'   => 'Niveau d\'expérience',
        'desc'    => 'Répartition des niveaux d\'expérience utilisateur',
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Stats IA - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <!-- banniere -->
                <div class="accueil__bienvenue carte">
                    <div class="accueil__bienvenue-texte">
                        <h1 class="accueil__titre">Statistiques</h1>
                        <p>Graphiques générés par le module sciences</p>
                    </div>
                    <i class='bx bx-brain' style="font-size:3rem; color:var(--premiere-couleur);"></i>
                </div>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Graphs</h2>
                        <span class="section__badge"><?= count($graphs) ?> graphique<?= count($graphs) > 1 ? 's' : '' ?></span>
                    </div>

                    <div class="ia-grille">
                        <?php foreach ($graphs as $g):
                            $existe = file_exists(__DIR__ . '/' . $g['fichier']);
                        ?>
                            <div class="ia-carte">
                                <?php if ($existe): ?>
                                    <img
                                        src="<?= htmlspecialchars($g['fichier']) ?>"
                                        alt="<?= htmlspecialchars($g['titre']) ?>"
                                        class="ia-carte__img"
                                    >
                                <?php else: ?>
                                    <div style="aspect-ratio:16/10; background:#f5f5f5; display:flex; align-items:center; justify-content:center; color:#bbb; flex-direction:column; gap:.4rem;">
                                        <i class='bx bx-image-alt' style="font-size:2rem;"></i>
                                        <span style="font-size:.8rem;">Fichier introuvable</span>
                                    </div>
                                <?php endif; ?>
                                <div class="ia-carte__info">
                                    <p class="ia-carte__titre"><?= htmlspecialchars($g['titre']) ?></p>
                                    <p class="ia-carte__desc"><?= htmlspecialchars($g['desc']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
