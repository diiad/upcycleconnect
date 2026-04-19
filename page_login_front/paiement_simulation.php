<?php
session_start();
require_once 'traitements/session_info.php';

$id_depot = $_GET['id_depot'] ?? '';
$id_objet = $_GET['id_objet'] ?? '';
$id_box   = $_GET['id_box']   ?? '';
$code     = $_GET['code']     ?? '';
$titre    = $_GET['titre']    ?? 'Objet';
$prix     = (float)($_GET['prix'] ?? 0);

// Sécurité : si les paramètres manquent, retour
if (!$id_depot || !$code) {
    header('Location: accueil_professionnel.php');
    exit;
}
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
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Finaliser la récupération</h1>
                <p>Paiement sécurisé pour récupérer l'objet en conteneur INTEGRATION STIPE A FAIRE</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-credit-card'></i>
            </div>
        </div>

        <div class="paiement-carte">
            <div class="paiement-entete">
                <i class='bx bx-lock-alt'></i>
                <div>
                    <h2>Paiement sécurisé INTEGRATION STIPE A FAIRE</h2>
                    <p>Powered by Stripe (simulation) INTEGRATION STIPE A FAIRE</p>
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

                <div class="paiement-simulation-notice">
                    <i class='bx bx-info-circle'></i>
                    Simulation — Stripe n'est pas encore configuré. Aucun débit réel ne sera effectué. INTEGRATION STIPE A FAIRE
                </div>

                <form method="POST" action="traitements/recuperation_create.php" id="form-paiement">
                    <input type="hidden" name="id_depot" value="<?= htmlspecialchars($id_depot) ?>">
                    <input type="hidden" name="id_box"   value="<?= htmlspecialchars($id_box) ?>">
                    <input type="hidden" name="code"     value="<?= htmlspecialchars($code) ?>">
                    <input type="hidden" name="titre"    value="<?= htmlspecialchars($titre) ?>">

                    <div class="champ-paiement">
                        <label>Numéro de carte</label>
                        <input type="text" placeholder="1234 5678 9012 3456" maxlength="19"
                               id="num-carte" autocomplete="cc-number" required>
                    </div>

                    <div class="champ-paiement">
                        <label>Titulaire de la carte</label>
                        <input type="text" placeholder="Prénom NOM" required autocomplete="cc-name"
                               value="<?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?>">
                    </div>

                    <div class="champs-ligne">
                        <div class="champ-paiement">
                            <label>Date d'expiration</label>
                            <input type="text" placeholder="MM/AA" maxlength="5" id="exp-carte" required autocomplete="cc-exp">
                        </div>
                        <div class="champ-paiement">
                            <label>CVC</label>
                            <input type="text" placeholder="123" maxlength="4" required autocomplete="cc-csc">
                        </div>
                    </div>


                        <i class='bx bx-lock-alt'></i>
                        Payer <?= number_format($prix, 2, ',', '') ?> € et récupérer
                    </button>
                </form>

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

    <script>
        // Formatage automatique du numéro de carte
        document.getElementById('num-carte').addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '').substring(0, 16);
            this.value = v.replace(/(.{4})/g, '$1 ').trim();
        });

        // Formatage automatique MM/AA
        document.getElementById('exp-carte').addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '').substring(0, 4);
            if (v.length >= 3) v = v.substring(0, 2) + '/' + v.substring(2);
            this.value = v;
        });
    </script>
</body>
</html>
