<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$responseObjets = Http::get('http://localhost:8080/objets', [], $_SESSION['token'] ?? null);
$objets_list = $responseObjets['data'] ?? [];
if (!is_array($objets_list)) $objets_list = [];

$responseUsers = Http::get('http://localhost:8080/users', [], $_SESSION['token'] ?? null);
$users_raw = $responseUsers['data'] ?? [];
if (!is_array($users_raw)) $users_raw = [];
$users_map = array_column($users_raw, null, 'id_user');

// stats
$count_total   = count($objets_list);
$count_attente = count(array_filter($objets_list, fn($o) => ($o['statut_validation'] ?? '') === 'en_attente'));
$count_valide  = count(array_filter($objets_list, fn($o) => in_array($o['statut_validation'] ?? '', ['valide', 'validé'])));
$count_refuse  = count(array_filter($objets_list, fn($o) => in_array($o['statut_validation'] ?? '', ['refuse', 'refusé', 'rejete'])));

// filtre
$filtre_statut = $_GET['statut'] ?? 'tous';
$filtre_type   = $_GET['type']   ?? 'tous';

$filtered = $objets_list;
if ($filtre_statut === 'en_attente') {
    $filtered = array_filter($filtered, fn($o) => ($o['statut_validation'] ?? '') === 'en_attente');
} elseif ($filtre_statut === 'valide') {
    $filtered = array_filter($filtered, fn($o) => in_array($o['statut_validation'] ?? '', ['valide', 'validé']));
} elseif ($filtre_statut === 'refuse') {
    $filtered = array_filter($filtered, fn($o) => in_array($o['statut_validation'] ?? '', ['refuse', 'refusé', 'rejete']));
}
if ($filtre_type !== 'tous') {
    $filtered = array_filter($filtered, fn($o) => ($o['type_transaction'] ?? '') === $filtre_type);
}

// badge statut
function badgeStatut(string $s): array {
    $s = strtolower($s);
    if ($s === 'en_attente')                        return ['classe' => 'premium',  'label' => 'En attente'];
    if (str_starts_with($s, 'valid'))               return ['classe' => 'actif',    'label' => 'Validé'];
    if (str_starts_with($s, 'refus') || str_starts_with($s, 'rejet')) return ['classe' => 'inactif', 'label' => 'Refusé'];
    return ['classe' => 'brouillon', 'label' => ucfirst($s)];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Annonces / Objets - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'suppression'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Objet supprimé avec succès.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Une erreur est survenue lors de la communication avec l'API.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-box'></i>
                        <div class="stat-admin-contenu"><h3>Total</h3><span class="stat-valeur"><?= $count_total ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time color-warning'></i>
                        <div class="stat-admin-contenu"><h3>En attente</h3><span class="stat-valeur color-warning"><?= $count_attente ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-check-circle color-succes'></i>
                        <div class="stat-admin-contenu"><h3>Validés</h3><span class="stat-valeur color-succes"><?= $count_valide ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-x-circle color-erreur'></i>
                        <div class="stat-admin-contenu"><h3>Refusés</h3><span class="stat-valeur color-erreur"><?= $count_refuse ?></span></div>
                    </div>
                </section>

                <!-- Liste -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Annonces & Objets</h2>
                        <div class="filtre-bar">
                            <select class="filtre-select" id="filtre-statut">
                                <option value="tous"       <?= $filtre_statut === 'tous'       ? 'selected' : '' ?>>Tous les statuts</option>
                                <option value="en_attente" <?= $filtre_statut === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="valide"     <?= $filtre_statut === 'valide'     ? 'selected' : '' ?>>Validés</option>
                                <option value="refuse"     <?= $filtre_statut === 'refuse'     ? 'selected' : '' ?>>Refusés</option>
                            </select>
                            <select class="filtre-select" id="filtre-type">
                                <option value="tous"  <?= $filtre_type === 'tous'  ? 'selected' : '' ?>>Tous les types</option>
                                <option value="don"   <?= $filtre_type === 'don'   ? 'selected' : '' ?>>Dons</option>
                                <option value="vente" <?= $filtre_type === 'vente' ? 'selected' : '' ?>>Ventes</option>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($filtered)): ?>
                        <p class="text-muted mt-md">Aucune annonce trouvée pour ces filtres.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="table-objets">
                            <thead>
                                <tr>
                                    <th>Objet</th>
                                    <th>Déposant</th>
                                    <th>Type</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filtered as $o):
                                    $id_objet   = $o['id_objet'] ?? '';
                                    $statut     = $o['statut_validation'] ?? 'en_attente';
                                    $type       = $o['type_transaction']  ?? 'don';
                                    $badge      = badgeStatut($statut);
                                    $deposant   = $users_map[$o['id_user'] ?? ''] ?? null;
                                    $nom_dep    = $deposant
                                        ? htmlspecialchars(($deposant['prenom'] ?? '') . ' ' . strtoupper($deposant['nom'] ?? ''))
                                        : '—';
                                    $role_dep   = htmlspecialchars(ucfirst($deposant['role'] ?? ''));
                                    $est_don    = $type === 'don';
                                    $prix_val   = $est_don ? null : number_format((float)($o['prix'] ?? 0), 2, ',', ' ');
                                    $est_valide = str_starts_with(strtolower($statut), 'valid');
                                    $est_refuse = str_starts_with(strtolower($statut), 'refus') || str_starts_with(strtolower($statut), 'rejet');
                                ?>
                                <tr>
                                    <td>
                                        <span class="objet-titre"><?= htmlspecialchars($o['titre'] ?? '—') ?></span>
                                        <span class="objet-desc"><?= htmlspecialchars(mb_substr($o['description'] ?? '', 0, 60)) ?><?= mb_strlen($o['description'] ?? '') > 60 ? '…' : '' ?></span>
                                    </td>
                                    <td>
                                        <?= $nom_dep ?>
                                        <?php if ($role_dep): ?>
                                            <br><small class="text-muted"><?= $role_dep ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-type <?= htmlspecialchars($type) ?>">
                                            <?= $est_don ? 'Don' : 'Vente' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($est_don): ?>
                                            <span class="prix-label don">Gratuit</span>
                                        <?php else: ?>
                                            <span class="prix-label"><?= $prix_val ?> €</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-statut <?= $badge['classe'] ?>"><?= $badge['label'] ?></span>
                                    </td>
                                    <td class="actions-cell">
                                        <button class="btn-action btn-action--detail btn-detail"
                                            data-id="<?= htmlspecialchars($id_objet) ?>"
                                            data-titre="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                            data-description="<?= htmlspecialchars($o['description'] ?? '') ?>"
                                            data-photo="<?= htmlspecialchars($o['photo_url'] ?? '') ?>"
                                            data-type="<?= htmlspecialchars($type) ?>"
                                            data-prix="<?= htmlspecialchars($o['prix'] ?? '0') ?>"
                                            data-statut="<?= htmlspecialchars($badge['label']) ?>"
                                            data-deposant="<?= htmlspecialchars($nom_dep) ?>"
                                            title="Voir le détail">
                                            <i class='bx bx-show'></i>
                                        </button>

                                        <?php if (!$est_valide): ?>
                                        <button class="btn-action btn-action--valider btn-valider"
                                            data-id="<?= htmlspecialchars($id_objet) ?>"
                                            title="Valider l'annonce">
                                            <i class='bx bx-check'></i>
                                        </button>
                                        <?php endif; ?>

                                        <?php if (!$est_refuse): ?>
                                        <button class="btn-action btn-action--rejeter btn-rejeter"
                                            data-id="<?= htmlspecialchars($id_objet) ?>"
                                            title="Rejeter l'annonce">
                                            <i class='bx bx-x'></i>
                                        </button>
                                        <?php endif; ?>

                                        <button class="btn-action btn-sponsoriser <?= ($o['sponsorise'] ?? 0) ? 'btn-action--sponsorise-off' : 'btn-action--sponsorise-on' ?>"
                                            data-id="<?= htmlspecialchars($id_objet) ?>"
                                            data-sponsorise="<?= ($o['sponsorise'] ?? 0) ?>"
                                            title="<?= ($o['sponsorise'] ?? 0) ? 'Retirer la mise en avant' : 'Mettre en avant' ?>">
                                            <i class='bx <?= ($o['sponsorise'] ?? 0) ? 'bx-star' : 'bxs-star' ?>'></i>
                                        </button>

                                        <button class="btn-action btn-action--delete btn-supprimer"
                                            data-id="<?= htmlspecialchars($id_objet) ?>"
                                            data-titre="<?= htmlspecialchars($o['titre'] ?? '') ?>"
                                            title="Supprimer définitivement">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </main>

    <!-- modal detail -->
    <div id="modal-detail" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-detail">&times;</span>
            <h2><i class='bx bx-info-circle'></i> Détail de l'annonce</h2>

            <div id="detail-photo-wrapper"></div>

            <div class="detail-ligne">
                <i class='bx bx-heading'></i>
                <strong>Titre</strong>
                <span id="detail-titre">—</span>
            </div>
            <div class="detail-ligne">
                <i class='bx bx-user'></i>
                <strong>Déposant</strong>
                <span id="detail-deposant">—</span>
            </div>
            <div class="detail-ligne">
                <i class='bx bx-transfer'></i>
                <strong>Type</strong>
                <span id="detail-type">—</span>
            </div>
            <div class="detail-ligne">
                <i class='bx bx-euro'></i>
                <strong>Prix</strong>
                <span id="detail-prix">—</span>
            </div>
            <div class="detail-ligne">
                <i class='bx bx-badge-check'></i>
                <strong>Statut</strong>
                <span id="detail-statut">—</span>
            </div>
            <div class="detail-ligne detail-ligne--col">
                <div class="flex-gap-sm">
                    <i class='bx bx-align-left'></i>
                    <strong>Description</strong>
                </div>
                <p id="detail-description" class="detail-description"></p>
            </div>

            <div class="flex-gap mt-md" id="detail-actions">
                <!-- btns valider/rejeter -->
            </div>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    // modales
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn => {
        btn.addEventListener('click', () => fermerModal(btn.dataset.modal));
    });
    window.addEventListener('click', e => {
        const m = document.getElementById('modal-detail');
        if (m && e.target === m) fermerModal('modal-detail');
    });

    // filtres
    function appliquerFiltres() {
        const statut = document.getElementById('filtre-statut').value;
        const type   = document.getElementById('filtre-type').value;
        const url    = new URL(window.location.href);
        url.searchParams.set('statut', statut);
        url.searchParams.set('type',   type);
        window.location.href = url.toString();
    }
    document.getElementById('filtre-statut').addEventListener('change', appliquerFiltres);
    document.getElementById('filtre-type').addEventListener('change', appliquerFiltres);

    // detail
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', () => {
            const d     = btn.dataset;
            const isDon = d.type === 'don';

            document.getElementById('detail-titre').textContent       = d.titre || '—';
            document.getElementById('detail-deposant').textContent    = d.deposant || '—';
            document.getElementById('detail-type').textContent        = isDon ? 'Don' : 'Vente';
            document.getElementById('detail-prix').textContent        = isDon
                ? 'Gratuit'
                : parseFloat(d.prix).toLocaleString('fr-FR', {minimumFractionDigits:2}) + ' €';
            document.getElementById('detail-statut').textContent      = d.statut || '—';
            document.getElementById('detail-description').textContent = d.description || '(Aucune description)';

            // photo
            const wrapper = document.getElementById('detail-photo-wrapper');
            if (d.photo && d.photo.trim()) {
                const src = d.photo.startsWith('http') ? d.photo : '../' + d.photo;
                wrapper.innerHTML = `<img src="${src}" class="detail-photo" alt="Photo" onerror="this.outerHTML='<div class=\\'detail-photo vide\\'><i class=\\'bx bx-image\\'></i></div>'">`;
            } else {
                wrapper.innerHTML = `<div class="detail-photo vide"><i class='bx bx-image'></i></div>`;
            }

            // actions modal
            const actionsDiv = document.getElementById('detail-actions');
            actionsDiv.innerHTML = '';
            const statutLow = d.statut.toLowerCase();
            if (!statutLow.includes('valid')) {
                actionsDiv.appendChild(creerBtnAction('btn-action--valider btn-valider-modal', 'bx-check', 'Valider', d.id));
            }
            if (!statutLow.includes('refus') && !statutLow.includes('rejet')) {
                actionsDiv.appendChild(creerBtnAction('btn-action--rejeter btn-rejeter-modal', 'bx-x', 'Rejeter', d.id));
            }

            ouvrirModal('modal-detail');
        });
    });

    function creerBtnAction(classes, icon, label, idObjet) {
        const b = document.createElement('button');
        b.className = 'btn-action ' + classes;
        b.innerHTML = `<i class='bx ${icon}'></i> ${label}`;
        b.dataset.id = idObjet;
        b.addEventListener('click', () => {
            envoyerValidation(b, idObjet, classes.includes('valider') ? 'valider' : 'rejeter', true);
        });
        return b;
    }

    // valider/rejeter
    async function envoyerValidation(btn, id_objet, action, dansMod = false) {
        if (!confirm(`Voulez-vous vraiment ${action} cette annonce ?`)) return;

        const original  = btn.innerHTML;
        btn.disabled    = true;
        btn.innerHTML   = `<i class='bx bx-loader-alt bx-spin'></i> En cours…`;

        try {
            const res  = await fetch('traitements/objet_validation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_objet, action })
            });
            const data = await res.json();

            if (data.success) {
                if (dansMod) fermerModal('modal-detail');
                afficherToast(data.message, action === 'valider' ? 'succes' : 'refus');
                setTimeout(() => location.reload(), 900);
            } else {
                afficherToast(data.message || 'Erreur inconnue.', 'erreur');
                btn.disabled  = false;
                btn.innerHTML = original;
            }
        } catch {
            afficherToast('Erreur réseau, veuillez réessayer.', 'erreur');
            btn.disabled  = false;
            btn.innerHTML = original;
        }
    }

    // Sponsoriser / désponsoriser
    document.querySelectorAll('.btn-sponsoriser').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id        = btn.dataset.id;
            const actuel    = parseInt(btn.dataset.sponsorise);
            const nouveau   = actuel ? 0 : 1;
            const label     = nouveau ? 'mettre en avant' : 'retirer la mise en avant';
            if (!confirm(`Voulez-vous vraiment ${label} cette annonce ?`)) return;
            btn.disabled = true;
            try {
                const res  = await fetch('traitements/objet_sponsoriser.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id_objet: id, sponsorise: nouveau })
                });
                const data = await res.json();
                if (data.success) {
                    afficherToast(data.message, 'succes');
                    setTimeout(() => location.reload(), 900);
                } else {
                    afficherToast(data.message || 'Erreur.', 'erreur');
                    btn.disabled = false;
                }
            } catch {
                afficherToast('Erreur réseau.', 'erreur');
                btn.disabled = false;
            }
        });
    });

    document.querySelectorAll('.btn-valider').forEach(btn => {
        btn.addEventListener('click', () => envoyerValidation(btn, btn.dataset.id, 'valider'));
    });
    document.querySelectorAll('.btn-rejeter').forEach(btn => {
        btn.addEventListener('click', () => envoyerValidation(btn, btn.dataset.id, 'rejeter'));
    });

    // Suppression
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm(`Supprimer définitivement "${btn.dataset.titre}" ?\nCette action est irréversible.`)) {
                window.location.href = 'traitements/objet_delete.php?id=' + encodeURIComponent(btn.dataset.id);
            }
        });
    });

    // toast
    function afficherToast(message, type) {
        const icons = { succes:'bx-check-circle', refus:'bx-block', erreur:'bx-error-circle' };
        const toast = document.createElement('div');
        toast.className = `toast toast--${type}`;
        toast.innerHTML = `<i class='bx ${icons[type] || icons.erreur}'></i> ${message}`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.transition = 'opacity .4s';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }
    </script>
</body>
</html>
