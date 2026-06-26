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
    <title>Qui sommes-nous - UpcycleConnect</title>
    <style>
        .valeurs-grille {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .valeur-card {
            text-align: center;
            padding: 1.5rem;
        }
        .valeur-icon {
            width: 4rem;
            height: 4rem;
            background: var(--premiere-couleur-claire);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .valeur-icon i { font-size: 2rem; color: var(--premiere-couleur); }
        .valeur-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem; }
        .equipe-grille {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .membre-card {
            text-align: center;
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            border: 1px solid var(--couleur-bordure);
        }
        .membre-avatar {
            width: 6rem;
            height: 6rem;
            background: var(--premiere-couleur);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 2rem;
            font-weight: 700;
        }
        .membre-nom { font-weight: 700; font-size: 1rem; }
        .membre-poste { font-size: 0.8rem; color: #888; margin-top: 0.3rem; }
        .chiffres-grille {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            background: var(--premiere-couleur);
            border-radius: 1rem;
            padding: 2rem;
            color: white;
            text-align: center;
            margin: 2rem 0;
        }
        .chiffre-valeur { font-size: 2rem; font-weight: 700; }
        .chiffre-label { font-size: 0.85rem; opacity: 0.8; }
        @media (max-width: 900px) {
            .valeurs-grille { grid-template-columns: 1fr; }
            .equipe-grille { grid-template-columns: repeat(2, 1fr); }
            .chiffres-grille { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        }
        @media (max-width: 600px) {
            .equipe-grille { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Qui sommes-nous ?</h1>
                <p>UpcycleConnect, la plateforme de l'upcycling intelligent</p>
            </div>
            <i class='bx bx-heart' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre">Notre histoire</h2>
            <p style="line-height: 1.8;">
                Fondée en 2021, UpcycleConnect est née d'une conviction simple : donner une seconde vie aux objets
                et matériaux est une nécessité écologique et une opportunité économique. Notre plateforme connecte
                particuliers et professionnels autour de valeurs communes : réduire les déchets, partager les
                savoirs et construire ensemble une économie plus circulaire.
            </p>
            <p style="line-height: 1.8; margin-top: 1rem;">
                Aujourd'hui, nous réunissons une communauté de plus de 5 000 membres actifs en Île-de-France,
                avec des ateliers, des formations et des échanges d'objets qui ont déjà permis d'éviter
                plusieurs tonnes de déchets.
            </p>
        </div>

        <div class="chiffres-grille">
            <div>
                <div class="chiffre-valeur">5 000+</div>
                <div class="chiffre-label">Membres actifs</div>
            </div>
            <div>
                <div class="chiffre-valeur">12 t</div>
                <div class="chiffre-label">Déchets évités</div>
            </div>
            <div>
                <div class="chiffre-valeur">200+</div>
                <div class="chiffre-label">Ateliers organisés</div>
            </div>
            <div>
                <div class="chiffre-valeur">50+</div>
                <div class="chiffre-label">Artisans partenaires</div>
            </div>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre">Nos valeurs</h2>
            <div class="valeurs-grille">
                <div class="carte valeur-card">
                    <div class="valeur-icon"><i class='bx bx-leaf'></i></div>
                    <div class="valeur-title">Écologie</div>
                    <p>Chaque objet réutilisé est un pas de moins vers la déchetterie. Nous mesurons et valorisons l'impact écologique de chaque action.</p>
                </div>
                <div class="carte valeur-card">
                    <div class="valeur-icon"><i class='bx bx-group'></i></div>
                    <div class="valeur-title">Communauté</div>
                    <p>Nous créons des liens entre particuliers, artisans et professionnels autour du savoir-faire et du partage.</p>
                </div>
                <div class="carte valeur-card">
                    <div class="valeur-icon"><i class='bx bx-bulb'></i></div>
                    <div class="valeur-title">Innovation</div>
                    <p>Nous utilisons la technologie pour faciliter les échanges, mesurer l'impact et recommander les meilleures actions.</p>
                </div>
            </div>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre">L'équipe projet</h2>
            <div class="equipe-grille">
                <div class="membre-card">
                    <div class="membre-avatar">DD</div>
                    <div class="membre-nom">Diadieu D.</div>
                    <div class="membre-poste">Développeur Full-Stack</div>
                </div>
                <div class="membre-card">
                    <div class="membre-avatar">AL</div>
                    <div class="membre-nom">Alexis L.</div>
                    <div class="membre-poste">Développeur Backend Go</div>
                </div>
                <div class="membre-card">
                    <div class="membre-avatar">RY</div>
                    <div class="membre-nom">Rayan Y.</div>
                    <div class="membre-poste">Développeur Frontend</div>
                </div>
            </div>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre">Nous contacter</h2>
            <p>
                Une question, une suggestion ou un partenariat ?
                <a href="contact.php" style="color:var(--premiere-couleur); font-weight:600;">Contactez-nous →</a>
            </p>
        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
