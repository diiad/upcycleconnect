<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$id_depot = $_GET['id_depot'] ?? '';
$id_objet = $_GET['id_objet'] ?? '';
$id_box   = $_GET['id_box']   ?? '';
$code     = $_GET['code']     ?? '';
$titre    = $_GET['titre']    ?? 'Objet';
$prix     = (float)($_GET['prix'] ?? 0);

// si param en moins, retour
if (!$id_depot || !$code) {
    header('Location: accueil_professionnel.php');
    exit;
}

$rQuota  = Http::get('http://localhost:8080/users/' . $_SESSION['id_user'] . '/quota-restant', [], $_SESSION['token'] ?? null);
$quota   = $rQuota['data'] ?? null;
$bloque  = $quota !== null && ($quota['quota'] ?? -1) !== -1 && ($quota['restant'] ?? 1) <= 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Paiement - UpcycleConnect</title>
    <style>
        .paiement-carte {
            max-width: 480px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(0,0,0,.10);
            overflow: hidden;
        }
        .paiement-entete {
            background: linear-gradient(135deg, #1a237e, #283593);
            color: #fff;
            padding: 1.5rem 1.75rem;
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .paiement-entete i { font-size: 1.6rem; }
        .paiement-entete h2 { margin: 0; font-size: 1.1rem; font-weight: 700; }
        .paiement-entete p  { margin: .2rem 0 0; font-size: .8rem; opacity: .75; }

        .paiement-corps { padding: 1.75rem; }

        .paiement-objet {
            background: #f8f9ff;
            border: 1px solid #e3e8ff;
            border-radius: .75rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .5rem;
        }
        .paiement-objet__nom { font-weight: 600; color: #333; font-size: .95rem; }
        .paiement-objet__prix { font-size: 1.3rem; font-weight: 700; color: #1a237e; white-space: nowrap; }

        .paiement-simulation-notice {
            display: flex;
            align-items: center;
            gap: .5rem;
            background: #fff8e1;
            border: 1px solid #ffe082;
            border-radius: .5rem;
            padding: .6rem .9rem;
            font-size: .8rem;
            color: #7a5500;
            margin-bottom: 1.5rem;
        }

        .champ-paiement { margin-bottom: 1rem; }
        .champ-paiement label { display: block; font-size: .8rem; font-weight: 600; color: #555; margin-bottom: .35rem; }
        .champ-paiement input {
            width: 100%;
            padding: .7rem .9rem;
            border: 1.5px solid #d0d7ff;
            border-radius: .55rem;
            font-size: .9rem;
            transition: border-color .2s;
            background: #fdfdff;
        }
        .champ-paiement input:focus { outline: none; border-color: #1a237e; }

        .champs-ligne { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }

        .paiement-btn {
            width: 100%;
            padding: .9rem;
            background: linear-gradient(135deg, #1565c0, #1a237e);
            color: #fff;
            border: none;
            border-radius: .65rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-top: 1.25rem;
            transition: opacity .2s;
        }
        .paiement-btn:hover { opacity: .9; }

        .paiement-securite {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            margin-top: .75rem;
            font-size: .75rem;
            color: #999;
        }

        .lien-retour {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #666;
            font-size: .85rem;
            text-decoration: none;
        }
        .lien-retour:hover { color: #1a237e; }

        .quota-info {
            display: flex;
            align-items: center;
            gap: .5rem;
            background: #f3f4ff;
            border: 1px solid #c5cae9;
            border-radius: .5rem;
            padding: .6rem .9rem;
            font-size: .82rem;
            color: #3949ab;
            margin-bottom: 1rem;
        }
        .quota-bloque {
            background: #fff3f3;
            border: 1.5px solid #ef9a9a;
            border-radius: .75rem;
            padding: 1.5rem;
            text-align: center;
            color: #b71c1c;
        }
        .quota-bloque i { font-size: 2.5rem; display: block; margin-bottom: .75rem; }
        .quota-bloque h3 { margin: 0 0 .5rem; font-size: 1.05rem; }
        .quota-bloque p  { margin: 0 0 1rem; font-size: .85rem; color: #555; }
        .btn-upgrade {
            display: inline-block;
            padding: .65rem 1.25rem;
            background: linear-gradient(135deg, #1565c0, #1a237e);
            color: #fff;
            border-radius: .55rem;
            font-weight: 700;
            font-size: .9rem;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Finaliser la récupération</h1>
                <p>Paiement sécurisé via Stripe pour récupérer l'objet en conteneur</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-credit-card'></i>
            </div>
        </div>

        <div class="paiement-carte">
            <div class="paiement-entete">
                <i class='bx bx-lock-alt'></i>
                <div>
                    <h2>Paiement sécurisé</h2>
                    <p>Powered by Stripe — mode test</p>
                </div>
            </div>

            <div class="paiement-corps">

                <div class="paiement-objet">
                    <span class="paiement-objet__nom">
                        <i class='bx bx-package'></i>
                        <?= htmlspecialchars($titre) ?>
                    </span>
                    <span class="paiement-objet__prix"><?= number_format($prix, 2, ',', '') ?> €</span>
                </div>

                <?php if ($quota && ($quota['quota'] ?? 1) !== -1): ?>
                <div class="quota-info">
                    <i class='bx bx-purchase-tag'></i>
                    Achats ce mois-ci : <strong><?= $quota['utilise'] ?> / <?= $quota['quota'] ?></strong>
                    &nbsp;·&nbsp; <?= max(0, $quota['restant']) ?> restant<?= $quota['restant'] > 1 ? 's' : '' ?>
                </div>
                <?php endif; ?>

                <?php if ($bloque): ?>
                <div class="quota-bloque">
                    <i class='bx bx-lock'></i>
                    <h3>Quota mensuel atteint</h3>
                    <p>Votre formule ne permet pas plus d'achats ce mois-ci.<br>Passez à un abonnement supérieur pour continuer.</p>
                    <a href="abonnement.php" class="btn-upgrade"><i class='bx bx-crown'></i> Voir les formules</a>
                </div>
                <?php else: ?>
                <div class="paiement-simulation-notice">
                    <i class='bx bx-test-tube'></i>
                    Mode test — utilisez la carte <strong>4242 4242 4242 4242</strong>, date future, CVC quelconque.
                </div>

                <form method="POST" action="traitements/stripe_checkout.php" id="form-paiement">
                    <input type="hidden" name="id_depot"  value="<?= htmlspecialchars($id_depot) ?>">
                    <input type="hidden" name="id_objet"  value="<?= htmlspecialchars($id_objet) ?>">
                    <input type="hidden" name="id_box"    value="<?= htmlspecialchars($id_box) ?>">
                    <input type="hidden" name="code"      value="<?= htmlspecialchars($code) ?>">
                    <input type="hidden" name="titre"     value="<?= htmlspecialchars($titre) ?>">
                    <input type="hidden" name="prix"      value="<?= htmlspecialchars($prix) ?>">

                    <button type="submit" class="paiement-btn">
                        <i class='bx bx-lock-alt'></i>
                        Payer <?= number_format($prix, 2, ',', '') ?> € via Stripe
                    </button>
                </form>
                <?php endif; ?>

                <p class="paiement-securite">
                    <i class='bx bx-shield-quarter'></i>
                    Paiement chiffré SSL — Vos données sont protégées
                </p>

                <a href="accueil_professionnel.php" class="lien-retour">
                    ← Annuler et revenir
                </a>
            </div>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>

</body>
</html>
