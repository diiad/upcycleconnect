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
    <title>Accueil Particulier - UpcycleConnect</title>
</head>
<body>
<?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Salut <?= htmlspecialchars($user['prenom'])?> !</h1>
                <p class="accueil__score">
                    <i class='bx bx-leaf'></i> Ton score Upcycling : <strong><?= $user['upcycling_score'] ?> kg</strong> de déchets évités cette année
                </p>
                <p class="accueil__sous-score">Économie de CO₂ : <strong><?= 'XXX' ?> kg</strong> 🌱</p>
            </div>
            <div class="accueil__badge-vert">
                <i class='bx bx-recycle accueil__icone-score'></i>
            </div>
        </div>
        <div class="accueil__actions">
            <button class="bouton bouton--principal" onclick="window.location.href='#'">
                <i class='bx bx-plus-circle'></i> Déposer un objet
            </button>
            <button class="bouton bouton--secondaire" onclick="window.location.href='#'">
                <i class='bx bx-search'></i> Chercher un objet
            </button>
            <button class="bouton bouton--validation" onclick="window.location.href='#'">
                <i class='bx bx-calendar'></i> Mes cours
            </button>
        </div>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Objets populaires près de chez toi</h2>
                <a href="#" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--trois">
                <article class="carte objet">
                    <div class="carte__image">
                        <img src="assets/img/chaise-bois.jpg" alt="Chaise en bois" onerror="this.style.display='none'">
                        <span class="carte__badge distance">À 2 km</span>
                    </div>
                    <div class="carte__contenu">
                        <h3 class="carte__titre">Chaise en bois massif</h3>
                        <p class="carte__donneur">Donné par Marie</p>
                        <div class="carte__footer">
                            <span class="carte__etat etat--disponible">Disponible</span>
                            <button class="carte__favori"><i class='bx bx-heart'></i></button>
                        </div>
                    </div>
                </article>

                <article class="carte objet">
                    <div class="carte__image">
                        <img src="assets/img/lampe-ancienne.jpg" alt="Lampe ancienne" onerror="this.style.display='none'">
                        <span class="carte__badge distance">À 5 km</span>
                    </div>
                    <div class="carte__contenu">
                        <h3 class="carte__titre">Lampe vintage années 70</h3>
                        <p class="carte__donneur">Donné par Pierre</p>
                        <div class="carte__footer">
                            <span class="carte__etat etat--disponible">Disponible</span>
                            <button class="carte__favori"><i class='bx bx-heart'></i></button>
                        </div>
                    </div>
                </article>

                <article class="carte objet">
                    <div class="carte__image">
                        <img src="assets/img/palettes.jpg" alt="Palettes bois" onerror="this.style.display='none'">
                        <span class="carte__badge distance">À 1.5 km</span>
                    </div>
                    <div class="carte__contenu">
                        <h3 class="carte__titre">Palettes bois (x3)</h3>
                        <p class="carte__donneur">Donné par Emma</p>
                        <div class="carte__footer">
                            <span class="carte__etat etat--disponible">Disponible</span>
                            <button class="carte__favori"><i class='bx bx-heart'></i></button>
                        </div>
                    </div>
                </article>
            </div>
        </div>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Tes prochains événements</h2>
                <a href="#" class="section__lien">Voir l'agenda <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux">
                <article class="carte evenement">
                    <div class="carte__date">
                        <span class="carte__jour">15</span>
                        <span class="carte__mois">MARS</span>
                    </div>
                    <div class="carte__contenu">
                        <h3 class="carte__titre">Atelier customisation meuble</h3>
                        <p class="carte__info"><i class='bx bx-map-pin'></i> Paris 10e - 14h00</p>
                        <p class="carte__info"><i class='bx bx-user'></i> Julie, animatrice</p>
                        <span class="carte__badge rappel">Bientôt !</span>
                    </div>
                </article>

                <article class="carte evenement">
                    <div class="carte__date">
                        <span class="carte__jour">22</span>
                        <span class="carte__mois">MARS</span>
                    </div>
                    <div class="carte__contenu">
                        <h3 class="carte__titre">Formation "Initiation upcycling"</h3>
                        <p class="carte__info"><i class='bx bx-map-pin'></i> Montreuil - 10h00</p>
                        <p class="carte__info"><i class='bx bx-user'></i> Lucas, formateur</p>
                        <span class="carte__badge info">5 places restantes</span>
                    </div>
                </article>
            </div>
        </div>
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Mes annonces en cours</h2>
                <a href="#" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--trois">
                <div class="carte carte--statut">
                    <div>
                        <p class="carte__titre-petit">Chaise en bois</p>
                        <p class="carte__soustitre">Déposée le 01/03</p>
                    </div>
                    <span class="badge-statut en-attente">En attente</span>
                </div>
                <div class="carte carte--statut">
                    <div>
                        <p class="carte__titre-petit">Lampe ancienne</p>
                        <p class="carte__soustitre">Déposée le 28/02</p>
                    </div>
                    <span class="badge-statut validee">Validée</span>
                </div>
                <div class="carte carte--statut">
                    <div>
                        <p class="carte__titre-petit">Cadre doré</p>
                        <p class="carte__soustitre">Déposée le 25/02</p>
                    </div>
                    <span class="badge-statut recupere">Récupéré</span>
                </div>
            </div>
        </div>
        <div class="accueil__section">
            <h2 class="section__titre">Conseils du moment</h2>
            <div class="grille-cartes grille-cartes--deux">
                <article class="carte conseil">
                    <i class='bx bx-bulb carte__icone-conseil'></i>
                    <div>
                        <h3 class="carte__titre">Comment restaurer du bois ancien</h3>
                        <p class="carte__extrait">Nos astuces pour redonner vie à vos meubles...</p>
                        <a href="#" class="carte__lien">Lire l'article →</a>
                    </div>
                </article>
                <article class="carte conseil">
                    <i class='bx bx-leaf carte__icone-conseil'></i>
                    <div>
                        <h3 class="carte__titre">5 idées pour recycler des palettes</h3>
                        <p class="carte__extrait">Du jardin à la déco intérieure...</p>
                        <a href="#" class="carte__lien">Lire l'article →</a>
                    </div>
                </article>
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
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="#">Annonces</a></li>
                    <li><a href="#">Événements</a></li>
                    <li><a href="#">Conseils</a></li>
                    <li><a href="#">Formations</a></li>
                </ul>
            </div>
            <div class="pied-page__liens">
                <h4>À propos</h4>
                <ul>
                    <li><a href="#">Qui sommes-nous</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">CGU</a></li>
                </ul>
            </div>
            <div class="pied-page__social">
                <h4>Suivez-nous</h4>
                <div>
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-linkedin'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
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