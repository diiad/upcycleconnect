<?php
session_start();
require_once 'variables.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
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
    <title>Administration - UpcycleConnect</title>
</head>

<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-user'></i>
                        <div class="stat-admin-contenu">
                            <h3>Utilisateurs</h3>
                            <span class="stat-valeur"><?= $nbUser ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-briefcase-alt-2'></i>
                        <div class="stat-admin-contenu">
                            <h3>Pros actifs</h3>
                            <span class="stat-valeur"><?= $pro_count ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-box'></i>
                        <div class="stat-admin-contenu">
                            <h3>Objets en ligne</h3>
                            <span class="stat-valeur"><?= $nbObjet ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-leaf'></i>
                        <div class="stat-admin-contenu">
                            <h3>CO₂ évité (kg)</h3>
                            <span class="stat-valeur">4.2K <small>ce mois</small></span>
                        </div>
                    </div>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Validations en attente</h2>
                        <span class="section__badge"><?= count($objets_en_attente) ?>
                            requête<?= count($objets_en_attente) > 1 ? 's' : '' ?></span>
                    </div>
                    <div class="liste-validations">
                        <?php if (empty($objets_en_attente)): ?>
                            <p class="text-muted mt-md">Aucune validation en attente.</p>
                        <?php else: ?>
                            <?php foreach ($objets_en_attente as $o): ?>
                                <?php
                                $deposant = $users_map[$o['id_user'] ?? ''] ?? null;
                                $nom_deposant = $deposant
                                    ? htmlspecialchars(($deposant['prenom'] ?? '') . ' ' . strtoupper(mb_substr($deposant['nom'] ?? '', 0, 1)) . '.')
                                    : 'Utilisateur inconnu';
                                $role_deposant = htmlspecialchars(ucfirst($deposant['role'] ?? ''));
                                $prix_label = ($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . '€' : 'Don';
                                ?>
                                <div class="carte validation">
                                    <div class="validation__info">
                                        <h3>Nouvelle annonce : "<?= htmlspecialchars($o['titre']) ?>"</h3>
                                        <p>Déposée par <?= $nom_deposant ?> (<?= $role_deposant ?>) — <?= $prix_label ?></p>
                                    </div>
                                    <div class="validation__actions">
                                        <button class="bouton bouton--validation btn-valider"
                                            data-id="<?= htmlspecialchars($o['id_objet']) ?>"><i class='bx bx-check'></i>
                                            Approuver</button>
                                        <button class="bouton bouton--refus btn-rejeter"
                                            data-id="<?= htmlspecialchars($o['id_objet']) ?>"><i class='bx bx-x'></i>
                                            Rejeter</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if (count($objets_en_attente) > 0): ?>
                        <div class="admin-section-footer">
                            <a href="#" class="section__lien">Voir toutes les validations <i
                                    class='bx bx-right-arrow-alt'></i></a>
                        </div>
                    <?php endif; ?>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Derniers inscrits</h2>
                        <a href="users.php" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($derniers_inscrits)): ?>
                                <?php foreach ($derniers_inscrits as $user): ?>
                                    <tr>
                                        <td><?= htmlspecialchars((strtoupper($user['nom']) ?? '') . ' ' . ($user['prenom'] ?? '')) ?: 'N/A' ?>
                                        </td>
                                        <td><?= htmlspecialchars($user['role'] ?? 'N/A') ?></td>
                                        <td><?= isset($user['date_inscription']) ? date('d/m/Y', strtotime($user['date_inscription'])) : 'N/A' ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statut = $user['statut'] ?? 1;
                                            $classe = $statut == 1 ? 'actif' : 'inactif';
                                            $texte = $statut == 1 ? 'Actif' : 'Désactivé';
                                            ?>
                                            <span class="badge-statut <?= $classe ?>"><?= $texte ?></span>
                                        </td>
                                        <td><button class="bouton bouton--admin-action">Voir</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Aucun utilisateur inscrit</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>

                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">État des conteneurs</h2>
                        <a href="conteneurs.php" class="section__lien">Gérer <i class='bx bx-right-arrow-alt'></i></a>
                    </div>

                    <?php if (empty($conteneurs)): ?>
                        <p class="text-muted mt-md">Aucun conteneur enregistré.</p>
                    <?php else: ?>
                        <div class="grille-cartes grille-cartes--trois">
                            <?php
                            // Mapping etat → badge CSS + libellé
                            $etat_map = [
                                'libre'   => ['classe' => 'actif',   'label' => 'Disponible'],
                                'occupe'  => ['classe' => 'premium', 'label' => 'Occupé'],
                                'reserve' => ['classe' => 'dispo',   'label' => 'Réservé'],
                            ];
                            foreach ($conteneurs as $c):
                                $id_box    = $c['id_box']        ?? '';
                                $loc       = $c['localisation']  ?? 'Emplacement inconnu';
                                $etat      = $c['etat']          ?? 'libre';
                                $nb_depots = $depots_par_conteneur[$id_box] ?? 0;
                                $badge     = $etat_map[$etat] ?? ['classe' => 'inactif', 'label' => ucfirst($etat)];
                                $id_court  = strtoupper(substr($id_box, 0, 8));
                            ?>
                                <div class="carte carte--statut">
                                    <div class="min-w-0" style="flex:1;">
                                        <p class="carte__titre-petit truncate">
                                            <i class='bx bx-box' style="color:var(--couleur-conteneur); margin-right:.3rem;"></i>
                                            <?= htmlspecialchars($loc) ?>
                                        </p>
                                        <p class="carte__soustitre">
                                            <?= $nb_depots ?> dépôt<?= $nb_depots > 1 ? 's' : '' ?> actif<?= $nb_depots > 1 ? 's' : '' ?>
                                            &nbsp;·&nbsp; <span class="cell-mono">#<?= htmlspecialchars($id_court) ?></span>
                                        </p>
                                    </div>
                                    <span class="badge-statut <?= $badge['classe'] ?> ml-auto">
                                        <?= $badge['label'] ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        document.querySelectorAll('.btn-valider, .btn-rejeter').forEach(btn => {
            btn.addEventListener('click', async function () {
                const id_objet = this.dataset.id;
                const action   = this.classList.contains('btn-valider') ? 'valider' : 'rejeter';
                const label    = action === 'valider' ? 'approuver' : 'rejeter';
                const carte    = this.closest('.carte.validation');

                if (!confirm(`Voulez-vous vraiment ${label} cette annonce ?`)) return;


                this.disabled = true;
                this.innerHTML = `<i class='bx bx-loader-alt bx-spin'></i> En cours…`;

                try {
                    const res = await fetch('traitements/objet_validation.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id_objet, action })
                    });
                    const data = await res.json();

                    if (data.debug) console.warn('[objet_validation] debug:', data.debug);

                    if (data.success) {

                        carte.style.transition = 'opacity 0.4s, transform 0.4s';
                        carte.style.opacity    = '0';
                        carte.style.transform  = 'translateX(30px)';
                        setTimeout(() => {
                            carte.remove();


                            const restantes = document.querySelectorAll('.carte.validation').length;
                            const badge = document.querySelector('.section__badge');
                            if (badge) {
                                badge.textContent = restantes + ' requête' + (restantes > 1 ? 's' : '');
                            }


                            if (restantes === 0) {
                                document.querySelector('.liste-validations').innerHTML =
                                    '<p class="text-muted mt-md">Aucune validation en attente.</p>';
                                const footerSection = document.querySelector('.admin-section-footer');
                                if (footerSection) footerSection.remove();
                            }

                            afficherToast(data.message, action === 'valider' ? 'succes' : 'refus');
                        }, 400);
                    } else {
                        afficherToast(data.message || 'Une erreur est survenue.', 'erreur');
                        // Réactiver les boutons en cas d'échec
                        btn.disabled = false;
                        btn.innerHTML = action === 'valider'
                            ? "<i class='bx bx-check'></i> Approuver"
                            : "<i class='bx bx-x'></i> Rejeter";
                    }
                } catch (e) {
                    afficherToast('Erreur réseau, veuillez réessayer.', 'erreur');
                    btn.disabled = false;
                    btn.innerHTML = action === 'valider'
                        ? "<i class='bx bx-check'></i> Approuver"
                        : "<i class='bx bx-x'></i> Rejeter";
                }
            });
        });

        function afficherToast(message, type) {
            const icons = { succes:'bx-check-circle', refus:'bx-block', erreur:'bx-error-circle' };
            const toast = document.createElement('div');
            toast.className = `toast toast--${type}`;
            toast.innerHTML = `<i class='bx ${icons[type] || icons.erreur}'></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'opacity .4s';
                toast.style.opacity    = '0';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }
    </script>


</body>

</html>