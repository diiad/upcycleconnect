<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$response = Http::get('http://localhost:8080/users', [], $_SESSION['token'] ?? null);
$users_list = $response['data'] ?? [];
if (!is_array($users_list))
    $users_list = [];


usort($users_list, function ($a, $b) {
    $dateA = isset($a['date_inscription']) ? strtotime($a['date_inscription']) : 0;
    $dateB = isset($b['date_inscription']) ? strtotime($b['date_inscription']) : 0;
    return $dateB - $dateA;
});


$count_par = count(array_filter($users_list, fn($u) => ($u['role'] ?? '') === 'particulier'));
$count_pro = count(array_filter($users_list, fn($u) => ($u['role'] ?? '') === 'pro'));
$count_sal = count(array_filter($users_list, fn($u) => ($u['role'] ?? '') === 'salarie'));
$count_adm = count(array_filter($users_list, fn($u) => ($u['role'] ?? '') === 'admin'));

$filtre_role = $_GET['role'] ?? 'tous';
if ($filtre_role !== 'tous') {
    $users_list = array_filter($users_list, fn($u) => ($u['role'] ?? '') === $filtre_role);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Gestion des utilisateurs - UpcycleConnect</title>
</head>

<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'creation'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Utilisateur créé avec succès.
                    </div>
                <?php elseif ($succes === 'modification'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Utilisateur modifié avec succès.
                    </div>
                <?php elseif ($succes === 'suppression'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Utilisateur supprimé avec succès.
                    </div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Une erreur est survenue.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs
                        obligatoires.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-group'></i>
                        <div class="stat-admin-contenu">
                            <h3>Total</h3>
                            <span class="stat-valeur"><?= count($response['data'] ?? []) ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-user'></i>
                        <div class="stat-admin-contenu">
                            <h3>Particuliers</h3>
                            <span class="stat-valeur"><?= $count_par ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-briefcase-alt-2'></i>
                        <div class="stat-admin-contenu">
                            <h3>Pros</h3>
                            <span class="stat-valeur"><?= $count_pro ?></span>
                        </div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-id-card'></i>
                        <div class="stat-admin-contenu">
                            <h3>Salariés</h3>
                            <span class="stat-valeur"><?= $count_sal ?></span>
                        </div>
                    </div>
                </section>

                
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Utilisateurs</h2>
                        <div style="display:flex; gap:0.75rem; align-items:center;">
                            <select id="filtre-role" class="filtre-select" onchange="window.location.href='users.php?role=' + this.value">
                                <option value="tous" <?= $filtre_role === 'tous' ? 'selected' : '' ?>>Tous les rôles</option>
                                <option value="particulier" <?= $filtre_role === 'particulier' ? 'selected' : '' ?>>Particuliers</option>
                                <option value="pro" <?= $filtre_role === 'pro' ? 'selected' : '' ?>>Professionnels</option>
                                <option value="salarie" <?= $filtre_role === 'salarie' ? 'selected' : '' ?>>Salariés</option>
                                <option value="admin" <?= $filtre_role === 'admin' ? 'selected' : '' ?>>Administrateurs</option>
                            </select>
                            <button class="bouton bouton--principal" id="btn-creer-user">
                                <i class='bx bx-plus-circle'></i> Nouvel utilisateur
                            </button>
                        </div>
                    </div>

                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Score</th>
                                <th>Inscrit le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users_list)): ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; color:#999;">Aucun utilisateur trouvé.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users_list as $u): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars(($u['prenom'] ?? '') . ' ' . strtoupper($u['nom'] ?? '')) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                                        <td>
                                            <?php $role = $u['role'] ?? ''; ?>
                                            <select class="role-select role-select--<?= $role ?>" data-id="<?= htmlspecialchars($u['id_user'] ?? '') ?>" data-original="<?= $role ?>">
                                                <option value="particulier" <?= $role === 'particulier' ? 'selected' : '' ?>>Particulier</option>
                                                <option value="pro" <?= $role === 'pro' ? 'selected' : '' ?>>Professionnel</option>
                                                <option value="salarie" <?= $role === 'salarie' ? 'selected' : '' ?>>Salarié</option>
                                                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                                            </select>
                                        </td>
                                        <td><?= htmlspecialchars($u['upcycling_score'] ?? 0) ?></td>
                                        <td><?= isset($u['date_inscription']) ? date('d/m/Y', strtotime($u['date_inscription'])) : '—' ?>
                                        </td>
                                        <td class="actions-cell">
                                            <button class="bouton bouton--admin-action btn-modifier"
                                                data-id="<?= htmlspecialchars($u['id_user'] ?? '') ?>"
                                                data-nom="<?= htmlspecialchars($u['nom'] ?? '') ?>"
                                                data-prenom="<?= htmlspecialchars($u['prenom'] ?? '') ?>"
                                                data-email="<?= htmlspecialchars($u['email'] ?? '') ?>"
                                                data-role="<?= htmlspecialchars($u['role'] ?? '') ?>" title="Modifier">
                                                <i class='bx bx-edit-alt'></i>
                                            </button>
                                            <button class="bouton bouton--refus bouton--admin-action btn-supprimer"
                                                data-id="<?= htmlspecialchars($u['id_user'] ?? '') ?>"
                                                data-nom="<?= htmlspecialchars(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?>"
                                                title="Supprimer">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>
            </div>
        </div>
    </main>

    <!-- Créer un utilisateur -->
    <div id="modal-creer-user" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer-user">&times;</span>
            <h2><i class='bx bx-user-plus'></i> Nouvel utilisateur</h2>
            <form method="post" action="traitements/user_create.php">
                <div class="connexion__zone">
                    <i class='bx bx-user'></i>
                    <input type="text" name="nom" class="connexion__champ" placeholder="Nom *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-user'></i>
                    <input type="text" name="prenom" class="connexion__champ" placeholder="Prénom *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-envelope'></i>
                    <input type="email" name="email" class="connexion__champ" placeholder="Email *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-lock-alt'></i>
                    <input type="password" name="mdp" class="connexion__champ" placeholder="Mot de passe *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-id-card'></i>
                    <select name="role" class="connexion__champ" required>
                        <option value="particulier">Particulier</option>
                        <option value="pro">Professionnel</option>
                        <option value="salarie">Salarié</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <button type="submit" class="connexion__bouton">
                    <i class='bx bx-check'></i> Créer l'utilisateur
                </button>
            </form>
        </div>
    </div>

    <!-- Modifier un utilisateur -->
    <div id="modal-modifier-user" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier-user">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier l'utilisateur</h2>
            <form method="post" action="traitements/user_update.php">
                <input type="hidden" name="id_user" id="edit-id">
                <div class="connexion__zone">
                    <i class='bx bx-user'></i>
                    <input type="text" name="nom" id="edit-nom" class="connexion__champ" placeholder="Nom *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-user'></i>
                    <input type="text" name="prenom" id="edit-prenom" class="connexion__champ" placeholder="Prénom *"
                        required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-envelope'></i>
                    <input type="email" name="email" id="edit-email" class="connexion__champ" placeholder="Email *"
                        required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-id-card'></i>
                    <select name="role" id="edit-role" class="connexion__champ" required>
                        <option value="particulier">Particulier</option>
                        <option value="pro">Professionnel</option>
                        <option value="salarie">Salarié</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <button type="submit" class="connexion__bouton">
                    <i class='bx bx-save'></i> Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <style>
        .alerte {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 1.2rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .alerte--succes {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .alerte--erreur {
            background: #fdecea;
            color: #c62828;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal__contenu {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 520px;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
        }

        .modal__contenu h2 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--police-titre);
            color: var(--texte-sombre);
            font-size: 1.3rem;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--couleur-bordure);
        }

        .modal__contenu h2 i {
            color: var(--premiere-couleur);
            font-size: 1.5rem;
        }

        .modal__fermer {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 1.6rem;
            cursor: pointer;
            color: #aaa;
            line-height: 1;
            transition: color 0.2s, transform 0.2s;
        }

        .modal__fermer:hover {
            color: var(--premiere-couleur);
            transform: scale(1.2);
        }

        .connexion__zone {
            display: grid;
            grid-template-columns: max-content 1fr;
            column-gap: 0.5rem;
            padding: 1rem;
            background-color: var(--fond-clair);
            margin-top: 1rem;
            border-radius: 0.5rem;
            border: 1px solid var(--couleur-bordure);
            transition: border-color 0.2s;
        }

        .connexion__zone:focus-within {
            border-color: var(--premiere-couleur);
        }

        .connexion__zone i {
            font-size: 1.5rem;
            color: var(--premiere-couleur);
            align-self: center;
        }

        .connexion__champ {
            border: none;
            outline: none;
            font-size: var(--taille-texte);
            font-weight: 500;
            color: var(--texte-sombre);
            background-color: transparent;
            width: 100%;
            font-family: var(--police-corps);
        }

        .connexion__champ::placeholder {
            font-size: var(--taille-texte);
            font-family: var(--police-corps);
            color: #999;
        }

        select.connexion__champ,
        textarea.connexion__champ {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-family: var(--police-corps);
            font-size: var(--taille-texte);
        }

        .connexion__bouton {
            display: block;
            width: 100%;
            padding: 1rem;
            margin: 1.5rem 0 0.5rem;
            background-color: var(--premiere-couleur);
            color: #fff;
            font-weight: 600;
            font-family: var(--police-titre);
            text-align: center;
            border-radius: 0.5rem;
            transition: background-color 0.3s, transform 0.2s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .connexion__bouton:hover {
            background-color: var(--premiere-couleur-foncee);
            transform: translateY(-1px);
        }

        .filtre-select {
            padding: 0.5rem 1rem;
            border-radius: 0.6rem;
            border: 2px solid var(--couleur-bordure, #e0e0e0);
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--texte-sombre, #333);
            background: white;
            cursor: pointer;
            outline: none;
            transition: border-color 0.3s;
            min-width: 160px;
        }
        .filtre-select:focus {
            border-color: var(--premiere-couleur, #4caf50);
        }

        .actions-cell {
            display: flex;
            gap: 0.4rem;
        }

        .bouton--admin-action {
            padding: 0.4rem 0.6rem;
            font-size: 0.85rem;
            border-radius: 0.5rem;
        }

        .role-select {
            padding: 0.3rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            font-weight: 600;
            border: 2px solid transparent;
            cursor: pointer;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-family: inherit;
        }
        .role-select:focus {
            border-color: var(--premiere-couleur, #4caf50);
            box-shadow: 0 0 0 3px rgba(76,175,80,0.15);
        }
        .role-select--particulier { background: #e3f2fd; color: #1565c0; }
        .role-select--pro { background: #fff3e0; color: #e65100; }
        .role-select--salarie { background: #e8f5e9; color: #2e7d32; }
        .role-select--admin { background: #fce4ec; color: #c62828; }
    </style>

    <script src="assets/js/main.js"></script>
    <script>
        // Modaux
        function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
        function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

        document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn => {
            btn.addEventListener('click', () => fermerModal(btn.dataset.modal));
        });
        window.addEventListener('click', e => {
            ['modal-creer-user', 'modal-modifier-user'].forEach(id => {
                const m = document.getElementById(id);
                if (e.target === m) fermerModal(id);
            });
        });

        // Bouton créer
        document.getElementById('btn-creer-user')?.addEventListener('click', () => ouvrirModal('modal-creer-user'));

        // Boutons modifier → pré-remplir le formulaire
        document.querySelectorAll('.btn-modifier').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('edit-id').value = btn.dataset.id;
                document.getElementById('edit-nom').value = btn.dataset.nom;
                document.getElementById('edit-prenom').value = btn.dataset.prenom;
                document.getElementById('edit-email').value = btn.dataset.email;
                document.getElementById('edit-role').value = btn.dataset.role;
                ouvrirModal('modal-modifier-user');
            });
        });

        // Boutons supprimer
        document.querySelectorAll('.btn-supprimer').forEach(btn => {
            btn.addEventListener('click', () => {
                const nom = btn.dataset.nom;
                if (confirm('Supprimer l\'utilisateur "' + nom + '" ? Cette action est irréversible.')) {
                    window.location.href = 'traitements/user_delete.php?id=' + encodeURIComponent(btn.dataset.id);
                }
            });
        });

        // Changement de rôle inline
        document.querySelectorAll('.role-select').forEach(select => {
            select.addEventListener('change', () => {
                const id = select.dataset.id;
                const newRole = select.value;
                const oldRole = select.dataset.original;
                if (confirm('Changer le rôle en "' + select.options[select.selectedIndex].text + '" ?')) {
                    window.location.href = 'traitements/user_role.php?id=' + encodeURIComponent(id) + '&role=' + encodeURIComponent(newRole);
                } else {
                    select.value = oldRole;
                }
            });
        });
    </script>
</body>

</html>