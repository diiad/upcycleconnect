<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


// abo actif
$rAbos    = Http::get('http://localhost:8080/abonnements',      [], $_SESSION['token'] ?? null);
$rTypes   = Http::get('http://localhost:8080/type-abonnements', [], $_SESSION['token'] ?? null);

$tous_abos  = is_array($rAbos['data']  ?? null) ? $rAbos['data']  : [];
$tous_types = is_array($rTypes['data'] ?? null) ? $rTypes['data'] : [];
$types_map  = array_column($tous_types, null, 'id_type_abo');

// abo le plus récent
$mon_abo = null;
foreach ($tous_abos as $a) {
    if (($a['id_user_pro'] ?? '') === ($_SESSION['id_user'] ?? '')) {
        if ($mon_abo === null || strtotime($a['date_fin'] ?? '0') > strtotime($mon_abo['date_fin'] ?? '0')) {
            $mon_abo = $a;
        }
    }
}

$abo_actif = false;
$abo_type  = null;
$abo_jours = 0;
if ($mon_abo) {
    $abo_actif = strtotime($mon_abo['date_fin'] ?? '0') >= time();
    $abo_type  = $types_map[$mon_abo['id_type_abo'] ?? ''] ?? null;
    $abo_jours = max(0, (int)ceil((strtotime($mon_abo['date_fin'] ?? '0') - time()) / 86400));
}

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
    <title>Mon profil - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <!-- banniere -->
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Mon profil</h1>
                <p>Gérez vos informations personnelles et votre abonnement</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-buildings'></i>
            </div>
        </div>

        <!-- alertes -->
        <?php if ($succes === 'profil'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Profil mis à jour avec succès.</div>
        <?php elseif ($succes === 'mdp'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Mot de passe modifié.</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la mise à jour.</div>
        <?php elseif ($erreur === 'mdp'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Les mots de passe ne correspondent pas.</div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs.</div>
        <?php endif; ?>

        <div class="profil-grille">

            <!-- infos perso -->
            <div class="profil-carte">
                <h2 class="profil-carte__titre">
                    <i class='bx bx-edit-alt'></i> Mes informations
                </h2>
                <form method="POST" action="traitements/profil_update.php">
                    <input type="hidden" name="retour" value="profil_professionnel.php">
                    <div class="profil-champ">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Adresse email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Rôle</label>
                        <input type="text" value="Professionnel" disabled>
                    </div>
                    <button type="submit" class="profil-btn profil-btn--principal">
                        <i class='bx bx-save'></i> Enregistrer les modifications
                    </button>
                </form>
            </div>

            <!-- securite -->
            <div class="profil-carte">
                <h2 class="profil-carte__titre">
                    <i class='bx bx-lock-alt'></i> Sécurité
                </h2>
                <form method="POST" action="traitements/mdp_update.php">
                    <input type="hidden" name="retour" value="profil_professionnel.php">
                    <div class="profil-champ">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="mdp" placeholder="Minimum 6 caractères" required minlength="6">
                    </div>
                    <div class="profil-champ">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="mdp_confirm" placeholder="Répétez le mot de passe" required minlength="6">
                    </div>
                    <div class="alerte-mdp">
                        <i class='bx bx-info-circle'></i>
                        Après modification, vous serez reconnecté automatiquement.
                    </div>
                    <button type="submit" class="profil-btn profil-btn--mdp">
                        <i class='bx bx-lock-open-alt'></i> Modifier le mot de passe
                    </button>
                </form>

                <!-- infos compte -->
                <div class="profil-info-compte">
                    <p class="profil-info-compte__titre">Infos compte</p>
                    <div class="profil-info-ligne">
                        <i class='bx bx-leaf'></i>
                        Score upcycling :
                        <span class="profil-score">
                            <i class='bx bx-recycle'></i>
                            <?= htmlspecialchars($user['upcycling_score'] ?? 0) ?> kg
                        </span>
                    </div>
                    <div class="profil-info-ligne">
                        <i class='bx bx-fingerprint'></i>
                        <code><?= htmlspecialchars($user['id_user'] ?? '') ?></code>
                    </div>
                </div>
            </div>

        </div>

        <!-- Vitrine -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Ma vitrine publique</h2>
            </div>
            <div class="carte" style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
                <div style="flex:1;">
                    <p style="margin:0 0 0.5rem; font-weight:600;"><i class='bx bx-store' style="color:var(--premiere-couleur);"></i> Partagez vos projets mis en avant</p>
                    <p style="margin:0; color:#888; font-size:0.9rem;">Vos visiteurs accèdent à votre vitrine via ce lien — sans compte requis.</p>
                </div>
                <a href="vitrine_pro.php?id=<?= htmlspecialchars($_SESSION['id_user'] ?? '') ?>"
                   target="_blank" class="bouton bouton--principal">
                    <i class='bx bx-link-external'></i> Voir ma vitrine
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.origin + window.location.pathname.replace('profil_professionnel.php','') + 'vitrine_pro.php?id=<?= htmlspecialchars($_SESSION['id_user'] ?? '') ?>'); this.textContent='✓ Copié !'; setTimeout(()=>this.textContent='Copier le lien',2000);"
                        class="bouton bouton--secondaire">
                    Copier le lien
                </button>
            </div>
        </div>

        <!-- Abonnement -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Mon abonnement</h2>
            </div>

            <?php if ($mon_abo && $abo_actif && $abo_type): ?>
                <div class="carte profil-abo profil-abo--actif">
                    <div class="profil-abo__icone">
                        <i class='bx bx-badge-check'></i>
                    </div>
                    <div class="profil-abo__info">
                        <h3 class="profil-abo__nom"><?= htmlspecialchars($abo_type['nom'] ?? $abo_type['libelle'] ?? 'Abonnement actif') ?></h3>
                        <p class="profil-abo__detail">
                            <?= number_format((float)($abo_type['prix'] ?? 0), 2, ',', '') ?> €/mois
                            &bull; Valide jusqu'au <strong><?= date('d/m/Y', strtotime($mon_abo['date_fin'])) ?></strong>
                        </p>
                        <?php if (!empty($abo_type['description'])): ?>
                            <p class="profil-abo__desc"><?= htmlspecialchars($abo_type['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="profil-abo__badge">
                        <span class="badge-statut actif">
                            <i class='bx bx-time'></i>
                            <?= $abo_jours ?> j restant<?= $abo_jours > 1 ? 's' : '' ?>
                        </span>
                    </div>
                </div>

            <?php elseif ($mon_abo && !$abo_actif): ?>
                <div class="carte profil-abo profil-abo--expire">
                    <div class="profil-abo__icone">
                        <i class='bx bx-x-circle'></i>
                    </div>
                    <div class="profil-abo__info">
                        <h3 class="profil-abo__nom">Abonnement expiré</h3>
                        <p class="profil-abo__detail">
                            Expiré le <?= date('d/m/Y', strtotime($mon_abo['date_fin'])) ?>
                        </p>
                        <p class="profil-abo__desc">Contactez un administrateur pour renouveler votre abonnement.</p>
                    </div>
                    <span class="badge-statut inactif">Expiré</span>
                </div>

            <?php else: ?>
                <div class="carte profil-abo profil-abo--aucun">
                    <div class="profil-abo__icone">
                        <i class='bx bx-info-circle'></i>
                    </div>
                    <div class="profil-abo__info">
                        <h3 class="profil-abo__nom">Aucun abonnement</h3>
                        <p class="profil-abo__desc">Vous n'avez pas encore d'abonnement actif.</p>
                    </div>
                    <span class="badge-statut brouillon">Non abonné</span>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
