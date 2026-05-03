<?php
session_start();
require_once 'session_salarie.php';

$token = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

// Toutes les activités → filtrer sur les siennes
$rAct = Http::get('http://localhost:8080/activites', [], $token);
$toutes_act = is_array($rAct['data'] ?? null) ? $rAct['data'] : [];
$mes_act = array_values(array_filter($toutes_act, fn($a) => ($a['id_salarie'] ?? '') === $id_user));

$now = time();
$act_a_venir  = array_values(array_filter($mes_act, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));
$act_passees  = count($mes_act) - count($act_a_venir);
usort($act_a_venir, fn($a, $b) => strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0));

// Mes articles
$rArt = Http::get('http://localhost:8080/articles', [], $token);
$tous_art = is_array($rArt['data'] ?? null) ? $rArt['data'] : [];
$mes_art = array_values(array_filter($tous_art, fn($a) => ($a['id_salarie'] ?? '') === $id_user));
usort($mes_art, fn($a, $b) => strtotime($b['date_publi'] ?? '0') - strtotime($a['date_publi'] ?? '0'));

// Objets en attente de validation
$rObj = Http::get('http://localhost:8080/objets', [], $token);
$tous_obj = is_array($rObj['data'] ?? null) ? $rObj['data'] : [];
$obj_attente = array_values(array_filter($tous_obj, fn($o) => ($o['statut_validation'] ?? '') === 'en_attente'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Tableau de bord - UpcycleConnect Salarié</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <!-- Bienvenue -->
                <div class="accueil__bienvenue carte salarie" style="margin-bottom:1.5rem;">
                    <div class="accueil__bienvenue-texte">
                        <h1 class="accueil__titre">Bonjour <?= htmlspecialchars($user['prenom'] ?? '') ?> !</h1>
                        <p class="accueil__date"><i class='bx bx-calendar'></i> <?= date('l d F Y') ?></p>
                    </div>
                </div>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-calendar-event' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu">
                            <h3>Activités à venir</h3>
                            <span class="stat-valeur" style="color:#2e7d32"><?= count($act_a_venir) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-history' style="color:#888"></i>
                        <div class="stat-admin-contenu">
                            <h3>Activités passées</h3>
                            <span class="stat-valeur"><?= $act_passees ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-news' style="color:var(--couleur-info)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Mes articles</h3>
                            <span class="stat-valeur" style="color:var(--couleur-info)"><?= count($mes_art) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time-five' style="color:#f57c00"></i>
                        <div class="stat-admin-contenu">
                            <h3>Annonces en attente</h3>
                            <span class="stat-valeur" style="color:#f57c00"><?= count($obj_attente) ?></span>
                        </div>
                    </div>
                </section>

                <!-- Prochaines activités -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Mes prochaines activités</h2>
                        <a href="activites.php" class="section__lien">Toutes mes activités <i class='bx bx-right-arrow-alt'></i></a>
                    </div>

                    <?php if (empty($act_a_venir)): ?>
                        <p class="text-muted mt-md">Aucune activité programmée. <a href="activites.php" class="lien-principal">En créer une →</a></p>
                    <?php else: ?>
                        <div class="liste-validations">
                        <?php foreach (array_slice($act_a_venir, 0, 5) as $a):
                            $type_icons = ['formation' => 'bx-chalkboard', 'atelier' => 'bx-wrench', 'evenement' => 'bx-calendar'];
                            $icone = $type_icons[$a['type_activite'] ?? ''] ?? 'bx-calendar-event';
                            $ts = strtotime($a['date_activite'] ?? '');
                            $date_fmt = $ts ? date('d/m/Y à H\hi', $ts) : '—';
                        ?>
                            <div class="carte validation">
                                <div class="validation__info">
                                    <h3><i class='bx <?= $icone ?>' style="color:#2e7d32"></i> <?= htmlspecialchars($a['titre'] ?? '') ?></h3>
                                    <p><i class='bx bx-calendar'></i> <?= $date_fmt ?>
                                        <?php if (!empty($a['lieu'])): ?> · <i class='bx bx-map-pin'></i> <?= htmlspecialchars($a['lieu']) ?><?php endif; ?>
                                        <?php if (!empty($a['capacite_max'])): ?> · <?= $a['capacite_max'] ?> places<?php endif; ?>
                                    </p>
                                </div>
                                <div class="validation__actions">
                                    <a href="activites.php" class="bouton bouton--petit bouton--principal">
                                        <i class='bx bx-edit'></i> Gérer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Annonces en attente -->
                <?php if (!empty($obj_attente)): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Annonces à valider</h2>
                        <a href="objets.php" class="section__lien">Tout voir <i class='bx bx-right-arrow-alt'></i></a>
                        <span class="section__badge"><?= count($obj_attente) ?> en attente</span>
                    </div>
                    <div class="liste-validations">
                    <?php foreach (array_slice($obj_attente, 0, 3) as $o): ?>
                        <div class="carte validation">
                            <div class="validation__info">
                                <h3><?= htmlspecialchars($o['titre'] ?? '') ?></h3>
                                <p><?= ($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . '€' : 'Don' ?> · <?= htmlspecialchars(ucfirst($o['type_transaction'] ?? '')) ?></p>
                            </div>
                            <div class="validation__actions">
                                <a href="objets.php" class="bouton bouton--validation"><i class='bx bx-shield-check'></i> Valider</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Derniers articles -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Mes derniers articles</h2>
                        <a href="articles.php" class="section__lien">Tous mes articles <i class='bx bx-right-arrow-alt'></i></a>
                    </div>

                    <?php if (empty($mes_art)): ?>
                        <p class="text-muted mt-md">Aucun article publié. <a href="articles.php?onglet=nouveau" class="lien-principal">Rédiger un article →</a></p>
                    <?php else: ?>
                        <div class="overflow-x">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Titre</th>
                                        <th>Publié le</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach (array_slice($mes_art, 0, 5) as $a):
                                    $type = strtolower($a['type_article'] ?? '');
                                    $date = !empty($a['date_publi']) ? date('d/m/Y', strtotime($a['date_publi'])) : '—';
                                ?>
                                <tr>
                                    <td>
                                        <span class="badge-statut <?= $type === 'conseil' ? 'dispo' : 'en-cours' ?>">
                                            <i class='bx <?= $type === 'conseil' ? 'bx-bulb' : 'bx-news' ?>'></i>
                                            <?= ucfirst($type) ?>
                                        </span>
                                    </td>
                                    <td><strong><?= htmlspecialchars($a['titre'] ?? '') ?></strong></td>
                                    <td class="text-muted"><?= $date ?></td>
                                    <td><a href="articles.php" class="bouton bouton--admin-action">Gérer</a></td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
