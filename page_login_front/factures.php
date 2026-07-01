<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$token = $_SESSION['token'] ?? null;

$rFactures = Http::get('http://localhost:8080/factures', [], $token);
$factures  = is_array($rFactures['data'] ?? null) ? $rFactures['data'] : [];

$total_paye = 0.0;
foreach ($factures as $f) {
    $total_paye += (float)($f['montant_ttc'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mes factures - UpcycleConnect</title>
    <style>
        .factures-resume {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .factures-resume .carte {
            text-align: center; padding: 1.25rem;
        }
        .factures-resume .carte .montant {
            font-size: 1.5rem; font-weight: 800;
            color: var(--premiere-couleur); margin: 0.5rem 0 0;
        }
        .factures-resume .carte .label { color: #888; font-size: 0.85rem; margin: 0; }
        .facture-card {
            background: white; border-radius: 1rem;
            border: 1px solid var(--couleur-bordure); margin-bottom: 1rem;
            overflow: hidden; transition: transform 0.2s;
        }
        .facture-card:hover { transform: translateY(-2px); }
        .facture-header {
            padding: 0.9rem 1.5rem;
            background: var(--premiere-couleur-claire);
            border-bottom: 1px solid var(--couleur-bordure);
            display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: 0.5rem;
        }
        .facture-numero { font-weight: 700; color: var(--premiere-couleur-foncee); }
        .facture-date { font-size: 0.85rem; color: #666; }
        .facture-body {
            padding: 1rem 1.5rem;
            display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: 1rem;
        }
        .facture-objet { flex: 1; }
        .facture-objet p { margin: 0.25rem 0 0; color: #666; font-size: 0.85rem; }
        .facture-montant { font-size: 1.2rem; font-weight: 700; color: var(--premiere-couleur); }
        .facture-statut {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.3rem 0.8rem; border-radius: 2rem;
            font-size: 0.75rem; font-weight: 600;
        }
        .facture-statut.payee   { background: #e8f5e9; color: #2e7d32; }
        .facture-statut.impayee { background: #fdecea; color: #c62828; }
        .facture-statut.attente { background: #fff3e0; color: #e65100; }
        .facture-actions { display: flex; gap: 0.5rem; }
        .btn-facture {
            background: none; border: 1px solid var(--couleur-bordure);
            padding: 0.4rem 0.8rem; border-radius: 0.5rem;
            cursor: pointer; font-size: 0.8rem; transition: all 0.2s;
        }
        .btn-facture:hover { background: var(--premiere-couleur-claire); border-color: var(--premiere-couleur); }
        .btn-payer { background: var(--premiere-couleur); color: white; border: none; }
        .btn-payer:hover { background: var(--premiere-couleur-foncee); }
        .filtre-bar { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .filtre-bar .bouton { padding: 0.45rem 1rem; font-size: 0.85rem; cursor: pointer; }
        .filtre-bar .bouton.actif-filtre {
            background: var(--premiere-couleur); color: white; border-color: var(--premiere-couleur);
        }
        .factures-vide { text-align: center; padding: 3rem 1rem; color: #aaa; }
        .factures-vide i { font-size: 3rem; display: block; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre"><?= __('facture_titre') ?></h1>
                <p><?= __('facture_sous_titre') ?></p>
            </div>
            <i class='bx bx-receipt' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <?php if (!empty($factures)): ?>
        <div class="factures-resume">
            <div class="carte">
                <p class="label"><i class='bx bx-file'></i> <?= __('facture_total') ?></p>
                <p class="montant"><?= count($factures) ?></p>
            </div>
            <div class="carte">
                <p class="label"><i class='bx bx-check-circle'></i> <?= __('facture_paye') ?></p>
                <p class="montant"><?= number_format($total_paye, 2, ',', ' ') ?> €</p>
            </div>
        </div>

        <div class="filtre-bar">
            <button class="bouton bouton--secondaire actif-filtre" data-filtre="toutes"><?= __('facture_toutes') ?></button>
            <button class="bouton bouton--secondaire" data-filtre="payee"><?= __('facture_payees') ?></button>
            <button class="bouton bouton--secondaire" data-filtre="impayee"><?= __('facture_impayees') ?></button>
        </div>

        <div class="accueil__section">
            <?php foreach ($factures as $f):
                $ts          = strtotime($f['date_emission'] ?? '');
                $date_fmt    = $ts ? date('d/m/Y', $ts) : '—';
                $numero      = strtoupper(substr($f['id_facture'] ?? '—', 0, 8));
                $libelle     = $f['libelle'] ?? 'Facture';
                $montant_fmt = number_format((float)($f['montant_ttc'] ?? 0), 2, ',', ' ');
                $is_abo      = !empty($f['id_abonnement']);
                $is_promo    = !$is_abo && str_starts_with($f['libelle'] ?? '', 'Promotion');
                $type_icon   = $is_abo ? 'bx-crown' : ($is_promo ? 'bx-rocket' : 'bx-package');
                $type_label  = $is_abo ? 'Abonnement' : ($is_promo ? 'Promotion' : 'Achat objet');
            ?>
            <div class="facture-card" data-statut="payee">
                <div class="facture-header">
                    <span class="facture-numero">
                        <i class='bx <?= $type_icon ?>'></i>
                        #<?= htmlspecialchars($numero) ?>
                        <span style="font-size:.75rem;font-weight:400;color:#7986cb;margin-left:.4rem;"><?= $type_label ?></span>
                    </span>
                    <span class="facture-date"><?= $date_fmt ?></span>
                </div>
                <div class="facture-body">
                    <div class="facture-objet">
                        <strong><?= htmlspecialchars($libelle) ?></strong>
                    </div>
                    <div class="facture-montant"><?= $montant_fmt ?> €</div>
                    <span class="facture-statut payee"><i class='bx bx-check-circle'></i> <?= __('facture_statut_payee') ?></span>
                    <div class="facture-actions">
                        <a href="traitements/pdf_facture.php?id=<?= htmlspecialchars($f['id_facture'] ?? '') ?>"
                           class="btn-facture"
                           target="_blank"
                           title="Télécharger la facture PDF">
                            <i class='bx bx-download'></i> <?= __('facture_pdf') ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>
            <div class="factures-vide">
                <i class='bx bx-receipt'></i>
                <p><strong><?= __('facture_vide') ?></strong></p>
                <p style="font-size:0.9rem;"><?= __('facture_vide_sous') ?></p>
            </div>
        <?php endif; ?>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
    <script>
        const filtres  = document.querySelectorAll('[data-filtre]');
        const factures = document.querySelectorAll('.facture-card');

        filtres.forEach(btn => {
            btn.addEventListener('click', () => {
                filtres.forEach(f => f.classList.remove('actif-filtre'));
                btn.classList.add('actif-filtre');
                const val = btn.dataset.filtre;
                factures.forEach(card => {
                    card.style.display = (val === 'toutes' || card.dataset.statut === val) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
