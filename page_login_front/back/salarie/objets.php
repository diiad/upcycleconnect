<?php
session_start();
require_once 'session_salarie.php';

$token = $_SESSION['token'] ?? null;

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$rObj   = Http::get('http://localhost:8080/objets', [], $token);
$objets = is_array($rObj['data'] ?? null) ? $rObj['data'] : [];

$rUsers = Http::get('http://localhost:8080/users', [], $token);
$users  = is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [];
$users_map = [];
foreach ($users as $u) {
    $users_map[$u['id_user'] ?? ''] = $u;
}

$en_attente = array_values(array_filter($objets, fn($o) => ($o['statut_validation'] ?? '') === 'en_attente'));
usort($en_attente, fn($a, $b) => strcasecmp($a['titre'] ?? '', $b['titre'] ?? ''));

$nb_valides = count(array_filter($objets, fn($o) => str_starts_with($o['statut_validation'] ?? '', 'valid')));
$nb_rejetes = count(array_filter($objets, fn($o) => str_starts_with($o['statut_validation'] ?? '', 'refus') || str_starts_with($o['statut_validation'] ?? '', 'rejet')));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Validation annonces - UpcycleConnect Salarié</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'valide'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Annonce approuvée.</div>
                <?php elseif ($succes === 'rejete'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Annonce rejetée.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur de communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Données invalides.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time-five' style="color:#f57c00"></i>
                        <div class="stat-admin-contenu">
                            <h3>En attente</h3>
                            <span class="stat-valeur" style="color:#f57c00"><?= count($en_attente) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-check-circle' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Validées</h3><span class="stat-valeur" style="color:#2e7d32"><?= $nb_valides ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-x-circle' style="color:#c62828"></i>
                        <div class="stat-admin-contenu"><h3>Rejetées</h3><span class="stat-valeur" style="color:#c62828"><?= $nb_rejetes ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-box' style="color:#888"></i>
                        <div class="stat-admin-contenu"><h3>Total</h3><span class="stat-valeur"><?= count($objets) ?></span></div>
                    </div>
                </section>

                <!-- Annonces en attente -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Annonces en attente de validation</h2>
                        <span class="section__badge"><?= count($en_attente) ?> en attente</span>
                    </div>

                    <div class="liste-validations">
                        <?php if (empty($en_attente)): ?>
                            <div style="text-align:center; padding:3rem 1rem; color:#888;">
                                <i class='bx bx-check-shield' style="font-size:3rem; display:block; margin-bottom:.75rem; color:#2e7d32;"></i>
                                <strong>Tout est à jour !</strong>
                                <p style="margin:.5rem 0 0; font-size:.9rem;">Aucune annonce en attente de validation.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($en_attente as $o):
                                $deposant   = $users_map[$o['id_user'] ?? ''] ?? null;
                                $nom        = $deposant
                                    ? htmlspecialchars(($deposant['prenom'] ?? '') . ' ' . strtoupper(mb_substr($deposant['nom'] ?? '', 0, 1)) . '.')
                                    : 'Inconnu';
                                $role       = htmlspecialchars(ucfirst($deposant['role'] ?? ''));
                                $prix_label = ($o['prix'] ?? 0) > 0 ? htmlspecialchars((string)$o['prix']) . '€' : 'Don';
                                $type_label = htmlspecialchars(ucfirst($o['type_transaction'] ?? ''));
                            ?>
                                <div class="carte validation">
                                    <div class="validation__info">
                                        <h3>"<?= htmlspecialchars($o['titre'] ?? '') ?>"</h3>
                                        <p>
                                            Par <strong><?= $nom ?></strong> (<?= $role ?>)
                                            &nbsp;·&nbsp; <?= $type_label ?> &nbsp;·&nbsp; <?= $prix_label ?>
                                            <?php if (!empty($o['description'])): ?>
                                                <br><span style="color:#888; font-size:.85rem;">
                                                    <?= htmlspecialchars(mb_strimwidth($o['description'], 0, 120, '…')) ?>
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="validation__actions">
                                        <form method="POST" action="traitements/objet_valider.php"
                                              onsubmit="return confirm('Approuver cette annonce ?');">
                                            <input type="hidden" name="id_objet" value="<?= htmlspecialchars($o['id_objet'] ?? '') ?>">
                                            <input type="hidden" name="action" value="valider">
                                            <button type="submit" class="bouton bouton--validation">
                                                <i class='bx bx-check'></i> Approuver
                                            </button>
                                        </form>
                                        <form method="POST" action="traitements/objet_valider.php"
                                              onsubmit="return confirm('Rejeter cette annonce ?');">
                                            <input type="hidden" name="id_objet" value="<?= htmlspecialchars($o['id_objet'] ?? '') ?>">
                                            <input type="hidden" name="action" value="rejeter">
                                            <button type="submit" class="bouton bouton--refus">
                                                <i class='bx bx-x'></i> Rejeter
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
