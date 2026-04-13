<?php
session_start();
require_once 'traitements/session_info.php';

$responseArticles = Http::get('http://localhost:8080/articles', [], $_SESSION['token'] ?? null);
$tous_articles = $responseArticles['data'] ?? [];
if (!is_array($tous_articles)) $tous_articles = [];

// Trier par date de publication (plus récent d'abord)
if (is_array($tous_articles) && !empty($tous_articles)) {
    usort(
        $tous_articles,
        fn($a, $b) =>
        strtotime($b['date_publi'] ?? 0) - strtotime($a['date_publi'] ?? 0)
    );
}


function iconeArticle(string $type): string
{
    return match (strtolower($type)) {
        'conseil' => 'bx-bulb',
        'astuce' => 'bx-wrench',
        'tutoriel' => 'bx-palette',
        'tuto' => 'bx-palette',
        'formation' => 'bx-certification',
        default => 'bx-leaf',
    };
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Conseils - UpcycleConnect</title>
</head>

<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Espace Conseils</h1>
                <p>Découvrez nos astuces et tutoriels pour réussir vos projets d'upcycling</p>
            </div>
            <i class='bx bx-lightbulb' style="font-size:3rem; color:var(--couleur-attention);"></i>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Tutoriel de prise en main</h2>
                <button class="bouton bouton--petit bouton--principal" id="relancer-tuto">Revoir le tutoriel</button>
            </div>
            <div class="carte tutoriel">
                <div class="tutoriel__etapes">
                    <div class="tutoriel__etape">
                        <div class="tutoriel__numero">1</div>
                        <div class="tutoriel__contenu">
                            <h3>Déposez une annonce</h3>
                            <p>Cliquez sur "Déposer un objet" et remplissez le formulaire. Notre équipe validera votre
                                annonce sous 24h.</p>
                        </div>
                    </div>
                    <div class="tutoriel__etape">
                        <div class="tutoriel__numero">2</div>
                        <div class="tutoriel__contenu">
                            <h3>Utilisez les conteneurs</h3>
                            <p>Pour les objets encombrants, faites une demande de conteneur. Vous recevrez un code barre
                                par email.</p>
                        </div>
                    </div>
                    <div class="tutoriel__etape">
                        <div class="tutoriel__numero">3</div>
                        <div class="tutoriel__contenu">
                            <h3>Participez aux événements</h3>
                            <p>Inscrivez-vous aux ateliers et formations près de chez vous pour apprendre les techniques
                                d'upcycling.</p>
                        </div>
                    </div>
                    <div class="tutoriel__etape">
                        <div class="tutoriel__numero">4</div>
                        <div class="tutoriel__contenu">
                            <h3>Suivez votre impact</h3>
                            <p>Consultez votre Upcycling Score pour voir les déchets que vous avez évités.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Articles récents</h2>
                <span class="section__badge"><?= count($tous_articles) ?>
                    article<?= count($tous_articles) > 1 ? 's' : '' ?></span>
            </div>
            <div class="grille-cartes grille-cartes--trois" id="articles-conseils">
                <?php if (empty($tous_articles)): ?>
                    <p style="color:#999; padding:1rem;">Aucun article publié pour le moment.</p>
                <?php else: ?>
                    <?php foreach (array_slice($tous_articles, 0, 6) as $article): ?>
                        <article class="carte article">
                            <i class='bx <?= iconeArticle($article['type_article'] ?? '') ?>'
                                style="font-size:2rem; color:var(--premiere-couleur);"></i>
                            <h3><?= htmlspecialchars($article['titre']) ?></h3>
                            <p><?= htmlspecialchars(mb_strimwidth($article['contenu'] ?? '', 0, 100, '...')) ?></p>
                            <?php if (!empty($article['date_publi'])): ?>
                                <small style="color:#aaa;">
                                    <?= date('d/m/Y', strtotime($article['date_publi'])) ?>
                                </small>
                            <?php endif; ?>
                            <a href="#" class="article__lien">Lire la suite <i class='bx bx-right-arrow-alt'></i></a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>


    <div id="modal-tutoriel" class="modal-tuto" style="display:none;">
        <div class="modal-tuto__contenu">
            <div class="modal-tuto__entete">
                <h2>Bienvenue sur UpcycleConnect !</h2>
                <button id="fermer-tuto" class="modal-tuto__fermer">&times;</button>
            </div>
            <div class="modal-tuto__etape" id="etape-tuto">
                <p id="tuto-texte">Cliquez sur "Déposer un objet" pour commencer à partager vos objets à upcycler.</p>
                <div class="modal-tuto__nav">
                    <button id="tuto-prev" class="bouton bouton--petit">Précédent</button>
                    <span id="tuto-compteur">1/4</span>
                    <button id="tuto-next" class="bouton bouton--petit bouton--principal">Suivant</button>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'includes/particulier_footer.php'; ?>

    <style>
        .tutoriel__etapes {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .tutoriel__etape {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .tutoriel__numero {
            width: 2rem;
            height: 2rem;
            background-color: var(--premiere-couleur);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .tutoriel__contenu h3 {
            margin: 0 0 0.25rem 0;
            font-size: 1rem;
        }

        .tutoriel__contenu p {
            margin: 0;
            font-size: 0.9rem;
            color: #666;
        }

        .article__lien {
            display: inline-block;
            margin-top: 0.5rem;
            color: var(--premiere-couleur);
            font-weight: 600;
        }

        .modal-tuto {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-tuto__contenu {
            background: white;
            border-radius: 1rem;
            width: 90%;
            max-width: 450px;
            overflow: hidden;
        }

        .modal-tuto__entete {
            background-color: var(--premiere-couleur);
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-tuto__fermer {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .modal-tuto__etape {
            padding: 1.5rem;
        }

        .modal-tuto__nav {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
            align-items: center;
        }
    </style>

    <script src="assets/js/accueil.js"></script>
    <script>
        const etapes = [
            'Cliquez sur "Déposer un objet" pour commencer à partager vos objets à upcycler.',
            'Pour les objets encombrants, demandez un conteneur. Vous recevrez un code barre unique.',
            'Inscrivez-vous aux ateliers et formations près de chez vous.',
            'Suivez votre Upcycling Score et voyez votre impact écologique !'
        ];
        let etapeIndex = 0;

        const modal = document.getElementById('modal-tutoriel');
        const texte = document.getElementById('tuto-texte');
        const compteur = document.getElementById('tuto-compteur');

        function afficherEtape(i) {
            texte.textContent = etapes[i];
            compteur.textContent = `${i + 1}/${etapes.length}`;
            document.getElementById('tuto-prev').disabled = i === 0;
            document.getElementById('tuto-next').textContent = i === etapes.length - 1 ? 'Terminer' : 'Suivant';
        }

        document.getElementById('relancer-tuto')?.addEventListener('click', () => {
            etapeIndex = 0;
            afficherEtape(0);
            modal.style.display = 'flex';
        });
        document.getElementById('fermer-tuto')?.addEventListener('click', () => modal.style.display = 'none');
        document.getElementById('tuto-next')?.addEventListener('click', () => {
            if (etapeIndex < etapes.length - 1) { etapeIndex++; afficherEtape(etapeIndex); }
            else modal.style.display = 'none';
        });
        document.getElementById('tuto-prev')?.addEventListener('click', () => {
            if (etapeIndex > 0) { etapeIndex--; afficherEtape(etapeIndex); }
        });
    </script>
</body>

</html>