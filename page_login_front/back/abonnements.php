<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$token = $_SESSION['token'] ?? null;

$rAbonnements = Http::get('http://localhost:8080/abonnements',      [], $token);
$rTypes       = Http::get('http://localhost:8080/type-abonnements', [], $token);
$rUsers       = Http::get('http://localhost:8080/users',            [], $token);

$abonnements = is_array($rAbonnements['data']) ? $rAbonnements['data'] : [];
$types_abo   = is_array($rTypes['data'])       ? $rTypes['data']       : [];
$users       = is_array($rUsers['data'])        ? $rUsers['data']       : [];

$users_map = array_column($users, null, 'id_user');
$types_map = array_column($types_abo, null, 'id_type_abo');

$pros = array_filter($users, fn($u) => strtolower($u['role'] ?? '') === 'pro');

// Stats
$now          = time();
$nb_actifs    = count(array_filter($abonnements, fn($a) => strtotime($a['date_fin'] ?? '0') >= $now));
$nb_expires   = count($abonnements) - $nb_actifs;
$revenus_mois = 0;
foreach (array_filter($abonnements, fn($a) => strtotime($a['date_fin'] ?? '0') >= $now) as $a) {
    $type = $types_map[$a['id_type_abo'] ?? ''] ?? null;
    if ($type) $revenus_mois += (float)($type['prix'] ?? 0);
}

// Tri : actifs d'abord, puis par date de fin décroissante
usort($abonnements, function($a, $b) use ($now) {
    $fA = strtotime($a['date_fin'] ?? '0');
    $fB = strtotime($b['date_fin'] ?? '0');
    if (($fA >= $now) !== ($fB >= $now)) return ($fA >= $now) ? -1 : 1;
    return $fB - $fA;
});

$onglet = $_GET['onglet'] ?? 'abonnements';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Abonnements - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php $succes = $_GET['succes'] ?? null; $erreur = $_GET['erreur'] ?? null; ?>
                <?php if ($succes === 'cree'):             ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement créé avec succès.</div>
                <?php elseif ($succes === 'supprime'):     ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement supprimé.</div>
                <?php elseif ($succes === 'formule_creee'):?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Formule créée avec succès.</div>
                <?php elseif ($succes === 'formule_supprimee'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Formule supprimée.</div>
                <?php elseif ($erreur === 'api'):          ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API.</div>
                <?php elseif ($erreur === 'champs'):       ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Champs manquants.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-badge-check' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Abonnés actifs</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= $nb_actifs ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-x-circle color-erreur'></i>
                        <div class="stat-admin-contenu">
                            <h3>Expirés</h3>
                            <span class="stat-valeur color-erreur"><?= $nb_expires ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-euro color-succes'></i>
                        <div class="stat-admin-contenu">
                            <h3>Revenus/mois</h3>
                            <span class="stat-valeur color-succes"><?= number_format($revenus_mois, 2, ',', ' ') ?> €</span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-purchase-tag-alt color-warning'></i>
                        <div class="stat-admin-contenu">
                            <h3>Formules</h3>
                            <span class="stat-valeur color-warning"><?= count($types_abo) ?></span>
                        </div>
                    </div>
                </section>

                <!-- Onglets -->
                <div class="onglets">
                    <a href="abonnements.php?onglet=abonnements" class="onglet <?= $onglet === 'abonnements' ? 'actif' : '' ?>">
                        <i class='bx bx-badge-check'></i> Abonnements
                        <span class="badge-statut badge-mini <?= $onglet === 'abonnements' ? 'actif' : 'brouillon' ?>"><?= count($abonnements) ?></span>
                    </a>
                    <a href="abonnements.php?onglet=formules" class="onglet <?= $onglet === 'formules' ? 'actif' : '' ?>">
                        <i class='bx bx-purchase-tag-alt'></i> Formules
                        <span class="badge-statut badge-mini <?= $onglet === 'formules' ? 'actif' : 'brouillon' ?>"><?= count($types_abo) ?></span>
                    </a>
                    <a href="abonnements.php?onglet=nouveau" class="onglet <?= $onglet === 'nouveau' ? 'actif' : '' ?>">
                        <i class='bx bx-plus-circle'></i> Nouvel abonnement
                    </a>
                </div>

                <!-- abonnements -->
                <?php if ($onglet === 'abonnements'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Tous les abonnements</h2>
                        <div class="filtre-bar">
                            <select class="filtre-select" id="filtre-statut">
                                <option value="tous">Tous</option>
                                <option value="actif">Actifs</option>
                                <option value="expire">Expirés</option>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($abonnements)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucun abonnement enregistré.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table" id="table-abos">
                            <thead>
                                <tr>
                                    <th>Professionnel</th>
                                    <th>Formule</th>
                                    <th>Début</th>
                                    <th>Fin</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($abonnements as $a):
                                $pro   = $users_map[$a['id_user_pro'] ?? ''] ?? null;
                                $type  = $types_map[$a['id_type_abo'] ?? ''] ?? null;
                                $fin   = strtotime($a['date_fin']   ?? '0');
                                $debut = strtotime($a['date_debut'] ?? '0');
                                $actif = $fin >= $now;
                                $jours = (int)(($fin - $now) / 86400);
                                $cls   = $jours < 0 ? 'expire' : ($jours <= 30 ? 'alerte' : 'ok');
                            ?>
                            <tr data-statut="<?= $actif ? 'actif' : 'expire' ?>">
                                <td>
                                    <?php if ($pro): ?>
                                        <span class="user-nom"><?= htmlspecialchars(($pro['prenom'] ?? '') . ' ' . strtoupper($pro['nom'] ?? '')) ?></span>
                                        <span class="user-email"><?= htmlspecialchars($pro['email'] ?? '') ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Utilisateur supprimé</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($type): ?>
                                        <span class="abo-formule"><?= htmlspecialchars($type['nom'] ?? $type['libelle'] ?? '') ?></span>
                                        <span class="abo-prix"><?= number_format((float)($type['prix'] ?? 0), 2, ',', ' ') ?> €/mois</span>
                                    <?php else: ?>
                                        <span class="text-muted">Formule supprimée</span>
                                    <?php endif; ?>
                                </td>
                                <td class="abo-dates"><?= $debut ? date('d/m/Y', $debut) : '—' ?></td>
                                <td class="abo-dates"><?= $fin   ? date('d/m/Y', $fin)   : '—' ?></td>
                                <td>
                                    <?php if ($actif): ?>
                                        <span class="badge-statut actif">Actif</span><br>
                                        <span class="jours-restants <?= $cls ?>"><?= $jours >= 0 ? $jours . ' j restants' : 'expiré' ?></span>
                                    <?php else: ?>
                                        <span class="badge-statut inactif">Expiré</span><br>
                                        <span class="jours-restants expire">il y a <?= abs($jours) ?> j</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-delete btn-suppr-abo"
                                        data-id="<?= htmlspecialchars($a['id_abonnement'] ?? '') ?>"
                                        title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                    <form id="form-suppr-abo-<?= htmlspecialchars($a['id_abonnement'] ?? '') ?>"
                                          method="GET" action="traitements/abo_abonnements_delete.php" style="display:none;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($a['id_abonnement'] ?? '') ?>">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <!-- FORMULES ================== -->
                <?php elseif ($onglet === 'formules'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Formules d'abonnement</h2>
                    </div>

                    <!-- Formulaire ajout formule -->
                    <div class="carte mb-sm">
                        <h3 class="mb-sm"><i class='bx bx-plus-circle'></i> Nouvelle formule</h3>
                        <form method="POST" action="traitements/formule_abonnements_create.php" class="flex-wrap-end">
                            <div class="champ-groupe" style="flex:2; min-width:160px;">
                                <label>Nom de la formule</label>
                                <input type="text" name="nom" placeholder="Ex : Premium, Essentiel..." required>
                            </div>
                            <div class="champ-groupe" style="flex:1; min-width:120px;">
                                <label>Prix (€/mois)</label>
                                <input type="number" name="prix" step="0.01" min="0" placeholder="29.90" required>
                            </div>
                            <div class="champ-groupe" style="flex:3; min-width:200px;">
                                <label>Description</label>
                                <input type="text" name="description" placeholder="Description courte...">
                            </div>
                            <button type="submit" class="btn-submit">
                                <i class='bx bx-save'></i> Créer
                            </button>
                        </form>
                    </div>

                    <?php if (empty($types_abo)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucune formule créée.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Description</th>
                                    <th>Abonnés actifs</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($types_abo as $t):
                                $nb_abo_type = count(array_filter($abonnements, fn($a) =>
                                    ($a['id_type_abo'] ?? '') === ($t['id_type_abo'] ?? '')
                                    && strtotime($a['date_fin'] ?? '0') >= $now
                                ));
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($t['nom'] ?? $t['libelle'] ?? '') ?></strong></td>
                                <td><span class="prix-cell"><?= number_format((float)($t['prix'] ?? 0), 2, ',', ' ') ?> €/mois</span></td>
                                <td class="text-muted"><?= htmlspecialchars($t['description'] ?? '—') ?></td>
                                <td>
                                    <span class="badge-statut <?= $nb_abo_type > 0 ? 'actif' : 'brouillon' ?>">
                                        <?= $nb_abo_type ?> abonné<?= $nb_abo_type > 1 ? 's' : '' ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-delete btn-suppr-formule"
                                        data-id="<?= htmlspecialchars($t['id_type_abo'] ?? '') ?>"
                                        data-nb="<?= $nb_abo_type ?>"
                                        title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                    <form id="form-suppr-formule-<?= htmlspecialchars($t['id_type_abo'] ?? '') ?>"
                                          method="GET" action="traitements/formule_abonnements_delete.php" style="display:none;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($t['id_type_abo'] ?? '') ?>">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <!-- NOUVEL ABONNEMENT ================== -->
                <?php elseif ($onglet === 'nouveau'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Créer un abonnement</h2>
                    </div>

                    <div class="carte carte--form">
                        <form method="POST" action="traitements/abo_abonnements_create.php">
                            <div class="champ-groupe">
                                <label>Professionnel</label>
                                <select name="id_user_pro" required>
                                    <option value="">— Choisir un professionnel —</option>
                                    <?php foreach ($pros as $p): ?>
                                        <option value="<?= htmlspecialchars($p['id_user']) ?>">
                                            <?= htmlspecialchars(($p['prenom'] ?? '') . ' ' . strtoupper($p['nom'] ?? '') . ' — ' . ($p['email'] ?? '')) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="champ-groupe">
                                <label>Formule</label>
                                <select name="id_type_abo" id="sel-formule" required>
                                    <option value="">— Choisir une formule —</option>
                                    <?php foreach ($types_abo as $t): ?>
                                        <option value="<?= htmlspecialchars($t['id_type_abo'] ?? '') ?>"
                                                data-prix="<?= (float)($t['prix'] ?? 0) ?>">
                                            <?= htmlspecialchars(($t['nom'] ?? $t['libelle'] ?? '') . ' — ' . number_format((float)($t['prix'] ?? 0), 2, ',', ' ') . ' €/mois') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="champ-groupe">
                                <label>Date de début</label>
                                <input type="date" name="date_debut" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="champ-groupe">
                                <label>Date de fin</label>
                                <input type="date" name="date_fin" id="date-fin" required>
                            </div>
                            <button type="submit" class="btn-submit w-full mt-sm">
                                <i class='bx bx-badge-check'></i> Créer l'abonnement
                            </button>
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
    // Filtre statut (masque/affiche les lignes sans rechargement)
    document.getElementById('filtre-statut')?.addEventListener('change', function() {
        const val = this.value;
        document.querySelectorAll('#table-abos tbody tr').forEach(tr => {
            tr.style.display = (val === 'tous' || tr.dataset.statut === val) ? '' : 'none';
        });
    });

    // Supprimer abonnement
    document.querySelectorAll('.btn-suppr-abo').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm('Supprimer cet abonnement ?')) {
                document.getElementById('form-suppr-abo-' + btn.dataset.id).submit();
            }
        });
    });

    // Supprimer formule
    document.querySelectorAll('.btn-suppr-formule').forEach(btn => {
        btn.addEventListener('click', () => {
            const nb  = parseInt(btn.dataset.nb);
            const msg = nb > 0
                ? `Cette formule a ${nb} abonné(s) actif(s). Supprimer quand même ?`
                : 'Supprimer cette formule ?';
            if (confirm(msg)) {
                document.getElementById('form-suppr-formule-' + btn.dataset.id).submit();
            }
        });
    });

    // Date de fin auto (+1 mois) selon la formule sélectionnée
    document.getElementById('sel-formule')?.addEventListener('change', function() {
        const debutInput = document.querySelector('input[name="date_debut"]');
        const finInput   = document.getElementById('date-fin');
        if (debutInput?.value) {
            const d = new Date(debutInput.value);
            d.setMonth(d.getMonth() + 1);
            finInput.value = d.toISOString().split('T')[0];
        }
    });
    </script>
</body>
</html>
