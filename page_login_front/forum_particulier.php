<?php
session_start();
require_once 'traitements/session_info.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// Tous les forums
$rForums = Http::get('http://localhost:8080/forums', [], $token);
$forums  = is_array($rForums['data'] ?? null) ? $rForums['data'] : [];

// Si on est sur un forum précis → charger ses sujets
$forum_id     = trim($_GET['forum'] ?? '');
$forum_actuel = null;
$sujets       = [];

if ($forum_id) {
    foreach ($forums as $f) {
        if (($f['id_forum'] ?? '') === $forum_id) {
            $forum_actuel = $f;
            break;
        }
    }
    if ($forum_actuel) {
        $rSujets = Http::get('http://localhost:8080/forums/' . urlencode($forum_id) . '/sujets', [], $token);
        $sujets  = is_array($rSujets['data'] ?? null) ? $rSujets['data'] : [];
    }
}

// Récupérer les infos utilisateurs pour afficher les auteurs des sujets
$users_map = [];
if (!empty($sujets)) {
    $rUsers = Http::get('http://localhost:8080/users', [], $token);
    $users  = is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [];
    foreach ($users as $u) {
        $users_map[$u['id_user'] ?? ''] = $u;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Forum - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <?php if ($succes === 'cree'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Sujet créé avec succès !</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la création. Veuillez réessayer.</div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir le titre du sujet.</div>
        <?php endif; ?>

        <?php if ($forum_actuel): ?>
        <!-- ── Vue d'un forum : liste de ses sujets ── -->

        <div class="accueil__section">
            <div class="section__entete">
                <div>
                    <a href="forum_particulier.php" style="color:var(--texte-clair); font-size:.88rem; text-decoration:none;">
                        <i class='bx bx-arrow-back'></i> Tous les forums
                    </a>
                    <h2 class="section__titre" style="margin-top:.4rem;">
                        <i class='bx bx-chat' style="color:var(--premiere-couleur);"></i>
                        <?= htmlspecialchars($forum_actuel['titre'] ?? '') ?>
                    </h2>
                    <?php if (!empty($forum_actuel['description'])): ?>
                        <p style="color:#888; font-size:.9rem; margin:.25rem 0 0;"><?= htmlspecialchars($forum_actuel['description']) ?></p>
                    <?php endif; ?>
                </div>
                <span class="section__badge"><?= count($sujets) ?> sujet<?= count($sujets) > 1 ? 's' : '' ?></span>
            </div>

            <!-- Formulaire nouveau sujet -->
            <div class="carte" style="margin-bottom:1.5rem; padding:1.25rem 1.5rem;">
                <h3 style="margin:0 0 .75rem; font-size:1rem;"><i class='bx bx-pencil' style="color:var(--premiere-couleur);"></i> Créer un nouveau sujet</h3>
                <form method="POST" action="traitements/sujet_create.php">
                    <input type="hidden" name="id_forum" value="<?= htmlspecialchars($forum_id) ?>">
                    <div style="display:flex; gap:.75rem; align-items:flex-end; flex-wrap:wrap;">
                        <div style="flex:1; min-width:200px;">
                            <div class="champ-saisie" style="margin:0;">
                                <i class='bx bx-text champ-saisie__icone'></i>
                                <input type="text" name="titre" placeholder="Titre de votre sujet…"
                                       class="champ-saisie__input" required maxlength="200">
                            </div>
                        </div>
                        <button type="submit" class="bouton bouton--principal" style="white-space:nowrap;">
                            <i class='bx bx-plus'></i> Créer le sujet
                        </button>
                    </div>
                </form>
            </div>

            <!-- Liste des sujets -->
            <?php if (empty($sujets)): ?>
                <div style="text-align:center; padding:3rem 1rem; color:#888;">
                    <i class='bx bx-message-x' style="font-size:3rem; display:block; margin-bottom:.75rem; color:#ccc;"></i>
                    <strong>Aucun sujet pour le moment.</strong>
                    <p style="margin:.5rem 0 0; font-size:.9rem;">Soyez le premier à lancer une discussion !</p>
                </div>
            <?php else: ?>
                <div class="forum-sujets">
                    <?php foreach ($sujets as $s):
                        $auteur = $users_map[$s['id_user'] ?? ''] ?? null;
                        $nom_auteur = $auteur
                            ? htmlspecialchars(($auteur['prenom'] ?? '') . ' ' . strtoupper(mb_substr($auteur['nom'] ?? '', 0, 1)) . '.')
                            : 'Anonyme';
                        $ts  = strtotime($s['date_creation'] ?? '');
                        $date_fmt = $ts ? date('d/m/Y', $ts) : '—';
                        $heure    = $ts ? date('H\hi', $ts) : '';
                        $est_moi  = ($s['id_user'] ?? '') === $id_user;
                    ?>
                    <a href="sujet_particulier.php?id=<?= urlencode($s['id_sujet'] ?? '') ?>"
                       class="carte carte--sujet <?= $est_moi ? 'carte--sujet-moi' : '' ?>">
                        <div class="sujet__icone">
                            <i class='bx bx-message-square-dots'></i>
                        </div>
                        <div class="sujet__contenu">
                            <h3 class="sujet__titre"><?= htmlspecialchars($s['titre'] ?? '') ?></h3>
                            <p class="sujet__meta">
                                Par <strong><?= $nom_auteur ?></strong>
                                <?php if ($est_moi): ?>
                                    <span class="badge-moi">moi</span>
                                <?php endif; ?>
                                &nbsp;·&nbsp; <?= $date_fmt ?><?= $heure ? ' à ' . $heure : '' ?>
                            </p>
                        </div>
                        <div class="sujet__fleche">
                            <i class='bx bx-chevron-right'></i>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <!-- ── Vue liste de tous les forums ── -->

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre"><i class='bx bx-chat'></i> Forum communautaire</h2>
            </div>
            <p style="color:#888; margin-bottom:1.5rem;">
                Échangez avec la communauté UpcycleConnect : posez vos questions, partagez vos astuces, organisez des échanges.
            </p>

            <?php if (empty($forums)): ?>
                <div style="text-align:center; padding:3rem 1rem; color:#888;">
                    <i class='bx bx-chat' style="font-size:3rem; display:block; margin-bottom:.75rem; color:#ccc;"></i>
                    <strong>Le forum n'est pas encore ouvert.</strong>
                    <p style="margin:.5rem 0 0; font-size:.9rem;">Revenez bientôt !</p>
                </div>
            <?php else: ?>
                <div class="forum-liste">
                    <?php foreach ($forums as $f):
                        $id_f   = $f['id_forum']    ?? '';
                        $titre  = $f['titre']        ?? 'Forum sans titre';
                        $desc   = $f['description']  ?? '';
                    ?>
                    <a href="forum_particulier.php?forum=<?= urlencode($id_f) ?>" class="carte carte--forum">
                        <div class="forum__icone">
                            <i class='bx bx-chat'></i>
                        </div>
                        <div class="forum__contenu">
                            <h3 class="forum__titre"><?= htmlspecialchars($titre) ?></h3>
                            <?php if ($desc): ?>
                                <p class="forum__desc"><?= htmlspecialchars(mb_strimwidth($desc, 0, 100, '…')) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="forum__fleche">
                            <i class='bx bx-chevron-right'></i>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php endif; ?>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>

<style>
/* ── Forum liste ── */
.forum-liste {
    display: flex;
    flex-direction: column;
    gap: .75rem;
}
.carte--forum {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-radius: var(--border-radius, .75rem);
    border: 1.5px solid var(--couleur-bordure, #e0e0e0);
    background: var(--fond-blanc, #fff);
    text-decoration: none;
    color: inherit;
    transition: border-color .2s, box-shadow .2s, transform .15s;
    cursor: pointer;
}
.carte--forum:hover {
    border-color: var(--premiere-couleur, #4caf50);
    box-shadow: 0 4px 16px rgba(76,175,80,.12);
    transform: translateY(-2px);
}
.forum__icone {
    width: 2.8rem;
    height: 2.8rem;
    border-radius: 50%;
    background: var(--premiere-couleur-claire, #e8f5e9);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: var(--premiere-couleur, #4caf50);
    flex-shrink: 0;
}
.forum__contenu { flex: 1; min-width: 0; }
.forum__titre {
    font-size: 1rem;
    font-weight: 700;
    color: var(--texte-sombre, #222);
    margin: 0 0 .2rem;
}
.forum__desc {
    font-size: .85rem;
    color: #888;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.forum__fleche { font-size: 1.4rem; color: #ccc; flex-shrink: 0; }
.carte--forum:hover .forum__fleche { color: var(--premiere-couleur, #4caf50); }

/* ── Sujets ── */
.forum-sujets {
    display: flex;
    flex-direction: column;
    gap: .6rem;
}
.carte--sujet {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: .9rem 1.25rem;
    border-radius: var(--border-radius, .75rem);
    border: 1.5px solid var(--couleur-bordure, #e0e0e0);
    background: var(--fond-blanc, #fff);
    text-decoration: none;
    color: inherit;
    transition: border-color .2s, box-shadow .2s, transform .15s;
}
.carte--sujet:hover {
    border-color: var(--premiere-couleur, #4caf50);
    box-shadow: 0 4px 12px rgba(76,175,80,.1);
    transform: translateY(-1px);
}
.carte--sujet-moi {
    border-left: 3px solid var(--premiere-couleur, #4caf50);
}
.sujet__icone {
    font-size: 1.5rem;
    color: var(--premiere-couleur, #4caf50);
    flex-shrink: 0;
}
.sujet__contenu { flex: 1; min-width: 0; }
.sujet__titre {
    font-size: .95rem;
    font-weight: 700;
    color: var(--texte-sombre, #222);
    margin: 0 0 .15rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.sujet__meta {
    font-size: .8rem;
    color: #999;
    margin: 0;
}
.sujet__fleche { font-size: 1.3rem; color: #ccc; flex-shrink: 0; }
.carte--sujet:hover .sujet__fleche { color: var(--premiere-couleur, #4caf50); }
.badge-moi {
    background: var(--premiere-couleur, #4caf50);
    color: #fff;
    font-size: .65rem;
    font-weight: 700;
    padding: .1rem .4rem;
    border-radius: 1rem;
    text-transform: uppercase;
    letter-spacing: .04em;
    vertical-align: middle;
}
/* Champ saisie forum */
.champ-saisie {
    position: relative;
    display: flex;
    align-items: center;
    border: 1.5px solid var(--couleur-bordure, #ddd);
    border-radius: .6rem;
    padding: .5rem .75rem;
    gap: .5rem;
    background: var(--fond-clair, #fafafa);
    transition: border-color .2s;
}
.champ-saisie:focus-within {
    border-color: var(--premiere-couleur, #4caf50);
    background: #fff;
}
.champ-saisie__icone { color: #aaa; font-size: 1.1rem; flex-shrink: 0; }
.champ-saisie__input {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
    font-size: .95rem;
    color: var(--texte-sombre, #333);
}
</style>

    <script src="assets/js/accueil.js"></script>
</body>
</html>
