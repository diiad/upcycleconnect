<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$token = $_SESSION['token'] ?? null;

$rProjets = Http::get('http://localhost:8080/projets', [], $token);
$rUsers   = Http::get('http://localhost:8080/users',   [], $token);

$projets   = is_array($rProjets['data'] ?? null) ? $rProjets['data'] : [];
$all_users = is_array($rUsers['data']   ?? null) ? $rUsers['data']   : [];

$users_map = [];
foreach ($all_users as $u) {
    $users_map[$u['id_user']] = trim(($u['prenom'] ?? '') . ' ' . strtoupper($u['nom'] ?? ''));
}

// étapes + progression
$progressions = [];
$stats = ['en_cours' => 0, 'termine' => 0];
foreach ($projets as $p) {
    $rE    = Http::get('http://localhost:8080/projets/' . urlencode($p['id_projet']) . '/etapes', [], $token);
    $et    = is_array($rE['data'] ?? null) ? $rE['data'] : [];
    $total = count($et);
    $fait  = count(array_filter($et, fn($e) => !empty($e['est_fait'])));
    $progressions[$p['id_projet']] = ['total' => $total, 'fait' => $fait];
    if ($total > 0 && $fait === $total) $stats['termine']++;
    else $stats['en_cours']++;
}

// filtres
$filtre_statut = $_GET['statut'] ?? 'tous';
$filtre_user   = $_GET['user']   ?? '';

$projets_affiches = $projets;
if ($filtre_statut === 'termine') {
    $projets_affiches = array_values(array_filter($projets_affiches, function($p) use ($progressions) {
        $prog = $progressions[$p['id_projet']] ?? ['total' => 0, 'fait' => 0];
        return $prog['total'] > 0 && $prog['fait'] === $prog['total'];
    }));
} elseif ($filtre_statut === 'en_cours') {
    $projets_affiches = array_values(array_filter($projets_affiches, function($p) use ($progressions) {
        $prog = $progressions[$p['id_projet']] ?? ['total' => 0, 'fait' => 0];
        return !($prog['total'] > 0 && $prog['fait'] === $prog['total']);
    }));
}
if ($filtre_user !== '') {
    $projets_affiches = array_values(array_filter($projets_affiches, fn($p) => ($p['id_user'] ?? '') === $filtre_user));
}

usort($projets_affiches, fn($a, $b) =>
    strtotime($b['date_creation'] ?? '0') - strtotime($a['date_creation'] ?? '0')
);


// liste des pros distincts pour le filtre
$pros_distincts = [];
foreach ($projets as $p) {
    $uid = $p['id_user'] ?? '';
    if ($uid && !isset($pros_distincts[$uid])) {
        $pros_distincts[$uid] = $users_map[$uid] ?? $uid;
    }
}
asort($pros_distincts);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Projets Upcycling - Back-office</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php $succes = $_GET['succes'] ?? null; $erreur = $_GET['erreur'] ?? null; ?>
                <?php if ($succes === 'supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Projet supprimé.</div>
                <?php elseif ($erreur): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-folder-open' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Total projets</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= count($projets) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-loader-alt color-warning'></i>
                        <div class="stat-admin-contenu">
                            <h3>En cours</h3>
                            <span class="stat-valeur color-warning"><?= $stats['en_cours'] ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-check-circle color-success'></i>
                        <div class="stat-admin-contenu">
                            <h3>Terminés</h3>
                            <span class="stat-valeur color-success"><?= $stats['termine'] ?></span>
                        </div>
                    </div>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Projets d'upcycling</h2>
                        <div class="filtre-bar" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                            <select class="filtre-select" id="filtre-statut" onchange="appliquerFiltres()">
                                <option value="tous"     <?= $filtre_statut === 'tous'     ? 'selected' : '' ?>>Tous les statuts</option>
                                <option value="en_cours" <?= $filtre_statut === 'en_cours' ? 'selected' : '' ?>>En cours</option>
                                <option value="termine"  <?= $filtre_statut === 'termine'  ? 'selected' : '' ?>>Terminés</option>
                            </select>
                            <select class="filtre-select" id="filtre-user" onchange="appliquerFiltres()">
                                <option value="">Tous les professionnels</option>
                                <?php foreach ($pros_distincts as $uid => $nom): ?>
                                    <option value="<?= htmlspecialchars($uid) ?>" <?= $filtre_user === $uid ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($nom) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($projets_affiches)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucun projet pour ces filtres.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table" id="table-projets">
                            <thead>
                                <tr>
                                    <th>Progression</th>
                                    <th>Titre</th>
                                    <th>Professionnel</th>
                                    <th>Catégorie</th>
                                    <th>Créé le</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($projets_affiches as $p):
                                $pid     = $p['id_projet'] ?? '';
                                $prog    = $progressions[$pid] ?? ['total' => 0, 'fait' => 0];
                                $total   = $prog['total'];
                                $fait    = $prog['fait'];
                                $pct_a   = $total > 0 ? round($fait / $total * 100) : 0;
                                $termine = $total > 0 && $fait === $total;
                                $auteur  = $users_map[$p['id_user'] ?? ''] ?? '—';
                                $cree_le = !empty($p['date_creation']) ? date('d/m/Y', strtotime($p['date_creation'])) : '—';
                                $statut_calc = $termine ? 'termine' : 'en_cours';
                            ?>
                            <tr data-statut="<?= $statut_calc ?>"
                                data-user="<?= htmlspecialchars($p['id_user'] ?? '') ?>">
                                <td style="min-width:130px;">
                                    <?php if ($total === 0): ?>
                                        <span class="text-muted" style="font-size:0.82rem;">Aucune étape</span>
                                    <?php else: ?>
                                        <div style="display:flex; align-items:center; gap:0.5rem;">
                                            <div style="flex:1; background:#eee; border-radius:2rem; height:7px; overflow:hidden; min-width:60px;">
                                                <div style="width:<?= $pct_a ?>%; height:100%; background:<?= $termine ? '#4caf50' : '#ff9800' ?>; border-radius:2rem;"></div>
                                            </div>
                                            <span style="font-size:0.78rem; color:#666; white-space:nowrap;"><?= $fait ?>/<?= $total ?></span>
                                        </div>
                                        <?php if ($termine): ?>
                                            <span class="badge-statut valide" style="margin-top:3px; font-size:0.72rem;">Terminé</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($p['titre'] ?? '') ?></strong>
                                    <?php if (!empty($p['description'])): ?>
                                        <div class="text-muted" style="font-size:0.8rem; margin-top:2px;">
                                            <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 80, '…')) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($auteur) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($p['categorie'] ?? '—') ?></td>
                                <td class="text-muted truncate"><?= $cree_le ?></td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-delete btn-suppr-projet"
                                            data-id="<?= htmlspecialchars($p['id_projet'] ?? '') ?>"
                                            title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                    <form id="form-suppr-projet-<?= htmlspecialchars($p['id_projet'] ?? '') ?>"
                                          method="GET" action="traitements/projet_delete.php" style="display:none;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($p['id_projet'] ?? '') ?>">
                                    </form>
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

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    function appliquerFiltres() {
        const statut = document.getElementById('filtre-statut').value;
        const user   = document.getElementById('filtre-user').value;
        document.querySelectorAll('#table-projets tbody tr').forEach(tr => {
            const okStatut = statut === 'tous' || tr.dataset.statut === statut;
            const okUser   = user === '' || tr.dataset.user === user;
            tr.style.display = (okStatut && okUser) ? '' : 'none';
        });
    }

    document.querySelectorAll('.btn-suppr-projet').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm('Supprimer ce projet ? Cette action est irréversible.')) {
                document.getElementById('form-suppr-projet-' + btn.dataset.id).submit();
            }
        });
    });
    </script>
</body>
</html>
