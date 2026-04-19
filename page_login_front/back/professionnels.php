<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// Données API
$responsePros  = Http::get('http://localhost:8080/users',            [], $_SESSION['token'] ?? null);
$responseAbos  = Http::get('http://localhost:8080/abonnements',      [], $_SESSION['token'] ?? null);
$responseTypes = Http::get('http://localhost:8080/type-abonnements', [], $_SESSION['token'] ?? null);

$tous_users  = $responsePros['data']  ?? [];
$abonnements = $responseAbos['data']  ?? [];
$formules    = $responseTypes['data'] ?? [];
if (!is_array($tous_users))  $tous_users  = [];
if (!is_array($abonnements)) $abonnements = [];
if (!is_array($formules))    $formules    = [];

// Filtrer uniquement les pros
$pros = array_values(array_filter($tous_users, fn($u) => ($u['role'] ?? '') === 'pro'));
usort($pros, fn($a, $b) => strcasecmp($a['nom'] ?? '', $b['nom'] ?? ''));

// Index formules par id
$formules_map = [];
foreach ($formules as $f) {
    $formules_map[$f['id_type_abo']] = $f;
}

// Index abonnements par id_user_pro (dernier abonnement si plusieurs)
$abos_par_pro = [];
foreach ($abonnements as $a) {
    $uid = $a['id_user_pro'] ?? '';
    // Garder le plus récent (date_fin la plus grande)
    if (!isset($abos_par_pro[$uid]) ||
        strtotime($a['date_fin'] ?? '0') > strtotime($abos_par_pro[$uid]['date_fin'] ?? '0')) {
        $abos_par_pro[$uid] = $a;
    }
}

// Stats
$today         = time();
$nb_pros       = count($pros);
$nb_actifs     = 0;
$nb_expires    = 0;
$nb_sans_abo   = 0;
foreach ($pros as $p) {
    $uid = $p['id_user'] ?? '';
    $abo = $abos_par_pro[$uid] ?? null;
    if (!$abo) { $nb_sans_abo++; continue; }
    $fin = strtotime($abo['date_fin'] ?? '0');
    if ($fin >= $today) $nb_actifs++;
    else                $nb_expires++;
}

// Filtre
$filtre = $_GET['filtre'] ?? 'tous';
$pros_affiches = $pros;
if ($filtre === 'actif') {
    $pros_affiches = array_values(array_filter($pros, function($p) use ($abos_par_pro, $today) {
        $a = $abos_par_pro[$p['id_user'] ?? ''] ?? null;
        return $a && strtotime($a['date_fin'] ?? '0') >= $today;
    }));
} elseif ($filtre === 'expire') {
    $pros_affiches = array_values(array_filter($pros, function($p) use ($abos_par_pro, $today) {
        $a = $abos_par_pro[$p['id_user'] ?? ''] ?? null;
        return $a && strtotime($a['date_fin'] ?? '0') < $today;
    }));
} elseif ($filtre === 'sans') {
    $pros_affiches = array_values(array_filter($pros, fn($p) => !isset($abos_par_pro[$p['id_user'] ?? ''])));
}

// Helper statut abonnement
function statutAbo(?array $abo): array {
    if (!$abo) return ['classe' => 'inactif', 'label' => 'Sans abonnement'];
    $fin = strtotime($abo['date_fin'] ?? '0');
    $diff = (int)(($fin - time()) / 86400);
    if ($fin < time())  return ['classe' => 'inactif', 'label' => 'Expiré'];
    if ($diff <= 30)    return ['classe' => 'premium', 'label' => 'Expire bientôt'];
    return ['classe' => 'actif', 'label' => 'Actif'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Professionnels - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'abo_cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement créé avec succès.</div>
                <?php elseif ($succes === 'abo_modifie'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement mis à jour.</div>
                <?php elseif ($succes === 'abo_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement supprimé.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs obligatoires.</div>
                <?php endif; ?>


                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-briefcase-alt-2'></i>
                        <div class="stat-admin-contenu"><h3>Total pros</h3><span class="stat-valeur"><?= $nb_pros ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-badge-check' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Abonnés actifs</h3><span class="stat-valeur" style="color:#2e7d32"><?= $nb_actifs ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time' style="color:#e65100"></i>
                        <div class="stat-admin-contenu"><h3>Expirés</h3><span class="stat-valeur" style="color:#e65100"><?= $nb_expires ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-x-circle' style="color:#c62828"></i>
                        <div class="stat-admin-contenu"><h3>Sans abonnement</h3><span class="stat-valeur" style="color:#c62828"><?= $nb_sans_abo ?></span></div>
                    </div>
                </section>


                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Comptes professionnels</h2>
                        <select class="filtre-select" onchange="window.location.href='professionnels.php?filtre=' + this.value">
                            <option value="tous"   <?= $filtre === 'tous'   ? 'selected' : '' ?>>Tous les pros</option>
                            <option value="actif"  <?= $filtre === 'actif'  ? 'selected' : '' ?>>Abonnés actifs</option>
                            <option value="expire" <?= $filtre === 'expire' ? 'selected' : '' ?>>Expirés</option>
                            <option value="sans"   <?= $filtre === 'sans'   ? 'selected' : '' ?>>Sans abonnement</option>
                        </select>
                    </div>

                    <?php if (empty($pros_affiches)): ?>
                        <p style="color:#999; padding:1rem 0;">Aucun professionnel trouvé.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="table-pros">
                            <thead>
                                <tr>
                                    <th>Professionnel</th>
                                    <th>Abonnement</th>
                                    <th>Période</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pros_affiches as $p):
                                    $uid     = $p['id_user'] ?? '';
                                    $abo     = $abos_par_pro[$uid] ?? null;
                                    $formule = $abo ? ($formules_map[$abo['id_type_abo'] ?? ''] ?? null) : null;
                                    $statut  = statutAbo($abo);

                                    $date_debut_fmt = $abo ? date('d/m/Y', strtotime($abo['date_debut'] ?? '')) : null;
                                    $date_fin_fmt   = $abo ? date('d/m/Y', strtotime($abo['date_fin']   ?? '')) : null;

                                    $jours_restants = null;
                                    $cls_jours = 'ok';
                                    if ($abo) {
                                        $jours_restants = (int)(( strtotime($abo['date_fin'] ?? '0') - time() ) / 86400);
                                        if ($jours_restants < 0)  $cls_jours = 'expire';
                                        elseif ($jours_restants <= 30) $cls_jours = 'alerte';
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <span class="pro-nom"><?= htmlspecialchars(($p['prenom'] ?? '') . ' ' . strtoupper($p['nom'] ?? '')) ?></span>
                                        <span class="pro-email"><?= htmlspecialchars($p['email'] ?? '') ?></span>
                                    </td>
                                    <td>
                                        <?php if ($formule): ?>
                                            <span class="abo-formule"><?= htmlspecialchars($formule['libelle'] ?? '') ?></span>
                                            <div style="font-size:.78rem;color:#888;"><?= number_format((float)($formule['prix'] ?? 0), 2, ',', ' ') ?> €/mois</div>
                                        <?php else: ?>
                                            <span style="color:#bbb; font-style:italic;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($abo): ?>
                                            <div class="abo-dates">
                                                Du <?= $date_debut_fmt ?><br>au <?= $date_fin_fmt ?>
                                            </div>
                                            <?php if ($jours_restants !== null): ?>
                                                <span class="jours-restants <?= $cls_jours ?>">
                                                    <?php if ($jours_restants < 0): ?>
                                                        Expiré depuis <?= abs($jours_restants) ?> j
                                                    <?php else: ?>
                                                        <?= $jours_restants ?> j restants
                                                    <?php endif; ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span style="color:#bbb;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-statut <?= $statut['classe'] ?>"><?= $statut['label'] ?></span>
                                    </td>
                                    <td class="actions-cell">
                                        <?php if ($abo): ?>
                                            <button class="btn-action btn-action--edit btn-modifier-abo"
                                                data-id-abo="<?= htmlspecialchars($abo['id_abo'] ?? '') ?>"
                                                data-id-user="<?= htmlspecialchars($uid) ?>"
                                                data-nom="<?= htmlspecialchars(($p['prenom'] ?? '') . ' ' . strtoupper($p['nom'] ?? '')) ?>"
                                                data-type="<?= htmlspecialchars($abo['id_type_abo'] ?? '') ?>"
                                                data-debut="<?= htmlspecialchars(substr($abo['date_debut'] ?? '', 0, 10)) ?>"
                                                data-fin="<?= htmlspecialchars(substr($abo['date_fin'] ?? '', 0, 10)) ?>">
                                                <i class='bx bx-edit'></i> Modifier
                                            </button>
                                            <button class="btn-action btn-action--delete btn-supprimer-abo"
                                                data-id="<?= htmlspecialchars($abo['id_abo'] ?? '') ?>"
                                                data-nom="<?= htmlspecialchars(($p['prenom'] ?? '') . ' ' . strtoupper($p['nom'] ?? '')) ?>">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-action btn-action--assign btn-assigner-abo"
                                                data-id-user="<?= htmlspecialchars($uid) ?>"
                                                data-nom="<?= htmlspecialchars(($p['prenom'] ?? '') . ' ' . strtoupper($p['nom'] ?? '')) ?>">
                                                <i class='bx bx-plus-circle'></i> Abonner
                                            </button>
                                        <?php endif; ?>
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

    <!-- Assigner un abonnement -->
    <div id="modal-assigner" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-assigner">&times;</span>
            <h2><i class='bx bx-plus-circle'></i> Assigner un abonnement</h2>
            <div class="pro-cible"><i class='bx bx-user'></i> <span id="assigner-nom">—</span></div>
            <form method="POST" action="traitements/abo_create.php">
                <input type="hidden" name="id_user_pro" id="assigner-id-user">
                <span class="modal-label">Formule</span>
                <div class="champ-groupe">
                    <i class='bx bx-credit-card'></i>
                    <select name="id_type_abo" required>
                        <option value="">-- Choisir une formule --</option>
                        <?php foreach ($formules as $f): ?>
                            <option value="<?= htmlspecialchars($f['id_type_abo']) ?>">
                                <?= htmlspecialchars($f['libelle']) ?> — <?= number_format((float)($f['prix'] ?? 0), 2, ',', ' ') ?> €/mois
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span class="modal-label">Date de début</span>
                <div class="champ-groupe">
                    <i class='bx bx-calendar'></i>
                    <input type="date" name="date_debut" required value="<?= date('Y-m-d') ?>">
                </div>
                <span class="modal-label">Date de fin</span>
                <div class="champ-groupe">
                    <i class='bx bx-calendar-check'></i>
                    <input type="date" name="date_fin" required value="<?= date('Y-m-d', strtotime('+1 year')) ?>">
                </div>
                <button type="submit" class="btn-submit"><i class='bx bx-check'></i> Valider l'abonnement</button>
            </form>
        </div>
    </div>

    <!-- Modifier un abonnement -->
    <div id="modal-modifier" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier l'abonnement</h2>
            <div class="pro-cible"><i class='bx bx-user'></i> <span id="modifier-nom">—</span></div>
            <form method="POST" action="traitements/abo_update.php">
                <input type="hidden" name="id_abo"      id="modifier-id-abo">
                <input type="hidden" name="id_user_pro" id="modifier-id-user">
                <span class="modal-label">Formule</span>
                <div class="champ-groupe">
                    <i class='bx bx-credit-card'></i>
                    <select name="id_type_abo" id="modifier-type" required>
                        <?php foreach ($formules as $f): ?>
                            <option value="<?= htmlspecialchars($f['id_type_abo']) ?>">
                                <?= htmlspecialchars($f['libelle']) ?> — <?= number_format((float)($f['prix'] ?? 0), 2, ',', ' ') ?> €/mois
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span class="modal-label">Date de début</span>
                <div class="champ-groupe">
                    <i class='bx bx-calendar'></i>
                    <input type="date" name="date_debut" id="modifier-debut" required>
                </div>
                <span class="modal-label">Date de fin</span>
                <div class="champ-groupe">
                    <i class='bx bx-calendar-check'></i>
                    <input type="date" name="date_fin" id="modifier-fin" required>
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
        ['modal-assigner', 'modal-modifier'].forEach(id => {
            const m = document.getElementById(id);
            if (m && e.target === m) fermerModal(id);
        });
    });

    // Bouton Abonner
    document.querySelectorAll('.btn-assigner-abo').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('assigner-id-user').value = btn.dataset.idUser;
            document.getElementById('assigner-nom').textContent = btn.dataset.nom;
            ouvrirModal('modal-assigner');
        });
    });

    // Bouton Modifier
    document.querySelectorAll('.btn-modifier-abo').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('modifier-id-abo').value  = btn.dataset.idAbo;
            document.getElementById('modifier-id-user').value = btn.dataset.idUser;
            document.getElementById('modifier-nom').textContent = btn.dataset.nom;
            document.getElementById('modifier-type').value    = btn.dataset.type;
            document.getElementById('modifier-debut').value   = btn.dataset.debut;
            document.getElementById('modifier-fin').value     = btn.dataset.fin;
            ouvrirModal('modal-modifier');
        });
    });

    // Bouton Supprimer
    document.querySelectorAll('.btn-supprimer-abo').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm(`Supprimer l'abonnement de ${btn.dataset.nom} ?\nCette action est irréversible.`)) {
                window.location.href = 'traitements/abo_delete.php?id=' + encodeURIComponent(btn.dataset.id);
            }
        });
    });
    </script>
</body>
</html>
