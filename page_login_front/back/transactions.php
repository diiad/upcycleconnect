<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$token = $_SESSION['token'] ?? null;

$rTransactions = Http::get('http://localhost:8080/transactions',      [], $token);
$rAbonnements  = Http::get('http://localhost:8080/abonnements',       [], $token);
$rTypes        = Http::get('http://localhost:8080/type-abonnements',  [], $token);
$rUsers        = Http::get('http://localhost:8080/users',             [], $token);
$rObjets       = Http::get('http://localhost:8080/objets',            [], $token);

$transactions  = is_array($rTransactions['data']) ? $rTransactions['data'] : [];
$abonnements   = is_array($rAbonnements['data'])  ? $rAbonnements['data']  : [];
$types_abo     = is_array($rTypes['data'])         ? $rTypes['data']        : [];
$users         = is_array($rUsers['data'])         ? $rUsers['data']        : [];
$objets        = is_array($rObjets['data'])         ? $rObjets['data']       : [];

$users_map  = array_column($users,  null, 'id_user');
$objets_map = array_column($objets, null, 'id_objet');
$types_map  = array_column($types_abo, null, 'id_type_abo');

// stats transac
$ca_total          = array_sum(array_column($transactions, 'montant'));
$commission_totale = array_sum(array_column($transactions, 'commission'));
$nb_transactions   = count($transactions);

// stats abos
$now = time();
$abos_actifs    = array_filter($abonnements, fn($a) => strtotime($a['date_fin'] ?? '0') >= $now);
$nb_abos_actifs = count($abos_actifs);
$revenus_abos   = 0;
foreach ($abos_actifs as $a) {
    $type = $types_map[$a['id_type_abo'] ?? ''] ?? null;
    if ($type) $revenus_abos += (float)($type['prix'] ?? 0);
}

$onglet = $_GET['onglet'] ?? 'transactions';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Transactions - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php $succes = $_GET['succes'] ?? null; $erreur = $_GET['erreur'] ?? null; ?>
                <?php if ($succes === 'supprime'):   ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Transaction supprimée.</div>
                <?php elseif ($erreur === 'api'):    ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Identifiant manquant.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-transfer-alt'></i>
                        <div class="stat-admin-contenu">
                            <h3>Transactions</h3>
                            <span class="stat-valeur"><?= $nb_transactions ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-euro color-succes'></i>
                        <div class="stat-admin-contenu">
                            <h3>CA total</h3>
                            <span class="stat-valeur color-succes"><?= number_format($ca_total, 2, ',', ' ') ?> €</span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-coin-stack color-warning'></i>
                        <div class="stat-admin-contenu">
                            <h3>Commissions</h3>
                            <span class="stat-valeur color-warning"><?= number_format($commission_totale, 2, ',', ' ') ?> €</span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-badge-check' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu">
                            <h3>Abonnés actifs</h3>
                            <span class="stat-valeur" style="color:var(--premiere-couleur)"><?= $nb_abos_actifs ?></span>
                        </div>
                    </div>
                </section>

                <!-- Onglets -->
                <div class="onglets">
                    <a href="transactions.php?onglet=transactions" class="onglet <?= $onglet === 'transactions' ? 'actif' : '' ?>">
                        <i class='bx bx-transfer-alt'></i> Transactions
                        <span class="badge-statut badge-mini <?= $onglet === 'transactions' ? 'actif' : 'brouillon' ?>"><?= $nb_transactions ?></span>
                    </a>
                    <a href="transactions.php?onglet=abonnements" class="onglet <?= $onglet === 'abonnements' ? 'actif' : '' ?>">
                        <i class='bx bx-credit-card'></i> Abonnements
                        <span class="badge-statut badge-mini <?= $onglet === 'abonnements' ? 'actif' : 'brouillon' ?>"><?= count($abonnements) ?></span>
                    </a>
                </div>

                <!-- transactions -->
                <?php if ($onglet === 'transactions'): ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Historique des transactions</h2>
                        <p class="text-sm text-muted">
                            Net plateforme : <strong class="color-succes"><?= number_format($commission_totale, 2, ',', ' ') ?> €</strong>
                        </p>
                    </div>

                    <?php if (empty($transactions)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucune transaction enregistrée.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="table-fin">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Objet vendu</th>
                                    <th>Acheteur</th>
                                    <th>Montant</th>
                                    <th>Commission</th>
                                    <th>Net vendeur</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($transactions as $t):
                                $objet    = $objets_map[$t['id_objet']   ?? ''] ?? null;
                                $acheteur = $users_map[$t['id_acheteur'] ?? ''] ?? null;
                                $montant  = (float)($t['montant']   ?? 0);
                                $comm     = (float)($t['commission'] ?? 0);
                                $net      = $montant - $comm;
                                $date_fmt = !empty($t['date_transaction'])
                                    ? date('d/m/Y à H\hi', strtotime($t['date_transaction']))
                                    : '—';
                            ?>
                            <tr>
                                <td class="text-muted truncate"><?= $date_fmt ?></td>
                                <td>
                                    <?php if ($objet): ?>
                                        <span class="objet-titre"><?= htmlspecialchars($objet['titre'] ?? '') ?></span>
                                        <span class="objet-type"><?= $objet['type_transaction'] === 'don' ? 'Don' : 'Vente' ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Objet supprimé</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($acheteur): ?>
                                        <span class="user-nom"><?= htmlspecialchars(($acheteur['prenom'] ?? '') . ' ' . strtoupper($acheteur['nom'] ?? '')) ?></span>
                                        <span class="user-email"><?= htmlspecialchars($acheteur['email'] ?? '') ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Utilisateur supprimé</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="montant-cell"><?= number_format($montant, 2, ',', ' ') ?> €</span></td>
                                <td><span class="commission-cell">- <?= number_format($comm, 2, ',', ' ') ?> €</span></td>
                                <td><span class="net-cell"><?= number_format($net, 2, ',', ' ') ?> €</span></td>
                                <td>
                                    <button class="btn-delete btn-suppr-transaction"
                                        data-id="<?= htmlspecialchars($t['id_transaction'] ?? '') ?>"
                                        title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                    <form id="form-suppr-<?= htmlspecialchars($t['id_transaction'] ?? '') ?>"
                                          method="GET" action="traitements/transaction_delete.php" style="display:none;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($t['id_transaction'] ?? '') ?>">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

                <!-- abonnements -->
                <?php else: ?>
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Abonnements en cours</h2>
                        <p class="text-sm text-muted">
                            Revenus mensuels estimés : <strong class="color-succes"><?= number_format($revenus_abos, 2, ',', ' ') ?> €/mois</strong>
                        </p>
                    </div>

                    <?php if (empty($abonnements)): ?>
                        <p class="vide-msg"><i class='bx bx-info-circle'></i> Aucun abonnement enregistré.</p>
                    <?php else: ?>
                    <div class="overflow-x">
                        <table class="table-fin">
                            <thead>
                                <tr>
                                    <th>Professionnel</th>
                                    <th>Formule</th>
                                    <th>Début</th>
                                    <th>Fin</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            // actifs d'abord, date desc
                            usort($abonnements, function($a, $b) use ($now) {
                                $finA = strtotime($a['date_fin'] ?? '0');
                                $finB = strtotime($b['date_fin'] ?? '0');
                                if (($finA >= $now) !== ($finB >= $now)) return ($finA >= $now) ? -1 : 1;
                                return $finB - $finA;
                            });
                            foreach ($abonnements as $a):
                                $pro   = $users_map[$a['id_user_pro'] ?? ''] ?? null;
                                $type  = $types_map[$a['id_type_abo'] ?? ''] ?? null;
                                $fin   = strtotime($a['date_fin']   ?? '0');
                                $debut = strtotime($a['date_debut'] ?? '0');
                                $actif = $fin >= $now;
                                $jours = (int)(($fin - $now) / 86400);
                                $cls   = $jours < 0 ? 'expire' : ($jours <= 30 ? 'alerte' : 'ok');
                            ?>
                            <tr>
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
                                        <span class="abo-formule"><?= htmlspecialchars($type['libelle'] ?? '') ?></span>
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
                                        <span class="jours-restants <?= $cls ?>"><?= $jours <= 30 ? $jours . ' j restants' : $jours . ' j' ?></span>
                                    <?php else: ?>
                                        <span class="badge-statut inactif">Expiré</span><br>
                                        <span class="jours-restants expire">il y a <?= abs($jours) ?> j</span>
                                    <?php endif; ?>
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

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    document.querySelectorAll('.btn-suppr-transaction').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm('Supprimer cette transaction ? Cette action est irréversible.')) {
                document.getElementById('form-suppr-' + btn.dataset.id).submit();
            }
        });
    });
    </script>
</body>
</html>
