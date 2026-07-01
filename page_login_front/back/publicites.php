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

$rPubs  = Http::get('http://localhost:8080/publicites', [], $_SESSION['token'] ?? null);
$pubs   = is_array($rPubs['data'] ?? null) ? $rPubs['data'] : [];

$rUsers = Http::get('http://localhost:8080/users', [], $_SESSION['token'] ?? null);
$users_map = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_map[$u['id_user']] = $u;
}

$filtre = $_GET['statut'] ?? 'tous';
$liste  = $filtre === 'tous' ? $pubs : array_values(array_filter($pubs, fn($p) => ($p['statut'] ?? '') === $filtre));

$count_att    = count(array_filter($pubs, fn($p) => ($p['statut'] ?? '') === 'en_attente'));
$count_active = count(array_filter($pubs, fn($p) => ($p['statut'] ?? '') === 'active'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Publicités - Admin UpcycleConnect</title>
    <style>
        .pub-table img { width: 160px; height: 50px; object-fit: cover; border-radius: .4rem; }
        .pub-link { font-size: .75rem; color: #1976d2; word-break: break-all; }
        .actions-pub { display: flex; gap: .4rem; flex-wrap: wrap; }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>
            <div class="admin-main">

                <?php if ($succes === 'validee'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Publicité validée.</div>
                <?php elseif ($succes === 'refusee'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Publicité refusée.</div>
                <?php elseif ($succes === 'supprimee'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Publicité supprimée.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API.</div>
                <?php endif; ?>

                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-broadcast' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu"><h3>Total</h3><span class="stat-valeur"><?= count($pubs) ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time' style="color:#e65100"></i>
                        <div class="stat-admin-contenu"><h3>En attente</h3><span class="stat-valeur" style="color:#e65100"><?= $count_att ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-check-circle' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Actives</h3><span class="stat-valeur" style="color:#2e7d32"><?= $count_active ?></span></div>
                    </div>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Gestion des publicités</h2>
                        <div class="filtre-bar">
                            <form method="GET" action="publicites.php" style="display:contents;">
                                <select name="statut" class="filtre-select" onchange="this.form.submit()">
                                    <option value="tous"       <?= $filtre === 'tous'       ? 'selected':'' ?>>Toutes</option>
                                    <option value="en_attente" <?= $filtre === 'en_attente' ? 'selected':'' ?>>En attente</option>
                                    <option value="validee"    <?= $filtre === 'validee'    ? 'selected':'' ?>>Validées</option>
                                    <option value="active"     <?= $filtre === 'active'     ? 'selected':'' ?>>Actives</option>
                                    <option value="refusee"    <?= $filtre === 'refusee'    ? 'selected':'' ?>>Refusées</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <?php if (empty($liste)): ?>
                        <p class="text-muted" style="padding:1rem 0;">Aucune publicité pour ce filtre.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="table-activites pub-table">
                            <thead>
                                <tr>
                                    <th>Bannière</th>
                                    <th>Pro</th>
                                    <th>Période souhaitée</th>
                                    <th>Prix fixé</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($liste as $p):
                                $statut = $p['statut'] ?? 'en_attente';
                                [$cls, $ico, $lbl] = match($statut) {
                                    'validee'    => ['actif',    'bx-check-circle', 'Validée'],
                                    'refusee'    => ['inactif',  'bx-x-circle',     'Refusée'],
                                    'active'     => ['dispo',    'bx-broadcast',    'Active'],
                                    default      => ['en-cours', 'bx-time',         'En attente'],
                                };
                                $pro      = $users_map[$p['id_user_pro'] ?? ''] ?? null;
                                $nom      = $pro ? htmlspecialchars(($pro['prenom'] ?? '') . ' ' . strtoupper($pro['nom'] ?? '')) : '—';
                                $dd       = $p['date_debut'] ?? '';
                                $df       = $p['date_fin']   ?? '';
                                $periode  = ($dd ? date('d/m/Y', strtotime($dd)) : '—') . ' → ' . ($df ? date('d/m/Y', strtotime($df)) : '—');
                                $prix_val = (float)($p['prix'] ?? 0);
                            ?>
                            <tr>
                                <td>
                                    <?php if (!empty($p['image_url'])): ?>
                                        <img src="../<?= htmlspecialchars($p['image_url']) ?>" alt="bannière">
                                    <?php else: ?>
                                        <span style="color:#ccc;"><i class='bx bx-image'></i></span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:.85rem;"><?= $nom ?></td>
                                <td style="font-size:.8rem;"><?= $periode ?></td>
                                <td style="font-size:.88rem; font-weight:700; color:var(--premiere-couleur);">
                                    <?= $prix_val > 0 ? number_format($prix_val, 2, ',', ' ') . ' €' : '—' ?>
                                </td>
                                <td><span class="badge-statut <?= $cls ?>"><i class='bx <?= $ico ?>'></i> <?= $lbl ?></span></td>
                                <td>
                                    <div class="actions-pub">
                                        <?php if ($statut === 'en_attente'): ?>
                                            <form method="POST" action="traitements/publicite_valider.php" style="display:flex;gap:.4rem;align-items:center;flex-wrap:wrap;">
                                                <input type="hidden" name="id_pub" value="<?= htmlspecialchars($p['id_pub'] ?? '') ?>">
                                                <input type="hidden" name="action" value="valider">
                                                <input type="number" name="prix" placeholder="Prix €" min="100" max="500" step="1" required
                                                       style="width:90px; padding:.35rem .5rem; border:1px solid #ccc; border-radius:.4rem; font-size:.8rem;">
                                                <button type="submit" class="btn-action btn-action--valider">
                                                    <i class='bx bx-check'></i> Valider
                                                </button>
                                            </form>
                                            <form method="POST" action="traitements/publicite_valider.php">
                                                <input type="hidden" name="id_pub" value="<?= htmlspecialchars($p['id_pub'] ?? '') ?>">
                                                <input type="hidden" name="action" value="refuser">
                                                <button type="submit" class="btn-action btn-action--delete">
                                                    <i class='bx bx-x'></i> Refuser
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="traitements/publicite_valider.php"
                                              onsubmit="return confirm('Supprimer cette publicité ?')">
                                            <input type="hidden" name="id_pub" value="<?= htmlspecialchars($p['id_pub'] ?? '') ?>">
                                            <input type="hidden" name="action" value="supprimer">
                                            <button type="submit" class="btn-action btn-action--delete">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </form>
                                    </div>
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
    <script src="../assets/js/main.js"></script>
</body>
</html>
