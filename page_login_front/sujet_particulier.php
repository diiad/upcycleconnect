<?php
session_start();
require_once 'traitements/session_info.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

$id_sujet = trim($_GET['id'] ?? '');
$succes   = $_GET['succes'] ?? null;
$erreur   = $_GET['erreur'] ?? null;

if (empty($id_sujet)) {
    header('Location: forum_particulier.php');
    exit;
}

// Récupérer le sujet
$rSujet = Http::get('http://localhost:8080/sujets/' . urlencode($id_sujet), [], $token);
$sujet  = $rSujet['data'] ?? null;

if (empty($sujet)) {
    header('Location: forum_particulier.php?erreur=introuvable');
    exit;
}

// Récupérer les messages du sujet
$rMessages = Http::get('http://localhost:8080/sujets/' . urlencode($id_sujet) . '/messages', [], $token);
$messages  = is_array($rMessages['data'] ?? null) ? $rMessages['data'] : [];

// Récupérer les utilisateurs pour afficher les auteurs
$rUsers = Http::get('http://localhost:8080/users', [], $token);
$users  = is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [];
$users_map = [];
foreach ($users as $u) {
    $users_map[$u['id_user'] ?? ''] = $u;
}

$auteur_sujet = $users_map[$sujet['id_user'] ?? ''] ?? null;
$nom_auteur   = $auteur_sujet
    ? htmlspecialchars(($auteur_sujet['prenom'] ?? '') . ' ' . strtoupper($auteur_sujet['nom'] ?? ''))
    : 'Anonyme';

$id_forum = $sujet['id_forum'] ?? '';
$ts_sujet = strtotime($sujet['date_creation'] ?? '');
$date_sujet = $ts_sujet ? date('d/m/Y à H\hi', $ts_sujet) : '—';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title><?= htmlspecialchars($sujet['titre'] ?? 'Sujet') ?> - Forum UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <?php if ($succes === 'envoye'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Message envoyé !</div>
        <?php elseif ($succes === 'supprime'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Message supprimé.</div>
        <?php elseif ($succes === 'cree'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Sujet créé ! Soyez le premier à répondre.</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur, veuillez réessayer.</div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Le message ne peut pas être vide.</div>
        <?php endif; ?>

        <!-- Fil de navigation -->
        <div style="margin-bottom:1rem; font-size:.88rem; color:#888; display:flex; align-items:center; gap:.4rem; flex-wrap:wrap;">
            <a href="forum_particulier.php" style="color:var(--premiere-couleur); text-decoration:none;">
                <i class='bx bx-chat'></i> Forums
            </a>
            <i class='bx bx-chevron-right'></i>
            <a href="forum_particulier.php?forum=<?= urlencode($id_forum) ?>" style="color:var(--premiere-couleur); text-decoration:none;">
                Retour au forum
            </a>
            <i class='bx bx-chevron-right'></i>
            <span style="color:#555;"><?= htmlspecialchars(mb_strimwidth($sujet['titre'] ?? '', 0, 40, '…')) ?></span>
        </div>

        <!-- En-tête du sujet -->
        <div class="carte sujet-entete">
            <div>
                <h2 class="sujet-entete__titre"><?= htmlspecialchars($sujet['titre'] ?? '') ?></h2>
                <p class="sujet-entete__meta">
                    <i class='bx bx-user'></i> Ouvert par <strong><?= $nom_auteur ?></strong>
                    &nbsp;·&nbsp;
                    <i class='bx bx-calendar'></i> <?= $date_sujet ?>
                    &nbsp;·&nbsp;
                    <i class='bx bx-message'></i> <?= count($messages) ?> message<?= count($messages) > 1 ? 's' : '' ?>
                </p>
            </div>
        </div>

        <!-- Messages -->
        <div class="forum-messages">
            <?php if (empty($messages)): ?>
                <div class="message-vide">
                    <i class='bx bx-message-rounded-dots'></i>
                    <p>Aucune réponse pour l'instant. Lancez la discussion !</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $auteur   = $users_map[$msg['id_user'] ?? ''] ?? null;
                    $nom_msg  = $auteur
                        ? htmlspecialchars(($auteur['prenom'] ?? '') . ' ' . strtoupper($auteur['nom'] ?? ''))
                        : 'Anonyme';
                    $initiale = $auteur ? strtoupper(mb_substr($auteur['prenom'] ?? 'A', 0, 1)) : '?';
                    $ts_msg   = strtotime($msg['date_post'] ?? '');
                    $date_msg = $ts_msg ? date('d/m/Y à H\hi', $ts_msg) : '—';
                    $est_moi  = ($msg['id_user'] ?? '') === $id_user;
                ?>
                <div class="message <?= $est_moi ? 'message--moi' : '' ?>">
                    <div class="message__avatar" title="<?= $nom_msg ?>">
                        <?= $initiale ?>
                    </div>
                    <div class="message__bulle">
                        <div class="message__entete">
                            <span class="message__auteur">
                                <?= $nom_msg ?>
                                <?php if ($est_moi): ?><span class="badge-moi">moi</span><?php endif; ?>
                            </span>
                            <span class="message__date"><?= $date_msg ?></span>
                        </div>
                        <div class="message__contenu">
                            <?= nl2br(htmlspecialchars($msg['contenu'] ?? '')) ?>
                        </div>
                        <?php if ($est_moi): ?>
                        <div class="message__actions">
                            <form method="GET" action="traitements/message_delete.php"
                                  onsubmit="return confirm('Supprimer ce message ?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($msg['id_message'] ?? '') ?>">
                                <input type="hidden" name="id_sujet" value="<?= htmlspecialchars($id_sujet) ?>">
                                <button type="submit" class="btn-msg-suppr">
                                    <i class='bx bx-trash'></i> Supprimer
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Formulaire répondre -->
        <div class="carte forum-repondre" id="repondre">
            <h3 style="margin:0 0 .75rem; font-size:1rem;">
                <i class='bx bx-reply' style="color:var(--premiere-couleur);"></i> Répondre
            </h3>
            <form method="POST" action="traitements/message_create.php">
                <input type="hidden" name="id_sujet" value="<?= htmlspecialchars($id_sujet) ?>">
                <textarea name="contenu" rows="4"
                    placeholder="Écrivez votre message…"
                    class="textarea-forum" required maxlength="2000"></textarea>
                <div style="display:flex; justify-content:flex-end; margin-top:.75rem;">
                    <button type="submit" class="bouton bouton--principal">
                        <i class='bx bx-send'></i> Envoyer
                    </button>
                </div>
            </form>
        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>

<style>
/* ── Sujet entête ── */
.sujet-entete {
    margin-bottom: 1.5rem;
    padding: 1.25rem 1.5rem;
}
.sujet-entete__titre {
    font-size: 1.3rem;
    font-weight: 800;
    color: var(--texte-sombre, #222);
    margin: 0 0 .4rem;
}
.sujet-entete__meta {
    font-size: .83rem;
    color: #999;
    margin: 0;
    display: flex;
    align-items: center;
    gap: .3rem;
    flex-wrap: wrap;
}
.sujet-entete__meta i { font-size: 1rem; }

/* ── Messages ── */
.forum-messages {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 2rem;
}
.message-vide {
    text-align: center;
    padding: 2.5rem 1rem;
    color: #bbb;
}
.message-vide i { font-size: 2.5rem; display: block; margin-bottom: .5rem; }
.message-vide p { margin: 0; font-size: .9rem; }

.message {
    display: flex;
    gap: .9rem;
    align-items: flex-start;
}
.message--moi {
    flex-direction: row-reverse;
}

.message__avatar {
    width: 2.4rem;
    height: 2.4rem;
    border-radius: 50%;
    background: var(--premiere-couleur-claire, #e8f5e9);
    color: var(--premiere-couleur-foncee, #2e7d32);
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.message--moi .message__avatar {
    background: var(--premiere-couleur, #4caf50);
    color: #fff;
}

.message__bulle {
    max-width: 75%;
    background: var(--fond-clair, #f9f9f9);
    border: 1px solid var(--couleur-bordure, #e0e0e0);
    border-radius: 0 .9rem .9rem .9rem;
    padding: .75rem 1rem;
    position: relative;
}
.message--moi .message__bulle {
    border-radius: .9rem 0 .9rem .9rem;
    background: var(--premiere-couleur-claire, #e8f5e9);
    border-color: var(--premiere-couleur, #4caf50);
}

.message__entete {
    display: flex;
    align-items: baseline;
    gap: .6rem;
    margin-bottom: .4rem;
    flex-wrap: wrap;
}
.message__auteur {
    font-weight: 700;
    font-size: .85rem;
    color: var(--texte-sombre, #333);
    display: flex;
    align-items: center;
    gap: .35rem;
}
.message__date {
    font-size: .75rem;
    color: #bbb;
}
.message__contenu {
    font-size: .92rem;
    color: var(--texte-sombre, #333);
    line-height: 1.55;
    white-space: pre-wrap;
    word-break: break-word;
}
.message__actions {
    margin-top: .5rem;
    display: flex;
    justify-content: flex-end;
}
.btn-msg-suppr {
    background: none;
    border: none;
    color: #e53935;
    font-size: .75rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: .25rem;
    padding: .2rem .4rem;
    border-radius: .3rem;
    transition: background .2s;
}
.btn-msg-suppr:hover { background: #fdecea; }

/* ── Formulaire répondre ── */
.forum-repondre {
    padding: 1.25rem 1.5rem;
}
.textarea-forum {
    width: 100%;
    border: 1.5px solid var(--couleur-bordure, #ddd);
    border-radius: .6rem;
    padding: .75rem 1rem;
    font-size: .95rem;
    font-family: inherit;
    color: var(--texte-sombre, #333);
    resize: vertical;
    background: var(--fond-clair, #fafafa);
    transition: border-color .2s;
    box-sizing: border-box;
}
.textarea-forum:focus {
    outline: none;
    border-color: var(--premiere-couleur, #4caf50);
    background: #fff;
}

/* ── Badge moi ── */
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

@media screen and (max-width: 600px) {
    .message__bulle { max-width: 90%; }
}
</style>

    <script src="assets/js/accueil.js"></script>
    <script>
    // Scroll auto vers le bas des messages après envoi
    <?php if ($succes === 'envoye'): ?>
    document.addEventListener('DOMContentLoaded', () => {
        const repondre = document.getElementById('repondre');
        if (repondre) repondre.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    <?php endif; ?>
    </script>
</body>
</html>
