<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

$rArticles = Http::get('http://localhost:8080/articles', [], $token);
$articles  = is_array($rArticles['data'] ?? null) ? $rArticles['data'] : [];

// Tri par date de publication decroissante
usort($articles, fn($a,$b) => strtotime($b['date_publi'] ?? '0') - strtotime($a['date_publi'] ?? '0'));

// Compteurs par type
$types_count = [];
foreach ($articles as $a) {
    $t = strtolower($a['type_article'] ?? 'autre');
    $types_count[$t] = ($types_count[$t] ?? 0) + 1;
}

function iconeArticleAdmin(string $type): string {
    return match(strtolower($type)) {
        'conseil'            => 'bx-bulb',
        'astuce'             => 'bx-wrench',
        'tutoriel', 'tuto'   => 'bx-palette',
        'formation'          => 'bx-certification',
        default              => 'bx-leaf',
    };
}

$onglet = $_GET['onglet'] ?? 'liste';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Articles & Conseils - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php $succes = $_GET['succes'] ?? null; $erreur = $_GET['erreur'] ?? null; ?>
                <?php if ($succes === 'cree'):       ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Article publié avec succès.</div>
                <?php elseif ($succes === 'supprime'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Article supprimé.</div>
                <?php elseif ($erreur === 'api'):    ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API.</div>
                <?php elseif ($erreur === 'champs'): ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Champs manquants.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-news' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Total articles</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= count($articles) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-bulb color-warning'></i>
                        <div class="stat-admin-contenu">
                            <h3>Conseils</h3>
                            <span class="stat-valeur color-warning"><?= $types_count['conseil'] ?? 0 ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-news color-info'></i>
                        <div class="stat-admin-contenu">
                            <h3>News</h3>
                            <span class="stat-valeur color-info"><?= $types_count['news'] ?? 0 ?></span>
                        </div>
                    </div>
                </section>

                <!-- Onglets -->
                <div class="onglets">
                    <a href="articles.php?onglet=liste" class="onglet <?= $onglet === 'liste' ? 'actif' : '' ?>">
                        <i class='bx bx-list-ul'></i> Tous les articles
                        <span class="badge-statut badge-mini <?= $onglet === 'liste' ? 'actif' : 'brouillon' ?>"><?= count($articles) ?></span>
                    </a>
                    <a href="articles.php?onglet=nouveau" class="onglet <?= $onglet === 'nouveau' ? 'actif' : '' ?>">
                        <i class='bx bx-plus-circle'></i> Nouvel article
                    </a>
                </div>

                <!-- LISTE ================== -->
                <?php if ($onglet === 'liste'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Articles publiés</h2>
                        <div class="filtre-bar">
                            <select class="filtre-select" id="filtre-type">
                                <option value="tous">Tous les types</option>
                                <option value="conseil">Conseils</option>
                                <option value="news">News</option>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($articles)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucun article publié. <a href="articles.php?onglet=nouveau" class="lien-principal">Créer le premier →</a></p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table" id="table-articles">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Titre</th>
                                    <th>Extrait</th>
                                    <th>Publié le</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($articles as $a):
                                $type  = strtolower($a['type_article'] ?? 'autre');
                                $icone = iconeArticleAdmin($type);
                                $date  = !empty($a['date_publi']) ? date('d/m/Y', strtotime($a['date_publi'])) : '—';
                            ?>
                            <tr data-type="<?= htmlspecialchars($type) ?>">
                                <td>
                                    <span class="badge-statut <?= match($type) {
                                        'conseil'            => 'dispo',
                                        'astuce'             => 'en-cours',
                                        'tutoriel', 'tuto'   => 'actif',
                                        'formation'          => 'valide',
                                        default              => 'brouillon'
                                    } ?>">
                                        <i class='bx <?= $icone ?>'></i>
                                        <?= ucfirst($type) ?>
                                    </span>
                                </td>
                                <td><strong><?= htmlspecialchars($a['titre'] ?? '') ?></strong></td>
                                <td class="text-muted" style="max-width:260px;">
                                    <?= htmlspecialchars(mb_strimwidth($a['contenu'] ?? '', 0, 90, '…')) ?>
                                </td>
                                <td class="text-muted truncate"><?= $date ?></td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-delete btn-suppr-article"
                                        data-id="<?= htmlspecialchars($a['id_article'] ?? '') ?>"
                                        title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                    <form id="form-suppr-article-<?= htmlspecialchars($a['id_article'] ?? '') ?>"
                                          method="GET" action="traitements/article_delete.php" style="display:none;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($a['id_article'] ?? '') ?>">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <!-- NOUVEL ARTICLE ================== -->
                <?php elseif ($onglet === 'nouveau'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Publier un article</h2>
                    </div>

                    <div class="carte carte--form" style="max-width:680px;">
                        <form method="POST" action="traitements/article_create.php">
                            <div class="form-grid-2">
                                <div class="champ-groupe full">
                                    <label>Titre <span class="color-erreur">*</span></label>
                                    <input type="text" name="titre" placeholder="Titre de l'article..." required>
                                </div>
                                <div class="champ-groupe">
                                    <label>Type <span class="color-erreur">*</span></label>
                                    <select name="type_article" required>
                                        <option value="">— Choisir —</option>
                                        <option value="conseil">💡 Conseil</option>
                                        <option value="news">📰 News</option>
                                    </select>
                                </div>
                                <div class="champ-groupe">
                                    <label>Date de publication</label>
                                    <input type="date" name="date_publi" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="champ-groupe full">
                                    <label>Contenu <span class="color-erreur">*</span></label>
                                    <textarea name="contenu" rows="8"
                                        placeholder="Rédigez le contenu de votre article..."
                                        class="champ-textarea"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="flex-gap mt-md">
                                <button type="submit" class="btn-submit">
                                    <i class='bx bx-send'></i> Publier l'article
                                </button>
                                <a href="articles.php" class="bouton bouton--petit">Annuler</a>
                            </div>
                        </form>
                    </div>
                </section>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    // Filtre par type (masque/affiche les lignes)
    document.getElementById('filtre-type')?.addEventListener('change', function() {
        const val = this.value;
        document.querySelectorAll('#table-articles tbody tr').forEach(tr => {
            tr.style.display = (val === 'tous' || tr.dataset.type === val) ? '' : 'none';
        });
    });

    // Supprimer un article
    document.querySelectorAll('.btn-suppr-article').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm('Supprimer cet article ? Cette action est irréversible.')) {
                document.getElementById('form-suppr-article-' + btn.dataset.id).submit();
            }
        });
    });
    </script>
</body>
</html>
