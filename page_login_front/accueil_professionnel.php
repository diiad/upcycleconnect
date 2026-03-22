<?php
session_start();
require_once 'traitements/session_info.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Accueil Professionnel - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">
        <div class="accueil__bienvenue carte professionnel">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Bonjour <?= htmlspecialchars(($user['prenom'] ?? ''))?> !</h1>
                <div class="accueil__badge-abonnement">
                    <span class="badge premium"><i class='bx bx-badge-check'></i> Abonnement Premium actif</span>
                </div>
                <p class="accueil__info-abonnement">Prochain paiement : 15 mars 2026 - 30€</p>
            </div>
            <div class="accueil__stats-rapides">
                <div class="stat-chiffre">
                    <span class="stat-valeur">187</span>
                    <span class="stat-label">Objets récupérés</span>
                </div>
                <div class="stat-chiffre">
                    <span class="stat-valeur">23</span>
                    <span class="stat-label">Projets réalisés</span>
                </div>
            </div>
        </div>
        <div class="kpi-grille">
            <div class="carte carte--kpi">
                <i class='bx bx-package'></i>
                <div>
                    <span class="kpi-valeur">12</span>
                    <span class="kpi-label">Objets disponibles</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-rocket'></i>
                <div>
                    <span class="kpi-valeur">5</span>
                    <span class="kpi-label">Projets en cours</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-bell'></i>
                <div>
                    <span class="kpi-valeur">3</span>
                    <span class="kpi-label">Alertes priorité</span>
                </div>
            </div>
            <div class="carte carte--kpi">
                <i class='bx bx-trending-up'></i>
                <div>
                    <span class="kpi-valeur">+23%</span>
                    <span class="kpi-label">Ce mois</span>
                </div>
            </div>
        </div>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Objets disponibles près de chez vous</h2>
                <a href="#" class="section__lien">Voir tous <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="liste-objets">
                <article class="carte objet-liste">
                    <img src="assets/img/chaise-vintage.jpg" alt="" class="objet-liste__image" onerror="this.style.display='none'">
                    <div class="objet-liste__info">
                        <h3>Chaise vintage en rotin</h3>
                        <p><i class='bx bx-map-pin'></i> À 2 km - Paris 11e</p>
                    </div>
                    <span class="badge-statut alerte">Urgent - 2 vues</span>
                    <button class="bouton bouton--petit">Récupérer</button>
                </article>
                <article class="carte objet-liste">
                    <img src="assets/img/palettes.jpg" alt="" class="objet-liste__image" onerror="this.style.display='none'">
                    <div class="objet-liste__info">
                        <h3>Palettes bois (x5)</h3>
                        <p><i class='bx bx-map-pin'></i> À 3.5 km - Montreuil</p>
                    </div>
                    <span class="badge-statut dispo">Disponible</span>
                    <button class="bouton bouton--petit">Récupérer</button>
                </article>
                <article class="carte objet-liste">
                    <img src="assets/img/velo.jpg" alt="" class="objet-liste__image" onerror="this.style.display='none'">
                    <div class="objet-liste__info">
                        <h3>Vélo rouillé</h3>
                        <p><i class='bx bx-map-pin'></i> À 3 km - Ivry</p>
                    </div>
                    <span class="badge-statut alerte">Urgent</span>
                    <button class="bouton bouton--petit">Récupérer</button>
                </article>
            </div>
        </div>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Mes projets en cours</h2>
                <a href="#" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux">
                <article class="carte projet">
                    <div class="projet__entete">
                        <h3 class="carte__titre">Table basse palette</h3>
                        <span class="badge-statut en-cours">En cours</span>
                    </div>
                    <p class="projet__description">Customisation de palettes en table basse industriel</p>
                    <div class="barre-progression">
                        <div class="barre-progression__remplissage" style="width: 75%;">75%</div>
                    </div>
                    <div class="projet__dates">
                        <span><i class='bx bx-calendar'></i> Début: 01/03/26</span>
                        <span><i class='bx bx-calendar-check'></i> Fin prévue: 20/03/26</span>
                    </div>
                </article>
                <article class="carte projet">
                    <div class="projet__entete">
                        <h3 class="carte__titre">Lampe mécanique</h3>
                        <span class="badge-statut termine">Terminé</span>
                    </div>
                    <p class="projet__description">Transformation d'une roue de vélo en lampe</p>
                    <div class="barre-progression">
                        <div class="barre-progression__remplissage" style="width: 100%; background-color: var(--couleur-accent);">100%</div>
                    </div>
                    <div class="projet__dates">
                        <span><i class='bx bx-calendar'></i> Terminé le 10/03/26</span>
                    </div>
                </article>
            </div>
        </div>
        <div class="accueil__section">
            <h2 class="section__titre">Impact écologique</h2>
            <div class="stats-impact">
                <div class="carte carte--impact">
                    <i class='bx bx-trash'></i>
                    <div>
                        <span class="impact-valeur">345 kg</span>
                        <span class="impact-label">Déchets évités</span>
                    </div>
                </div>
                <div class="carte carte--impact">
                    <i class='bx bx-water'></i>
                    <div>
                        <span class="impact-valeur">1250 L</span>
                        <span class="impact-label">Eau économisée</span>
                    </div>
                </div>
                <div class="carte carte--impact">
                    <i class='bx bx-cloud'></i>
                    <div>
                        <span class="impact-valeur">156 kg</span>
                        <span class="impact-label">CO₂ évité</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="pied-page">
        <div class="pied-page__contenu bd-grid">
            <div class="pied-page__apropos">
                <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="pied-page__logo">
                <p>La plateforme de l'upcycling intelligent</p>
            </div>
            <div class="pied-page__liens">
                <h4>Support pro</h4>
                <ul>
                    <li><a href="#">Centre d'aide</a></li>
                    <li><a href="#">Contact commercial</a></li>
                    <li><a href="#">Conditions pro</a></li>
                </ul>
            </div>
            <div class="pied-page__social">
                <h4>Suivez-nous</h4>
                <div>
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-linkedin'></i></a>
                </div>
            </div>
        </div>
        <div class="pied-page__copyright">
            <p>© 2025 UpcycleConnect - Tous droits réservés</p>
        </div>
    </footer>

    <script src="assets/js/accueil.js"></script>
</body>
</html>