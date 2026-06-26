<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$code     = htmlspecialchars(trim($_GET['code']     ?? ''));
$titre    = htmlspecialchars(trim($_GET['titre']    ?? 'Objet'));
$id_depot = htmlspecialchars(trim($_GET['id_depot'] ?? ''));
$id_box   = htmlspecialchars(trim($_GET['id_box']   ?? ''));
$id_recup = htmlspecialchars(trim($_GET['id_recup'] ?? ''));
$confirme = isset($_GET['confirme']);

if (empty($code)) {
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js"></script>
    <title>Code-barre - UpcycleConnect</title>
    <style>
        .recup-carte {
            max-width: 480px;
            margin: 2rem auto;
        }
        .recup-succes {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .5rem;
            padding: 1.25rem 1.5rem 1rem;
            background: linear-gradient(135deg, #e8f5e9, #f1f8f1);
            border-radius: 1rem 1rem 0 0;
            border-bottom: 1px solid #c8e6c9;
            text-align: center;
        }
        .recup-succes--attente {
            background: linear-gradient(135deg, #fff8e1, #fffde7);
            border-bottom-color: #ffe082;
        }
        .recup-succes__icone {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.8rem;
        }
        .recup-succes__icone--vert    { background: #2e7d32; }
        .recup-succes__icone--jaune   { background: #f9a825; }
        .recup-succes__titre          { font-size: 1.15rem; font-weight: 700; margin: 0; }
        .recup-succes__titre--vert    { color: #2e7d32; }
        .recup-succes__titre--jaune   { color: #7a5500; }
        .recup-succes__sous-titre     { font-size: .85rem; color: #555; margin: 0; }

        .recup-objet-nom {
            background: #fff;
            padding: .75rem 1.5rem;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .95rem;
        }
        .recup-code-barre {
            padding: 1.5rem;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .75rem;
        }
        .recup-code-barre__svg { width: 100%; max-width: 380px; }
        .recup-code-barre__svg svg { display: block; width: 100%; height: auto; }
        .recup-code-texte {
            font-family: monospace;
            font-size: .8rem;
            color: #888;
            word-break: break-all;
            text-align: center;
        }
        .recup-instruction {
            margin: 0 1.5rem 1rem;
            border-radius: .75rem;
            padding: .9rem 1.1rem;
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            font-size: .85rem;
        }
        .recup-instruction--info  { background: #e3f2fd; border: 1px solid #90caf9; color: #1565c0; }
        .recup-instruction--succes { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; }
        .recup-instruction i { font-size: 1.1rem; flex-shrink: 0; margin-top: .1rem; }
        .recup-footer {
            padding: 1rem 1.5rem 1.5rem;
            border-top: 1px solid #f0f0f0;
            background: #fff;
            border-radius: 0 0 1rem 1rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            align-items: center;
        }
        .recup-footer .bouton {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            width: 100%;
            justify-content: center;
        }
        .bouton--confirmer {
            background: linear-gradient(135deg, #2e7d32, #388e3c);
            color: #fff;
            border: none;
            padding: .85rem 1.5rem;
            border-radius: .65rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s;
        }
        .bouton--confirmer:hover { opacity: .9; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">
                    <?= $confirme ? 'Récupération validée !' : 'Votre code-barre' ?>
                </h1>
                <p>
                    <?= $confirme
                        ? 'L\'objet a été marqué comme récupéré.'
                        : 'Présentez ce code-barre au conteneur pour l\'ouvrir' ?>
                </p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx <?= $confirme ? 'bx-check-shield' : 'bx-barcode' ?>'></i>
            </div>
        </div>

        <div class="recup-carte carte">

            <div class="recup-succes <?= $confirme ? '' : 'recup-succes--attente' ?>">
                <div class="recup-succes__icone <?= $confirme ? 'recup-succes__icone--vert' : 'recup-succes__icone--jaune' ?>">
                    <i class='bx <?= $confirme ? 'bx-check' : 'bx-time' ?>'></i>
                </div>
                <?php if ($confirme): ?>
                    <p class="recup-succes__titre recup-succes__titre--vert">Récupération confirmée !</p>
                    <p class="recup-succes__sous-titre">L'objet est sorti du conteneur et marqué comme récupéré.</p>
                <?php else: ?>
                    <p class="recup-succes__titre recup-succes__titre--jaune">En attente de scan</p>
                    <p class="recup-succes__sous-titre">Scannez ce code-barre au conteneur, puis confirmez ci-dessous.</p>
                <?php endif; ?>
            </div>

            <div class="recup-objet-nom">
                <i class='bx bx-package'></i> <?= $titre ?>
            </div>

            <div class="recup-code-barre">
                <div class="recup-code-barre__svg">
                    <svg id="barcode" data-code="<?= $code ?>"></svg>
                </div>
                <span class="recup-code-texte"><?= $code ?></span>
            </div>

            <?php if ($confirme): ?>
                <div class="recup-instruction recup-instruction--succes">
                    <i class='bx bx-check-circle'></i>
                    <span>L'objet est maintenant marqué comme récupéré dans le système. Le conteneur est libéré.</span>
                </div>
            <?php else: ?>
                <div class="recup-instruction recup-instruction--info">
                    <i class='bx bx-info-circle'></i>
                    <span>Approchez ce code-barre du lecteur du conteneur pour déverrouiller la case, puis cliquez sur <strong>"J'ai récupéré l'objet"</strong>.</span>
                </div>
            <?php endif; ?>

            <div class="recup-footer">
                <?php if (!$confirme && $id_depot): ?>
                    <form method="POST" action="traitements/recuperation_confirmer.php" style="width:100%;">
                        <input type="hidden" name="id_depot" value="<?= $id_depot ?>">
                        <input type="hidden" name="id_box"   value="<?= $id_box ?>">
                        <input type="hidden" name="code"     value="<?= $code ?>">
                        <input type="hidden" name="titre"    value="<?= $titre ?>">
                        <input type="hidden" name="id_recup" value="<?= $id_recup ?>">
                        <button type="submit" class="bouton bouton--confirmer">
                            <i class='bx bx-check-circle'></i> J'ai récupéré l'objet
                        </button>
                    </form>
                <?php endif; ?>
                <a href="accueil_professionnel.php" class="bouton bouton--secondaire">
                    <i class='bx bx-home'></i> Retour au tableau de bord
                </a>
            </div>

        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>

    <script>
        JsBarcode('#barcode', document.getElementById('barcode').dataset.code, {
            format: 'CODE128', width: 3, height: 110,
            displayValue: false, margin: 16,
            background: '#ffffff', lineColor: '#000000',
        });
    </script>
</body>
</html>
