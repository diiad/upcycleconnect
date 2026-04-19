<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code-barre - UpcycleConnect</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #fff;
            font-family: 'Segoe UI', sans-serif;
            gap: 1.5rem;
            padding: 2rem 1rem;
        }

        .logo {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2e7d32;
            letter-spacing: 0.05em;
        }

        /* Le conteneur prend toute la largeur disponible, limité à 480px sur grand écran */
        #barcode-container {
            width: 100%;
            max-width: 480px;
        }

        /* Le SVG s'adapte à la largeur de son conteneur */
        #barcode-container svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .code-texte {
            font-family: monospace;
            font-size: 0.85rem;
            color: #555;
            letter-spacing: 0.06em;
            word-break: break-all;
            text-align: center;
            padding: 0 0.5rem;
        }

        .btn-simuler {
            padding: 0.7rem 1.6rem;
            background: #1565c0;
            color: #fff;
            border: none;
            border-radius: 0.6rem;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-simuler:hover { background: #0d47a1; }
    </style>
</head>
<body>
    <?php
        $code      = htmlspecialchars(trim($_GET['code']     ?? ''));
        $id_depot  = htmlspecialchars(trim($_GET['id_depot'] ?? ''));
        $id_box    = htmlspecialchars(trim($_GET['id_box']   ?? ''));
        $simule    = isset($_GET['simule']) && $_GET['simule'] === '1';

        if (empty($code)) {
            echo '<p style="color:#c62828;">Code-barre invalide ou manquant.</p>';
            exit;
        }
    ?>

    <div class="logo">♻ UpcycleConnect</div>

    <div id="barcode-container">
        <svg id="barcode" data-code="<?= $code ?>"></svg>
    </div>

    <span class="code-texte"><?= $code ?></span>

    <?php if ($simule): ?>
        <!-- État : dépôt simulé avec succès -->
        <div style="display:flex; flex-direction:column; align-items:center; gap:0.5rem; background:#e8f5e9; border:1px solid #a5d6a7; border-radius:0.75rem; padding:1rem 1.5rem; text-align:center; max-width:340px; width:100%;">
            <p style="font-weight:600; color:#2e7d32;">Objet déposé dans le conteneur !</p>
            <p style="font-size:0.85rem; color:#555;">Le conteneur est marquer comme occupé</p>
        </div>

    <?php elseif (!empty($id_depot) && !empty($id_box)): ?>
        <!-- Bouton de simulation -->
        <form method="post" action="traitements/simuler_depot.php">
            <input type="hidden" name="id_depot" value="<?= $id_depot ?>">
            <input type="hidden" name="id_box"   value="<?= $id_box ?>">
            <input type="hidden" name="code"     value="<?= $code ?>">
            <button type="submit" class="btn-simuler">Simuler le dépôt de l'objet</button>
        </form>
    <?php endif; ?>

    <script>
        JsBarcode('#barcode', document.getElementById('barcode').dataset.code, {
            format:       'CODE128',
            width:        3,
            height:       120,
            displayValue: false,
            margin:       20,
            background:   '#ffffff',
            lineColor:    '#000000',
        });
    </script>
</body>
</html>
