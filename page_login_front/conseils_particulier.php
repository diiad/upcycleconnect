<?php
session_start();
require_once 'traitements/session_info.php';

// Récupération des articles depuis l'API
$responseArticles = Http::get('http://localhost:8080/articles', [], $_SESSION['token'] ?? null);
$tous_articles    = $responseArticles['data'] ?? [];
if (!is_array($tous_articles)) $tous_articles = [];

// Tri par date de publication (plus récent en premier)
usort($tous_articles, fn($a, $b) =>
    strtotime($b['date_publi'] ?? 0) - strtotime($a['date_publi'] ?? 0)
);

// Retourne l'icône Boxicons selon le type d'article
function iconeArticle(string $type): string {
    return match(strtolower($type)) {
        'conseil'  => 'bx-bulb',
        'news'     => 'bx-news',
        'tutoriel' => 'bx-palette',
        default    => 'bx-leaf',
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

        <!-- Bannière -->
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Espace Conseils</h1>
                <p>Découvrez nos astuces et tutoriels pour réussir vos projets d'upcycling</p>
            </div>
            <i class='bx bx-lightbulb' style="font-size:3rem; color:var(--couleur-attention);"></i>
        </div>

        <!-- Liste des articles -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Articles récents</h2>
                <span class="section__badge">
                    <?= count($tous_articles) ?> article<?= count($tous_articles) > 1 ? 's' : '' ?>
                </span>
            </div>

            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($tous_articles)): ?>
                    <p style="color:#999; padding:1rem;">Aucun article publié pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($tous_articles as $article): ?>
                        <article class="carte article">
                            <i class='bx <?= iconeArticle($article['type_article'] ?? '') ?>'
                               style="font-size:2rem; color:var(--premiere-couleur);"></i>
                            <h3><?= htmlspecialchars($article['titre']) ?></h3>
                            <p><?= htmlspecialchars(mb_substr($article['contenu'] ?? '', 0, 100)) ?>…</p>
                            <?php if (!empty($article['date_publi'])): ?>
                                <small style="color:#aaa;">
                                    <?= date('d/m/Y', strtotime($article['date_publi'])) ?>
                                </small>
                            <?php endif; ?>
                            <!-- data-* : données passées à la modal via JS -->
                            <a href="#"
                               class="article__lien ouvrir-article"
                               data-titre="<?= htmlspecialchars($article['titre']) ?>"
                               data-contenu="<?= htmlspecialchars($article['contenu'] ?? '') ?>"
                               data-type="<?= htmlspecialchars(ucfirst($article['type_article'] ?? '')) ?>"
                               data-date="<?= !empty($article['date_publi']) ? date('d/m/Y', strtotime($article['date_publi'])) : '' ?>"
                               data-icone="<?= iconeArticle($article['type_article'] ?? '') ?>">
                                Lire la suite <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </main>

    <!-- Modal de lecture complète d'un article (alimentée par JS) -->
    <div id="modal-article" class="modal-article">
        <div class="modal-article__boite">
            <div class="modal-article__entete">
                <div class="modal-article__entete-gauche">
                    <i id="modal-icone" class="bx modal-article__icone"></i>
                    <div>
                        <span id="modal-type" class="modal-article__type"></span>
                        <h2 id="modal-titre" class="modal-article__titre"></h2>
                    </div>
                </div>
                <button id="fermer-article" class="modal-article__fermer">&times;</button>
            </div>
            <div class="modal-article__corps">
                <p id="modal-date" class="modal-article__date"></p>
                <div id="modal-contenu" class="modal-article__contenu"></div>
            </div>
        </div>
    </div>

    <?php require_once 'includes/particulier_footer.php'; ?>

    <script src="assets/js/accueil.js"></script>
    <script>
        // Ouvre la modal et affiche les données de l'article cliqué
        document.querySelectorAll('.ouvrir-article').forEach(lien => {
            lien.addEventListener('click', e => {
                e.preventDefault();
                document.getElementById('modal-titre').textContent   = lien.dataset.titre;
                document.getElementById('modal-contenu').textContent = lien.dataset.contenu;
                document.getElementById('modal-type').textContent    = lien.dataset.type;
                document.getElementById('modal-date').textContent    = lien.dataset.date ? 'Publié le ' + lien.dataset.date : '';
                document.getElementById('modal-icone').className     = 'bx ' + lien.dataset.icone + ' modal-article__icone';
                document.getElementById('modal-article').classList.add('ouvert');
                document.body.style.overflow = 'hidden';
            });
        });

        // Ferme la modal (bouton × ou clic en dehors)
        function fermerModal() {
            document.getElementById('modal-article').classList.remove('ouvert');
            document.body.style.overflow = '';
        }
        document.getElementById('fermer-article').addEventListener('click', fermerModal);
        document.getElementById('modal-article').addEventListener('click', e => {
            if (e.target === document.getElementById('modal-article')) fermerModal();
        });
    </script>
</body>
</html>
