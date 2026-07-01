<?php
session_start();
require_once 'traitements/session_info.php';
require_once 'back/Http.php';

if (($_SESSION['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}

$id_projet = trim($_GET['id'] ?? '');
if (!$id_projet) {
    header('Location: projets_professionnel.php');
    exit;
}

$token = $_SESSION['token'] ?? null;
$rProjet = Http::get("http://localhost:8080/projets/{$id_projet}", [], $token);
$projet  = $rProjet['data'] ?? null;

if (!$projet || ($projet['id_user'] ?? '') !== ($_SESSION['id_user'] ?? '')) {
    header('Location: projets_professionnel.php');
    exit;
}

$titre = htmlspecialchars($projet['titre'] ?? 'Ce projet');
$erreur = $_GET['erreur'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Promouvoir un projet — UpcycleConnect</title>
    <style>
        .promo-bloc {
            max-width: 520px;
            margin: 3rem auto;
            background: #fff;
            border-radius: 1.2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .promo-bloc__header {
            background: linear-gradient(135deg, var(--premiere-couleur), #2e7d32);
            color: white;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }
        .promo-bloc__header i { font-size: 2.8rem; display: block; margin-bottom: 0.5rem; }
        .promo-bloc__header h1 { font-size: 1.3rem; margin: 0; }
        .promo-bloc__header p  { font-size: 0.9rem; opacity: 0.85; margin: 0.4rem 0 0; }
        .promo-bloc__corps { padding: 2rem; }
        .promo-projet-nom {
            font-weight: 700; font-size: 1rem;
            background: #f5fdf5; border-left: 4px solid var(--premiere-couleur);
            padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;
        }
        .promo-detail {
            display: flex; flex-direction: column; gap: 0.75rem;
            margin-bottom: 1.75rem;
        }
        .promo-ligne {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 0.9rem; padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .promo-ligne:last-child { border-bottom: none; }
        .promo-ligne__label { color: #666; }
        .promo-ligne__val   { font-weight: 700; color: #1a1a1a; }
        .promo-prix {
            text-align: center; font-size: 2.2rem; font-weight: 800;
            color: var(--premiere-couleur); margin: 1rem 0 1.5rem;
        }
        .promo-prix span { font-size: 1rem; font-weight: 400; color: #888; }
        .promo-actions { display: flex; gap: 0.75rem; }
        .promo-actions a { flex: 1; text-align: center; text-decoration: none; }
        .mention { font-size: 0.75rem; color: #aaa; text-align: center; margin-top: 1rem; line-height: 1.5; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <?php if ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors du paiement, veuillez réessayer.</div>
        <?php endif; ?>

        <div class="promo-bloc">
            <div class="promo-bloc__header">
                <i class='bx bx-rocket'></i>
                <h1>Promouvoir votre projet</h1>
                <p>Apparaissez en tête de liste pendant 15 jours</p>
            </div>
            <div class="promo-bloc__corps">
                <div class="promo-projet-nom">
                    <i class='bx bx-folder-open' style="color:var(--premiere-couleur);"></i>
                    <?= $titre ?>
                </div>

                <div class="promo-detail">
                    <div class="promo-ligne">
                        <span class="promo-ligne__label">Durée de la promotion</span>
                        <span class="promo-ligne__val">15 jours</span>
                    </div>
                    <div class="promo-ligne">
                        <span class="promo-ligne__label">Mise en avant</span>
                        <span class="promo-ligne__val">Tête de liste · Page d'accueil</span>
                    </div>
                    <div class="promo-ligne">
                        <span class="promo-ligne__label">Expiration automatique</span>
                        <span class="promo-ligne__val">Oui, sans engagement</span>
                    </div>
                </div>

                <div class="promo-prix">5,00 € <span>TTC</span></div>

                <form method="POST" action="traitements/promo_stripe_checkout.php" class="promo-actions">
                    <input type="hidden" name="id_projet" value="<?= htmlspecialchars($id_projet) ?>">
                    <a href="projets_professionnel.php" class="bouton bouton--secondaire">Annuler</a>
                    <button type="submit" class="bouton bouton--principal" style="flex:1;">
                        <i class='bx bx-credit-card'></i> Payer 5,00 €
                    </button>
                </form>

                <p class="mention">Paiement sécurisé · La promotion s'active immédiatement après paiement · Aucun renouvellement automatique</p>
            </div>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
</body>
</html>
