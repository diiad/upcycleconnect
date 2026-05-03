<?php
session_start();
require_once 'session_salarie.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

$id_activite = trim($_GET['id'] ?? '');

if (empty($id_activite)) {
    header('Location: activites.php');
    exit;
}

// Récupérer l'activité
$rAct = Http::get('http://localhost:8080/activites/' . urlencode($id_activite), [], $token);
$activite = $rAct['data'] ?? null;

// Vérifier que l'activité appartient au salarié connecté
if (empty($activite) || ($activite['id_salarie'] ?? '') !== $id_user) {
    header('Location: activites.php?erreur=acces');
    exit;
}

// Récupérer les réservations de cette activité
$rRes = Http::get(
    'http://localhost:8080/activites/' . urlencode($id_activite) . '/reservations',
    [],
    $token
);
$reservations = is_array($rRes['data'] ?? null) ? $rRes['data'] : [];

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$nb     = count($reservations);
$ts     = strtotime($activite['date_activite'] ?? '');
$date_fmt = $ts ? date('d/m/Y à H\hi', $ts) : '—';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Inscrits — <?= htmlspecialchars($activite['titre'] ?? '') ?> - UpcycleConnect Salarié</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'desinscrit'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Participant désinscrit.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur API.</div>
                <?php endif; ?>

                <!-- En-tête activité -->
                <div class="carte" style="margin-bottom:1.5rem; padding:1.25rem 1.5rem;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:.75rem;">
                        <div>
                            <h2 style="margin:0 0 .3rem;"><?= htmlspecialchars($activite['titre'] ?? '') ?></h2>
                            <p class="text-muted" style="margin:0;">
                                <i class='bx bx-calendar'></i> <?= $date_fmt ?>
                                <?php if (!empty($activite['lieu'])): ?> &nbsp;·&nbsp; <i class='bx bx-map-pin'></i> <?= htmlspecialchars($activite['lieu']) ?><?php endif; ?>
                                <?php if (!empty($activite['capacite_max'])): ?> &nbsp;·&nbsp; <?= $activite['capacite_max'] ?> places max<?php endif; ?>
                            </p>
                        </div>
                        <a href="activites.php" class="bouton bouton--petit">
                            <i class='bx bx-arrow-back'></i> Retour aux activités
                        </a>
                    </div>
                </div>

                <!-- Liste inscrits -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Participants inscrits</h2>
                        <span class="section__badge"><?= $nb ?> inscrit<?= $nb > 1 ? 's' : '' ?></span>
                    </div>

                    <?php if (empty($reservations)): ?>
                        <div style="text-align:center; padding:3rem 1rem; color:#888;">
                            <i class='bx bx-user-x' style="font-size:3rem; display:block; margin-bottom:.75rem;"></i>
                            <strong>Aucune inscription</strong>
                            <p style="margin:.5rem 0 0; font-size:.9rem;">Personne n'est encore inscrit à cette activité.</p>
                        </div>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Participant</th>
                                    <th>Email</th>
                                    <th>Date d'inscription</th>
                                    <th>Statut paiement</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reservations as $r):
                                $statut  = $r['statut_paiement'] ?? 'en_attente';
                                $badges  = [
                                    'paye'      => ['actif',    'Payé'],
                                    'echoue'    => ['inactif',  'Échoué'],
                                    'en_attente'=> ['premium',  'En attente'],
                                ];
                                $badge   = $badges[$statut] ?? ['brouillon', ucfirst($statut)];
                                $date_r  = !empty($r['date_reservation'])
                                    ? date('d/m/Y à H\hi', strtotime($r['date_reservation']))
                                    : '—';
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars(($r['prenom'] ?? '') . ' ' . strtoupper($r['nom'] ?? '')) ?></strong>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($r['email'] ?? '') ?></td>
                                <td class="text-muted"><?= $date_r ?></td>
                                <td><span class="badge-statut <?= $badge[0] ?>"><?= $badge[1] ?></span></td>
                                <td>
                                    <form method="GET" action="traitements/reservation_delete.php"
                                          onsubmit="return confirm('Désinscrire <?= htmlspecialchars(addslashes(($r['prenom'] ?? '') . ' ' . ($r['nom'] ?? ''))) ?> de cette activité ?');">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($r['id_reservation'] ?? '') ?>">
                                        <input type="hidden" name="id_activite" value="<?= htmlspecialchars($id_activite) ?>">
                                        <button type="submit" class="bouton bouton--petit bouton--refus">
                                            <i class='bx bx-user-minus'></i> Désinscrire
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

            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
