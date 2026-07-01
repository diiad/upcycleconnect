<?php
session_start();
require_once 'back/Http.php';
require_once 'lang/lang.php';

$id_pro = trim($_GET['id'] ?? '');
if (!$id_pro) {
    header('Location: index.php');
    exit;
}

$token = $_SESSION['token'] ?? null;

// données publiques : profil + projets promus
$r = Http::get("http://localhost:8080/vitrine/{$id_pro}", [], $token);
if (($r['status'] ?? 0) !== 200 || empty($r['data'])) {
    header('Location: index.php');
    exit;
}

$pro     = $r['data']['user']    ?? [];
$projets = $r['data']['projets'] ?? [];

// tous les projets du pro (pour le compteur — uniquement si connecté)
$nb_projets = null;
if ($token) {
    $rTous = Http::get("http://localhost:8080/users/{$id_pro}/projets", [], $token);
    if (($rTous['status'] ?? 0) === 200 && is_array($rTous['data'] ?? null)) {
        $nb_projets = count($rTous['data']);
    }
}

$nom_pro   = htmlspecialchars(trim(($pro['prenom'] ?? '') . ' ' . strtoupper($pro['nom'] ?? '')));
$initiales = strtoupper(substr($pro['prenom'] ?? '?', 0, 1) . substr($pro['nom'] ?? '?', 0, 1));
$score     = (int)($pro['upcycling_score'] ?? 0);
$depuis    = !empty($pro['date_inscription']) ? date('Y', strtotime($pro['date_inscription'])) : null;
$nb_promos = count($projets);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Profil — <?= $nom_pro ?> · UpcycleConnect</title>
    <style>
        .profil-pro-hero {
            background: linear-gradient(135deg, var(--premiere-couleur) 0%, var(--premiere-couleur-foncee, #2e7d32) 100%);
            color: white;
            border-radius: 1.2rem;
            padding: 2.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.75rem;
            margin-bottom: 1.5rem;
        }
        .profil-pro-avatar {
            width: 90px; height: 90px;
            background: rgba(255,255,255,0.2);
            border: 3px solid rgba(255,255,255,0.4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; font-weight: 700; color: white;
            flex-shrink: 0;
        }
        .profil-pro-hero__nom  { font-size: 1.7rem; font-weight: 700; margin: 0; }
        .profil-pro-hero__role { font-size: 0.88rem; opacity: .8; margin: 0.3rem 0 0; }
        .profil-pro-stats {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .stat-bloc {
            flex: 1; min-width: 140px;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            padding: 1.2rem 1.4rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-bloc__icone {
            width: 44px; height: 44px;
            background: var(--premiere-couleur-claire, #e8f5e9);
            border-radius: 0.75rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            color: var(--premiere-couleur);
            flex-shrink: 0;
        }
        .stat-bloc__val  { font-size: 1.4rem; font-weight: 700; color: #1a1a1a; line-height: 1; }
        .stat-bloc__label { font-size: 0.78rem; color: #888; margin-top: 0.2rem; }
        .vitrine-bloc {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            padding: 1.5rem;
        }
        .vitrine-bloc__titre {
            font-size: 1rem; font-weight: 700;
            display: flex; align-items: center; gap: 0.5rem;
            margin: 0 0 1.2rem;
            color: #1a1a1a;
        }
        .projets-grille {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }
        .projet-vitrine {
            background: #f8fdf8;
            border-radius: 0.85rem;
            padding: 1.2rem;
            display: flex; flex-direction: column; gap: 0.6rem;
            border-left: 4px solid var(--premiere-couleur);
        }
        .projet-vitrine__titre { font-size: 0.97rem; font-weight: 700; color: #1a1a1a; margin: 0; }
        .projet-vitrine__desc  { font-size: 0.83rem; color: #666; line-height: 1.45; }
        .projet-vitrine__badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.18rem 0.65rem; border-radius: 2rem;
            font-size: 0.73rem; font-weight: 600;
            background: var(--premiere-couleur-claire, #e8f5e9);
            color: var(--premiere-couleur-foncee, #2e7d32);
            width: fit-content;
        }
        .vitrine-vide {
            text-align: center; padding: 2rem 1rem; color: #bbb;
        }
        .vitrine-vide i { font-size: 2.5rem; display: block; margin-bottom: 0.75rem; }
    </style>
</head>
<body>
<?php
if ($token) {
    $role = $_SESSION['role'] ?? '';
    if ($role === 'pro') require_once 'includes/professionnel_header.php';
    elseif ($role === 'salarie') require_once 'includes/salarie_header.php';
    else require_once 'includes/particulier_header.php';
}
?>

<main class="principal">

    <!-- Hero -->
    <div class="profil-pro-hero">
        <div class="profil-pro-avatar"><?= $initiales ?></div>
        <div>
            <h1 class="profil-pro-hero__nom"><?= $nom_pro ?></h1>
            <p class="profil-pro-hero__role">
                <i class='bx bx-briefcase'></i> Professionnel UpcycleConnect
                <?php if ($depuis): ?> · Membre depuis <?= $depuis ?><?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Stats -->
    <div class="profil-pro-stats">
        <div class="stat-bloc">
            <div class="stat-bloc__icone"><i class='bx bx-leaf'></i></div>
            <div>
                <div class="stat-bloc__val"><?= $score ?> kg</div>
                <div class="stat-bloc__label">Score upcycling</div>
            </div>
        </div>
        <?php if ($nb_projets !== null): ?>
        <div class="stat-bloc">
            <div class="stat-bloc__icone"><i class='bx bx-folder-open'></i></div>
            <div>
                <div class="stat-bloc__val"><?= $nb_projets ?></div>
                <div class="stat-bloc__label">Projet<?= $nb_projets > 1 ? 's' : '' ?> total<?= $nb_projets > 1 ? 'aux' : '' ?></div>
            </div>
        </div>
        <?php endif; ?>
        <div class="stat-bloc">
            <div class="stat-bloc__icone"><i class='bx bx-star'></i></div>
            <div>
                <div class="stat-bloc__val"><?= $nb_promos ?></div>
                <div class="stat-bloc__label">En vitrine</div>
            </div>
        </div>
    </div>

    <!-- Vitrine -->
    <div class="vitrine-bloc">
        <h2 class="vitrine-bloc__titre">
            <i class='bx bx-store' style="color:var(--premiere-couleur);"></i>
            Projets mis en avant
            <?php if ($nb_promos > 0): ?>
                <span style="font-size:0.75rem; font-weight:500; color:#aaa; margin-left:0.25rem;">(<?= $nb_promos ?>)</span>
            <?php endif; ?>
        </h2>

        <?php if (empty($projets)): ?>
            <div class="vitrine-vide">
                <i class='bx bx-cube-alt'></i>
                <p>Ce professionnel n'a pas encore mis de projets en avant.</p>
            </div>
        <?php else: ?>
            <div class="projets-grille">
                <?php foreach ($projets as $p): ?>
                    <div class="projet-vitrine">
                        <h3 class="projet-vitrine__titre">
                            <i class='bx bx-star' style="color:var(--premiere-couleur); margin-right:0.3rem;"></i><?= htmlspecialchars($p['titre']) ?>
                        </h3>
                        <?php if (!empty($p['description'])): ?>
                            <p class="projet-vitrine__desc"><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 120, '…')) ?></p>
                        <?php endif; ?>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap; margin-top:0.2rem;">
                            <?php if (!empty($p['categorie'])): ?>
                                <span class="projet-vitrine__badge"><i class='bx bx-tag'></i> <?= htmlspecialchars($p['categorie']) ?></span>
                            <?php endif; ?>
                            <span style="font-size:0.75rem; color:#ccc; margin-left:auto;">
                                <i class='bx bx-calendar'></i> <?= date('d/m/Y', strtotime($p['date_creation'] ?? 'now')) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</main>

<?php if ($token): ?>
    <?php if (($role ?? '') === 'pro') require_once 'includes/professionnel_footer.php';
    else require_once 'includes/particulier_footer.php'; ?>
<?php endif; ?>
</body>
</html>
