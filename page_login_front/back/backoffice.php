<?php
require_once 'variables.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Administration - UpcycleConnect</title>
</head>
<body>
    <header class="en-tete admin-header">
        <nav class="nav bd-grid">
            <div>
                <a href="index.html" class="nav__logo">
                    <img src="assets/img/téléchargement (1).jpg" alt="UpcycleConnect Admin" class="nav__logo-img">
                </a>
            </div>

            <div class="nav__menu" id="nav-menu">
                <ul class="nav__liste">
                    <li class="nav__item"><a href="index.html" class="nav__lien actif">Dashboard</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Utilisateurs</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Annonces</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Événements</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Finances</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Conteneurs</a></li>
                    <li class="nav__item nav__utilisateur">
                        <span class="nav__nom">Admin DSI</span>
                        <img src="assets/img/téléchargement (1).jpg" alt="Admin" class="nav__avatar" onerror="this.src='assets/img/téléchargement (1).jpg'">
                    </li>
                </ul>
            </div>

            <div class="nav__toggle" id="nav-toggle">
                <i class='bx bx-menu'></i>
            </div>
        </nav>
    </header>

    <main class="principal">
        <div class="admin-dashboard">
            <aside class="admin-sidebar">
                <h2 class="admin-sidebar__titre">Gestion centrale</h2>
                <ul class="admin-sidebar__menu">
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien actif"><i class='bx bx-home-alt'></i> Vue d'ensemble</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-user'></i> Utilisateurs</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-briefcase'></i> Professionnels</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-box'></i> Annonces / Objets</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-calendar-event'></i> Événements / Formations</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-credit-card'></i> Transactions & Abonnements</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-container'></i> Conteneurs / Box</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-file'></i> Documents & Codes</a></li>
                    <li class="admin-sidebar__item"><a href="#" class="admin-sidebar__lien"><i class='bx bx-cog'></i> Configuration</a></li>
                </ul>
            </aside>

            <div class="admin-main">
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-user'></i>
                        <div class="stat-admin-contenu">
                            <h3>Utilisateurs</h3>
                            <span class="stat-valeur"><?= $nbUser?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-briefcase-alt-2'></i>
                        <div class="stat-admin-contenu">
                            <h3>Pros actifs</h3>
                            <span class="stat-valeur"><?= $pro_count?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-box'></i>
                        <div class="stat-admin-contenu">
                            <h3>Objets en ligne</h3>
                            <span class="stat-valeur"><?= $nbObjet ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-leaf'></i>
                        <div class="stat-admin-contenu">
                            <h3>CO₂ évité (kg)</h3>
                            <span class="stat-valeur">4.2K <small>ce mois</small></span>
                        </div>
                    </div>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Validations en attente</h2>
                        <span class="section__badge">12 requêtes</span>
                    </div>
                    <div class="liste-validations">
                        <div class="carte validation">
                            <div class="validation__info">
                                <h3>Nouvelle annonce : "Table en chêne massif"</h3>
                                <p>Déposée par Jean D. (Particulier) - En attente de vérification</p>
                            </div>
                            <div class="validation__actions">
                                <button class="bouton bouton--validation"><i class='bx bx-check'></i> Approuver</button>
                                <button class="bouton bouton--refus"><i class='bx bx-x'></i> Rejeter</button>
                            </div>
                        </div>
                        <div class="carte validation">
                            <div class="validation__info">
                                <h3>Inscription professionnel : "Bois & Création"</h3>
                                <p>Abonnement Premium - Documents fournis, à vérifier</p>
                            </div>
                            <div class="validation__actions">
                                <button class="bouton bouton--validation">Activer</button>
                                <button class="bouton bouton--refus">Refuser</button>
                            </div>
                        </div>
                        <div class="carte validation">
                            <div class="validation__info">
                                <h3>Demande de dépôt en conteneur</h3>
                                <p>Lot de 3 palettes par Emma L. - Générer le code barre</p>
                            </div>
                            <div class="validation__actions">
                                <button class="bouton bouton--validation">Générer code</button>
                                <button class="bouton bouton--secondaire">Voir détails</button>
                            </div>
                        </div>
                    </div>
                    <div class="admin-section-footer">
                        <a href="#" class="section__lien">Voir toutes les validations <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Derniers inscrits</h2>
                        <a href="#" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr><th>Nom</th><th>Type</th><th>Date</th><th>Statut</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($derniers_inscrits)): ?>
                                <?php foreach ($derniers_inscrits as $user): ?>
                                    <tr>
                                        <td><?= htmlspecialchars((strtoupper($user['nom']) ?? '') . ' ' . ($user['prenom'] ?? '')) ?: 'N/A' ?></td>
                                        <td><?= htmlspecialchars($user['role'] ?? 'N/A') ?></td>
                                        <td><?= isset($user['date_inscription']) ? date('d/m/Y', strtotime($user['date_inscription'])) : 'N/A' ?></td>
                                        <td>
                                            <?php
                                            $statut = $user['statut'] ?? 1;
                                            $classe = $statut == 1 ? 'actif' : 'inactif';
                                            $texte = $statut == 1 ? 'Actif' : 'Désactivé';
                                            ?>
                                            <span class="badge-statut <?= $classe ?>"><?= $texte ?></span>
                                        </td>
                                        <td><button class="bouton bouton--admin-action">Voir</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Aucun utilisateur inscrit</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>

                <section class="accueil__section">
                    <h2 class="section__titre">État des conteneurs (Box)</h2>
                    <div class="grille-cartes grille-cartes--trois">
                        <div class="carte carte--statut">
                            <div>
                                <p class="carte__titre-petit">Conteneur #101 - Paris 10e</p>
                                <p class="carte__soustitre">Capacité: 8/10 objets</p>
                            </div>
                            <span class="badge-statut actif">Opérationnel</span>
                        </div>
                        <div class="carte carte--statut">
                            <div>
                                <p class="carte__titre-petit">Conteneur #102 - Montreuil</p>
                                <p class="carte__soustitre">Capacité: 3/8 objets</p>
                            </div>
                            <span class="badge-statut actif">Disponible</span>
                        </div>
                        <div class="carte carte--statut">
                            <div>
                                <p class="carte__titre-petit">Conteneur #201 - Ivry</p>
                                <p class="carte__soustitre">Maintenance</p>
                            </div>
                            <span class="badge-statut inactif">Hors ligne</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="pied-page">
        <div class="pied-page__contenu bd-grid">
            <div class="pied-page__apropos">
                <img src="assets/img/téléchargement (1).jpg" alt="UpcycleConnect" class="pied-page__logo">
                <p>Console d'administration</p>
            </div>
            <div class="pied-page__liens">
                <h4>Outils</h4>
                <ul>
                    <li><a href="#">Journal d'audit</a></li>
                    <li><a href="#">Sauvegardes</a></li>
                    <li><a href="#">API</a></li>
                </ul>
            </div>
            <div class="pied-page__social">
                <h4>Support</h4>
                <div>
                    <a href="#"><i class='bx bx-support'></i></a>
                    <a href="#"><i class='bx bxl-slack'></i></a>
                </div>
            </div>
        </div>
        <div class="pied-page__copyright">
            <p>© 2025 UpcycleConnect - Accès restreint</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>