<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// ── Données de base ──────────────────────────────────────────────
$rForums = Http::get('http://localhost:8080/forums', [], $token);
$forums  = is_array($rForums['data'] ?? null) ? $rForums['data'] : [];

$rUsers = Http::get('http://localhost:8080/users', [], $token);
$users_map = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_map[$u['id_user']] = $u;
}

// ── Vue active ──────────────────────────────────────────────────
$forum_id = trim($_GET['forum'] ?? '');
$sujet_id = trim($_GET['sujet'] ?? '');

$forum_actuel = null;
$sujets       = [];
$sujet_actuel = null;
$messages     = [];

if ($sujet_id) {
    // Vue messages d'un sujet
    $rSujet    = Http::get('http://localhost:8080/sujets/' . urlencode($sujet_id), [], $token);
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
    // Vue sujets d'un forum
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
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Gestion forum - UpcycleConnect Admin</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <!-- Alertes -->
                <?php if ($succes === 'forum_cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Forum créé avec succès.</div>
                <?php elseif ($succes === 'forum_modifie'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Forum mis à jour.</div>
                <?php elseif ($succes === 'forum_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Forum supprimé.</div>
                <?php elseif ($succes === 'sujet_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Sujet supprimé.</div>
                <?php elseif ($succes === 'message_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Message supprimé.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API, veuillez réessayer.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Champs obligatoires manquants.</div>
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

                <?php if ($sujet_actuel): ?>
                <!-- ══════════════════════════════════════════════════════
                     VUE MESSAGES D'UN SUJET
                ══════════════════════════════════════════════════════ -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">
                            <i class='bx bx-message-dots'></i>
                            <?= htmlspecialchars($sujet_actuel['titre'] ?? 'Sujet') ?>
                        </h2>
                        <span class="section__badge"><?= count($messages) ?> message<?= count($messages) > 1 ? 's' : '' ?></span>
                    </div>

                    <?php
                        $auteur_sujet = $users_map[$sujet_actuel['id_user'] ?? ''] ?? null;
                        $nom_auteur_s = $auteur_sujet
                            ? htmlspecialchars(($auteur_sujet['prenom'] ?? '') . ' ' . strtoupper($auteur_sujet['nom'] ?? ''))
                            : 'Inconnu';
                        $ts_sujet = strtotime($sujet_actuel['date_creation'] ?? '');
                    ?>
                    <div class="carte" style="padding:1rem 1.25rem; margin-bottom:1.25rem; font-size:.85rem; color:#888;">
                        <i class='bx bx-user'></i> Ouvert par <strong><?= $nom_auteur_s ?></strong>
                        &nbsp;·&nbsp; <i class='bx bx-calendar'></i> <?= $ts_sujet ? date('d/m/Y à H\hi', $ts_sujet) : '—' ?>
                    </div>

                    <?php if (empty($messages)): ?>
                        <p class="text-muted mt-md">Aucun message dans ce sujet.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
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
                                $auteur_msg = $users_map[$msg['id_user'] ?? ''] ?? null;
                                $nom_msg    = $auteur_msg
                                    ? htmlspecialchars(($auteur_msg['prenom'] ?? '') . ' ' . strtoupper($auteur_msg['nom'] ?? ''))
                                    : 'Inconnu';
                                $ts_msg     = strtotime($msg['date_post'] ?? '');
                            ?>
                            <tr>
                                <td style="white-space:nowrap; font-weight:600;"><?= $nom_msg ?></td>
                                <td style="max-width:480px; word-break:break-word; font-size:.88rem;">
                                    <?= nl2br(htmlspecialchars(mb_strimwidth($msg['contenu'] ?? '', 0, 200, '…'))) ?>
                                </td>
                                <td class="text-muted" style="white-space:nowrap;"><?= $ts_msg ? date('d/m/Y H\hi', $ts_msg) : '—' ?></td>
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
                <!-- ══════════════════════════════════════════════════════
                     VUE SUJETS D'UN FORUM
                ══════════════════════════════════════════════════════ -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">
                            <i class='bx bx-chat'></i> <?= htmlspecialchars($forum_actuel['titre'] ?? '') ?>
                        </h2>
                        <span class="section__badge"><?= count($sujets) ?> sujet<?= count($sujets) > 1 ? 's' : '' ?></span>
                    </div>
                    <?php if (!empty($forum_actuel['description'])): ?>
                        <p style="color:#888; font-size:.88rem; margin-bottom:1rem;"><?= htmlspecialchars($forum_actuel['description']) ?></p>
                    <?php endif; ?>

                    <?php if (empty($sujets)): ?>
                        <p class="text-muted mt-md">Aucun sujet dans ce forum.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Titre du sujet</th>
                                    <th>Auteur</th>
                                    <th>Créé le</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($sujets as $s):
                                $auteur_s = $users_map[$s['id_user'] ?? ''] ?? null;
                                $nom_s    = $auteur_s
                                    ? htmlspecialchars(($auteur_s['prenom'] ?? '') . ' ' . strtoupper($auteur_s['nom'] ?? ''))
                                    : 'Inconnu';
                                $ts_s = strtotime($s['date_creation'] ?? '');
                            ?>
                            <tr>
                                <td>
                                    <a href="forum.php?sujet=<?= urlencode($s['id_sujet'] ?? '') ?>"
                                       style="color:var(--premiere-couleur); font-weight:600; text-decoration:none;">
                                        <i class='bx bx-message-square-dots'></i>
                                        <?= htmlspecialchars($s['titre'] ?? '') ?>
                                    </a>
                                </td>
                                <td><?= $nom_s ?></td>
                                <td class="text-muted"><?= $ts_s ? date('d/m/Y à H\hi', $ts_s) : '—' ?></td>
                                <td class="actions-cell">
                                    <form method="GET" action="traitements/sujet_delete.php"
                                          onsubmit="return confirm('Supprimer ce sujet et tous ses messages ?');">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($s['id_sujet'] ?? '') ?>">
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
                <!-- ══════════════════════════════════════════════════════
                     VUE LISTE DES FORUMS
                ══════════════════════════════════════════════════════ -->

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-chat' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Forums</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= count($forums) ?></span>
                        </div>
                    </div>
                </section>

                <!-- Formulaire création -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre"><i class='bx bx-chat'></i> Forums</h2>
                        <button class="btn-action btn-action--new" id="btn-creer-forum">
                            <i class='bx bx-plus'></i> Nouveau forum
                        </button>
                    </div>

                    <?php if (empty($forums)): ?>
                        <p class="text-muted mt-md">Aucun forum pour le moment. Créez le premier ci-dessus.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($forums as $f):
                                $id_f   = $f['id_forum']    ?? '';
                                $titre_f = $f['titre']       ?? '';
                                $desc_f  = $f['description'] ?? '';
                            ?>
                            <tr>
                                <td>
                                    <a href="forum.php?forum=<?= urlencode($id_f) ?>"
                                       style="color:var(--premiere-couleur); font-weight:700; text-decoration:none;">
                                        <i class='bx bx-chat'></i> <?= htmlspecialchars($titre_f) ?>
                                    </a>
                                </td>
                                <td class="text-muted" style="font-size:.85rem; max-width:360px;">
                                    <?= $desc_f ? htmlspecialchars(mb_strimwidth($desc_f, 0, 100, '…')) : '<em>—</em>' ?>
                                </td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-action--edit btn-modifier-forum"
                                        data-id="<?= htmlspecialchars($id_f) ?>"
                                        data-titre="<?= htmlspecialchars($titre_f) ?>"
                                        data-description="<?= htmlspecialchars($desc_f) ?>">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <form method="GET" action="traitements/forum_delete.php"
                                          onsubmit="return confirm('Supprimer &quot;<?= htmlspecialchars(addslashes($titre_f)) ?>&quot; et tous ses sujets ? Cette action est irréversible.');"
                                          style="display:inline;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($id_f) ?>">
                                        <button type="submit" class="btn-action btn-action--delete">
                                            <i class='bx bx-trash'></i>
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

                <?php endif; ?>

            </div>
        </div>
    </main>

    <!-- Modal créer forum -->
    <div id="modal-creer-forum" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer-forum">&times;</span>
            <h2><i class='bx bx-chat'></i> Nouveau forum</h2>
            <form method="POST" action="traitements/forum_create.php">
                <span class="modal-label">Titre *</span>
                <div class="champ-groupe">
                    <i class='bx bx-text'></i>
                    <input type="text" name="titre" placeholder="Titre du forum" required maxlength="200">
                </div>
                <span class="modal-label">Description</span>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start;margin-top:.1rem;"></i>
                    <textarea name="description" placeholder="Description courte…" maxlength="500"></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class='bx bx-check'></i> Créer</button>
            </form>
        </div>
    </div>

    <!-- Modal modifier forum -->
    <div id="modal-modifier-forum" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier-forum">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier le forum</h2>
            <form method="POST" action="traitements/forum_update.php">
                <input type="hidden" name="id" id="edit-forum-id">
                <span class="modal-label">Titre *</span>
                <div class="champ-groupe">
                    <i class='bx bx-text'></i>
                    <input type="text" name="titre" id="edit-forum-titre" placeholder="Titre" required maxlength="200">
                </div>
                <span class="modal-label">Description</span>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start;margin-top:.1rem;"></i>
                    <textarea name="description" id="edit-forum-desc" placeholder="Description…" maxlength="500"></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class='bx bx-save'></i> Enregistrer</button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn =>
        btn.addEventListener('click', () => fermerModal(btn.dataset.modal))
    );
    window.addEventListener('click', e => {
        ['modal-creer-forum', 'modal-modifier-forum'].forEach(id => {
            const m = document.getElementById(id);
            if (m && e.target === m) fermerModal(id);
        });
    });

    const btnCreer = document.getElementById('btn-creer-forum');
    if (btnCreer) btnCreer.addEventListener('click', () => ouvrirModal('modal-creer-forum'));

    document.querySelectorAll('.btn-modifier-forum').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit-forum-id').value    = btn.dataset.id;
            document.getElementById('edit-forum-titre').value = btn.dataset.titre;
            document.getElementById('edit-forum-desc').value  = btn.dataset.description;
            ouvrirModal('modal-modifier-forum');
        });
    });
    </script>
</body>
</html>
