<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}

require_once 'includes/utils.php';

$rTypes  = Http::get('http://localhost:8080/type-abonnements', [], $_SESSION['token'] ?? null);
$rActif  = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'] . '/abonnement-actif', [], $_SESSION['token'] ?? null);

$formules  = safe_data($rTypes);
$abo_actif = ($rActif['status'] ?? 0) === 200 ? ($rActif['data'] ?? null) : null;

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Abonnement - UpcycleConnect</title>
    <style>
        .formules-grille {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .formule-carte {
            background: #fff;
            border: 2px solid #e3e8ff;
            border-radius: 1rem;
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .formule-carte:hover { border-color: #1a237e; box-shadow: 0 4px 20px rgba(26,35,126,.1); }
        .formule-carte--actif { border-color: #2e7d32; background: #f1f8f2; }

        .formule-entete { display: flex; justify-content: space-between; align-items: flex-start; }
        .formule-nom { font-size: 1.1rem; font-weight: 700; color: #1a237e; }
        .badge-actif {
            background: #2e7d32; color: #fff;
            font-size: .7rem; font-weight: 700;
            padding: .25rem .6rem; border-radius: 2rem;
        }
        .formule-prix { font-size: 2rem; font-weight: 800; color: #1a237e; }
        .formule-prix span { font-size: .9rem; font-weight: 400; color: #888; }
        .formule-desc { font-size: .85rem; color: #555; line-height: 1.5; flex: 1; }
        .formule-btn {
            width: 100%;
            padding: .75rem;
            border: none;
            border-radius: .6rem;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s;
        }
        .formule-btn--principal { background: linear-gradient(135deg, #1565c0, #1a237e); color: #fff; }
        .formule-btn--principal:hover { opacity: .88; }
        .formule-btn--desactive { background: #e0e0e0; color: #999; cursor: not-allowed; }

        .abo-actuel {
            background: #f1f8f2;
            border: 1.5px solid #2e7d32;
            border-radius: .75rem;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .abo-actuel i { font-size: 2rem; color: #2e7d32; }
        .abo-actuel__info { flex: 1; }
        .abo-actuel__titre { font-weight: 700; color: #1b5e20; font-size: 1rem; }
        .abo-actuel__detail { font-size: .85rem; color: #555; margin-top: .2rem; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Nos formules d'abonnement</h1>
                <p>Accédez aux outils avancés pour optimiser votre activité de recyclage</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-crown'></i>
            </div>
        </div>

        <?php if ($succes === 'abo'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Abonnement activé avec succès !</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de l'activation de l'abonnement.</div>
        <?php endif; ?>

        <?php if ($abo_actif): ?>
            <div class="abo-actuel">
                <i class='bx bxs-badge-check'></i>
                <div class="abo-actuel__info">
                    <div class="abo-actuel__titre">Abonnement actif : <?= htmlspecialchars($abo_actif['libelle'] ?? '') ?></div>
                    <div class="abo-actuel__detail">
                        Valide jusqu'au <?= fmt_date($abo_actif['date_fin'] ?? '') ?>
                        &nbsp;·&nbsp; <?= number_format($abo_actif['prix'] ?? 0, 2, ',', '') ?> €/mois
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($formules)): ?>
            <p style="text-align:center; color:#888; margin:3rem 0;">Aucune formule disponible pour l'instant.</p>
        <?php else: ?>
            <div class="formules-grille">
                <?php foreach ($formules as $f): ?>
                    <?php $est_actif = ($abo_actif['id_type_abo'] ?? '') === $f['id_type_abo']; ?>
                    <div class="formule-carte <?= $est_actif ? 'formule-carte--actif' : '' ?>">
                        <div class="formule-entete">
                            <span class="formule-nom"><?= htmlspecialchars($f['libelle'] ?? '') ?></span>
                            <?php if ($est_actif): ?>
                                <span class="badge-actif">Actif</span>
                            <?php endif; ?>
                        </div>
                        <div class="formule-prix">
                            <?= number_format($f['prix'] ?? 0, 2, ',', '') ?> €
                            <span>/ mois</span>
                        </div>
                        <p class="formule-desc"><?= htmlspecialchars($f['description'] ?? '') ?></p>
                        <?php if ($est_actif): ?>
                            <button class="formule-btn formule-btn--desactive" disabled>Formule actuelle</button>
                        <?php else: ?>
                            <form method="POST" action="traitements/abonnement_stripe_checkout.php">
                                <input type="hidden" name="id_type_abo" value="<?= htmlspecialchars($f['id_type_abo']) ?>">
                                <input type="hidden" name="libelle"     value="<?= htmlspecialchars($f['libelle'] ?? '') ?>">
                                <input type="hidden" name="prix"        value="<?= htmlspecialchars($f['prix'] ?? 0) ?>">
                                <button type="submit" class="formule-btn formule-btn--principal">
                                    <i class='bx bx-lock-alt'></i> Payer via Stripe
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
</body>
</html>
