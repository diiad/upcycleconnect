<?php
session_start();
require_once 'session_salarie.php';

$token = $_SESSION['token'] ?? null;

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// Tous les forums + users pour les auteurs
$rForums = Http::get('http://localhost:8080/forums', [], $token);
$forums  = is_array($rForums['data'] ?? null) ? $rForums['data'] : [];

$rUsers = Http::get('http://localhost:8080/users', [], $token);
$users_map = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_map[$u['id_user']] = $u;
}

// Vue active
$forum_id     = trim($_GET['forum'] ?? '');
$sujet_id     = trim($_GET['sujet'] ?? '');
$forum_actuel = null;
$sujets       = [];
$sujet_actuel = null;
$messages     = [];

if ($sujet_id) {
    $rSujet       = Http::get('http://localhost:8080/sujets/' . urlencode($sujet_id), [], $token);
    $sujet_actuel = $rSujet['data'] ?? null;
    if ($sujet_actuel) {
        $forum_id = $sujet_actuel['id_forum'] ?? '';
        foreach ($forums as $f) {
            if (($f['id_forum'] ?? '') === $forum_id) { $forum_actuel = $f; break; }
        }
        $rMessages = Http::get('http://localhost:8080/sujets/' . urlencode($sujet_id) . '/messages', [], $token);
        $messages  = is_array($rMessages['data'] ?? null) ? $rMessages['data'] : [];
    }
} elseif ($forum_id) {
    foreach ($forums as $f) {
        if (($f['id_forum'] ?? '') === $forum_id) { $forum_actuel = $f; break; }
    }
    if ($forum_actuel) {
        $rSujets = Http::get('http://localhost:8080/forums/' . urlencode($forum_id) . '/sujets', [], $token);
        $sujets  = is_array($rSujets['data'] ?? null) ? $rSujets['data'] : [];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Modération forum - UpcycleConnect Salarié</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <!-- Alertes -->
                <?php if ($succes === 'sujet_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Sujet supprimé.</div>
                <?php elseif ($succes === 'forum_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Forum supprimé.</div>
                <?php elseif ($succes === 'forum_cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Forum créé avec succès.</div>
                <?php elseif ($succes === 'message_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Message supprimé.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API, veuillez réessayer.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Le titre du forum est obligatoire.</div>
                <?php endif; ?>

                <!-- Fil d'ariane -->
                <div style="margin-bottom:1.25rem; font-size:.88rem; color:#888; display:flex; align-items:center; gap:.4rem; flex-wrap:wrap;">
                    <a href="forum.php" style="color:var(--premiere-couleur); text-decoration:none;"><i class='bx bx-chat'></i> Forums</a>
                    <?php if ($forum_actuel): ?>
                        <i class='bx bx-chevron-right'></i>
                        <a href="forum.php?forum=<?= urlencode($forum_actuel['id_forum']) ?>" style="color:var(--premiere-couleur); text-decoration:none;">
                            <?= htmlspecialchars(mb_strimwidth($forum_actuel['titre'] ?? '', 0, 30, '…')) ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($sujet_actuel): ?>
                        <i class='bx bx-chevron-right'></i>
                        <span style="color:#555;"><?= htmlspecialchars(mb_strimwidth($sujet_actuel['titre'] ?? '', 0, 35, '…')) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Stats (visible uniquement sur la vue liste) -->
                <?php if (!$forum_actuel && !$sujet_actuel): ?>
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-chat' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Forums actifs</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= count($forums) ?></span>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <?php if ($sujet_actuel): ?>
                <!-- ═══════════════════════════════════════
                     VUE MESSAGES D'UN SUJET
                ═══════════════════════════════════════ -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">
                            <i class='bx bx-message-dots'></i>
                            <?= htmlspecialchars($sujet_actuel['titre'] ?? 'Sujet') ?>
                        </h2>
                        <span class="section__badge"><?= count($messages) ?> message<?= count($messages) > 1 ? 's' : '' ?></span>
                    </div>

                    <?php
                        $auteur_s = $users_map[$sujet_actuel['id_user'] ?? ''] ?? null;
                        $nom_as   = $auteur_s ? htmlspecialchars(($auteur_s['prenom'] ?? '') . ' ' . strtoupper($auteur_s['nom'] ?? '')) : 'Inconnu';
                        $ts_s     = strtotime($sujet_actuel['date_creation'] ?? '');
                    ?>
                    <div class="carte" style="padding:.75rem 1.25rem; margin-bottom:1.25rem; font-size:.85rem; color:#888;">
                        <i class='bx bx-user'></i> Ouvert par <strong><?= $nom_as ?></strong>
                        &nbsp;·&nbsp; <i class='bx bx-calendar'></i> <?= $ts_s ? date('d/m/Y à H\hi', $ts_s) : '—' ?>
                    </div>

                    <?php if (empty($messages)): ?>
                        <p class="text-muted mt-md">Aucun message dans ce sujet.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Auteur</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($messages as $msg):
                                $auteur_m = $users_map[$msg['id_user'] ?? ''] ?? null;
                                $nom_m    = $auteur_m
                                    ? htmlspecialchars(($auteur_m['prenom'] ?? '') . ' ' . strtoupper($auteur_m['nom'] ?? ''))
                                    : 'Inconnu';
                                $ts_m = strtotime($msg['date_post'] ?? '');
                            ?>
                            <tr>
                                <td style="white-space:nowrap; font-weight:600;"><?= $nom_m ?></td>
                                <td style="max-width:420px; word-break:break-word; font-size:.88rem;">
                                    <?= nl2br(htmlspecialchars(mb_strimwidth($msg['contenu'] ?? '', 0, 200, '…'))) ?>
                                </td>
                                <td class="text-muted" style="white-space:nowrap;"><?= $ts_m ? date('d/m/Y H\hi', $ts_m) : '—' ?></td>
                                <td class="actions-cell">
                                    <form method="GET" action="traitements/message_delete.php"
                                          onsubmit="return confirm('Supprimer ce message définitivement ?');">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($msg['id_message'] ?? '') ?>">
                                        <input type="hidden" name="id_sujet" value="<?= htmlspecialchars($sujet_id) ?>">
                                        <button type="submit" class="btn-action btn-action--delete">
                                            <i class='bx bx-trash'></i> Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <?php elseif ($forum_actuel): ?>
                <!-- ═══════════════════════════════════════
                     VUE SUJETS D'UN FORUM
                ═══════════════════════════════════════ -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">
                            <i class='bx bx-chat'></i> <?= htmlspecialchars($forum_actuel['titre'] ?? '') ?>
                        </h2>
                        <span class="section__badge"><?= count($sujets) ?> sujet<?= count($sujets) > 1 ? 's' : '' ?></span>
                    </div>

                    <?php if (empty($sujets)): ?>
                        <p class="text-muted mt-md">Aucun sujet dans ce forum.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Sujet</th>
                                    <th>Auteur</th>
                                    <th>Date création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($sujets as $s):
                                $id_sujet = $s['id_sujet'] ?? '';
                                $auteur_s = $users_map[$s['id_user'] ?? ''] ?? null;
                                $nom_s    = $auteur_s
                                    ? htmlspecialchars(($auteur_s['prenom'] ?? '') . ' ' . strtoupper($auteur_s['nom'] ?? ''))
                                    : 'Inconnu';
                                $date_s   = !empty($s['date_creation']) ? date('d/m/Y à H\hi', strtotime($s['date_creation'])) : '—';
                            ?>
                            <tr>
                                <td>
                                    <a href="forum.php?sujet=<?= urlencode($id_sujet) ?>"
                                       style="color:var(--premiere-couleur); font-weight:600; text-decoration:none;">
                                        <i class='bx bx-message-square-dots'></i>
                                        <?= htmlspecialchars($s['titre'] ?? '') ?>
                                    </a>
                                </td>
                                <td class="text-muted"><?= $nom_s ?></td>
                                <td class="text-muted"><?= $date_s ?></td>
                                <td class="actions-cell">
                                    <form method="GET" action="traitements/sujet_delete.php"
                                          onsubmit="return confirm('Supprimer ce sujet et tous ses messages ?');">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($id_sujet) ?>">
                                        <input type="hidden" name="id_forum" value="<?= htmlspecialchars($forum_id) ?>">
                                        <button type="submit" class="btn-action btn-action--delete">
                                            <i class='bx bx-trash'></i> Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <?php else: ?>
                <!-- ═══════════════════════════════════════
                     VUE LISTE DES FORUMS
                ═══════════════════════════════════════ -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Forums de la communauté</h2>
                        <span class="section__badge"><?= count($forums) ?> forum<?= count($forums) > 1 ? 's' : '' ?></span>
                    </div>

                    <!-- Formulaire création forum -->
                    <div class="carte" style="margin-bottom:1.5rem; padding:1.25rem 1.5rem;">
                        <h3 style="margin:0 0 .75rem; font-size:1rem;">
                            <i class='bx bx-plus-circle' style="color:var(--premiere-couleur);"></i> Créer un forum
                        </h3>
                        <form method="POST" action="traitements/forum_create.php">
                            <div style="display:flex; gap:.75rem; flex-wrap:wrap; align-items:flex-end;">
                                <div style="flex:1; min-width:200px;">
                                    <label style="font-size:.82rem; color:#888; display:block; margin-bottom:.3rem;">Titre <span style="color:red">*</span></label>
                                    <input type="text" name="titre" required maxlength="200"
                                           placeholder="Nom du forum…"
                                           style="width:100%; border:1.5px solid #ddd; border-radius:.5rem; padding:.5rem .75rem; font-size:.95rem; box-sizing:border-box;">
                                </div>
                                <div style="flex:2; min-width:200px;">
                                    <label style="font-size:.82rem; color:#888; display:block; margin-bottom:.3rem;">Description</label>
                                    <input type="text" name="description" maxlength="500"
                                           placeholder="Description courte (optionnel)…"
                                           style="width:100%; border:1.5px solid #ddd; border-radius:.5rem; padding:.5rem .75rem; font-size:.95rem; box-sizing:border-box;">
                                </div>
                                <button type="submit" class="bouton bouton--principal" style="white-space:nowrap;">
                                    <i class='bx bx-plus'></i> Créer
                                </button>
                            </div>
                        </form>
                    </div>

                    <?php if (empty($forums)): ?>
                        <p class="text-muted mt-md">Aucun forum disponible. Créez le premier ci-dessus.</p>
                    <?php else: ?>
                    <div class="grille-cartes grille-cartes--deux">
                    <?php foreach ($forums as $f):
                        $id_forum = $f['id_forum'] ?? '';
                        $titre_f  = $f['titre'] ?? '';
                        $desc_f   = $f['description'] ?? '';
                    ?>
                        <div class="carte carte--statut" style="flex-direction:column; align-items:flex-start; gap:.75rem;">
                            <div>
                                <p class="carte__titre-petit" style="font-size:1rem; font-weight:700;">
                                    <i class='bx bx-chat' style="color:var(--premiere-couleur); margin-right:.3rem;"></i>
                                    <?= htmlspecialchars($titre_f) ?>
                                </p>
                                <?php if ($desc_f): ?>
                                    <p class="carte__soustitre"><?= htmlspecialchars(mb_strimwidth($desc_f, 0, 80, '…')) ?></p>
                                <?php endif; ?>
                            </div>
                            <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
                                <a href="forum.php?forum=<?= urlencode($id_forum) ?>" class="bouton bouton--petit bouton--principal">
                                    <i class='bx bx-search'></i> Voir les sujets
                                </a>
                                <form method="GET" action="traitements/forum_delete.php"
                                      onsubmit="return confirm('Supprimer le forum &quot;<?= htmlspecialchars(addslashes($titre_f)) ?>&quot; et tous ses sujets ? Cette action est irréversible.');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($id_forum) ?>">
                                    <button type="submit" class="bouton bouton--petit bouton--refus">
                                        <i class='bx bx-trash'></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </section>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
