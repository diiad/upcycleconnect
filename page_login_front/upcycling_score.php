<?php
session_start();
require_once 'traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

$categories = ['electronique', 'mobilier', 'vetements', 'jardinage', 'autre'];
$etats      = ['bon', 'moyen', 'mauvais'];

$result = null;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categorie = trim($_POST['categorie'] ?? '');
    $etat      = trim($_POST['etat']      ?? '');

    if (!in_array($categorie, $categories) || !in_array($etat, $etats)) {
        $erreur = __('score_erreur_invalide');
    } else {
        $resp = Http::post(
            'http://localhost:8080/upcycling-score',
            ['categorie' => $categorie, 'etat' => $etat],
            [],
            $token
        );

        if ($resp['status'] === 200 && isset($resp['data']['score'])) {
            $result = $resp['data'];
        } else {
            $erreur = $resp['error'] ?? 'Erreur API inattendue (HTTP ' . $resp['status'] . ')';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul Upcycling Score</title>
    <style>
        body { font-family: sans-serif; max-width: 480px; margin: 60px auto; padding: 0 16px; background: #f5f5f5; }
        h1   { font-size: 1.4rem; margin-bottom: 24px; }
        label { display: block; font-size: .9rem; margin-bottom: 4px; font-weight: 600; }
        select, button { width: 100%; padding: 10px 12px; margin-bottom: 16px; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem; box-sizing: border-box; }
        button { background: #2d7a3a; color: #fff; border: none; cursor: pointer; font-weight: 700; }
        button:hover { background: #235f2d; }
        .result { background: #e8f5e9; border-left: 4px solid #2d7a3a; padding: 14px 16px; border-radius: 6px; margin-top: 8px; }
        .result strong { font-size: 1.8rem; display: block; color: #2d7a3a; }
        .result span   { font-size: .85rem; color: #555; }
        .erreur { background: #fdecea; border-left: 4px solid #c62828; padding: 12px 16px; border-radius: 6px; color: #c62828; }
    </style>
</head>
<body>

<h1>🌱 <?= __('score_titre') ?></h1>

<form method="POST">
    <label for="categorie"><?= __('score_categorie') ?></label>
    <select name="categorie" id="categorie" required>
        <option value="" disabled <?= empty($_POST['categorie']) ? 'selected' : '' ?>><?= __('score_choisir') ?></option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c ?>" <?= (($_POST['categorie'] ?? '') === $c) ? 'selected' : '' ?>>
                <?= __('score_' . $c) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="etat"><?= __('score_etat') ?></label>
    <select name="etat" id="etat" required>
        <option value="" disabled <?= empty($_POST['etat']) ? 'selected' : '' ?>><?= __('score_choisir') ?></option>
        <?php foreach ($etats as $e): ?>
            <option value="<?= $e ?>" <?= (($_POST['etat'] ?? '') === $e) ? 'selected' : '' ?>>
                <?= __('score_' . $e) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit"><?= __('score_calculer') ?></button>
</form>

<?php if ($erreur): ?>
    <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
<?php elseif ($result): ?>
    <div class="result">
        <strong><?= $result['score'] ?> <?= __('score_pts') ?></strong>
        <span>
            <?= __('score_categorie_label') ?> <b><?= htmlspecialchars(__('score_' . $result['categorie'])) ?></b> —
            <?= __('score_etat_label') ?> <b><?= htmlspecialchars(__('score_' . $result['etat'])) ?></b>
        </span>
    </div>
<?php endif; ?>

</body>
</html>
