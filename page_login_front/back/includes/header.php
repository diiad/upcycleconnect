<?php $page_courante = basename($_SERVER['PHP_SELF']); ?>

<header class="en-tete admin-header">
    <nav class="nav bd-grid">
        <div style="display:flex; align-items:center; gap:.75rem;">
            <a href="backoffice.php" class="nav__logo">
                <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="nav__logo-img"
                     onerror="this.src='../assets/img/logo-recyclage.png'">
            </a>
            <span class="admin-badge">Admin</span>
        </div>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__liste">
                <li class="nav__item">
                    <a href="backoffice.php" class="nav__lien <?= $page_courante === 'backoffice.php' ? 'actif' : '' ?>">
                        <i class='bx bx-home-alt'></i> Dashboard
                    </a>
                </li>
                <li class="nav__item">
                    <a href="users.php" class="nav__lien <?= $page_courante === 'users.php' ? 'actif' : '' ?>">
                        <i class='bx bx-group'></i> Utilisateurs
                    </a>
                </li>
                <li class="nav__item">
                    <a href="objets.php" class="nav__lien <?= $page_courante === 'objets.php' ? 'actif' : '' ?>">
                        <i class='bx bx-box'></i> Annonces
                    </a>
                </li>
                <li class="nav__item">
                    <a href="activites.php" class="nav__lien <?= $page_courante === 'activites.php' ? 'actif' : '' ?>">
                        <i class='bx bx-calendar-event'></i> Événements
                    </a>
                </li>
                <li class="nav__item">
                    <a href="transactions.php" class="nav__lien <?= $page_courante === 'transactions.php' ? 'actif' : '' ?>">
                        <i class='bx bx-credit-card'></i> Finances
                    </a>
                </li>
                <li class="nav__item">
                    <a href="conteneurs.php" class="nav__lien <?= $page_courante === 'conteneurs.php' ? 'actif' : '' ?>">
                        <i class='bx bx-cabinet'></i> Conteneurs
                    </a>
                </li>
                <li class="nav__item">
                    <a href="langues.php" class="nav__lien <?= $page_courante === 'langues.php' ? 'actif' : '' ?>">
                        <i class='bx bx-globe'></i> Traductions
                    </a>
                </li>
                <li class="nav__item">
                    <a href="notifications.php" class="nav__lien <?= $page_courante === 'notifications.php' ? 'actif' : '' ?>">
                        <i class='bx bx-bell'></i> Notifications
                    </a>
                </li>
                <li class="nav__item nav__utilisateur">
                    <div class="nav__profil" id="nav-profil">
                        <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?></span>
                        <img src="assets/img/user-default.png" alt="Admin" class="nav__avatar"
                             onerror="this.src='../assets/img/user-default.png'">
                        <i class='bx bx-chevron-down nav__chevron'></i>
                        <div class="nav__dropdown" id="nav-dropdown">
                            <a href="../traitements/deconnexion.php" class="nav__dropdown-item nav__dropdown-item--deco">
                                <i class='bx bx-log-out'></i> Déconnexion
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>

        <div class="nav__toggle" id="nav-toggle">
            <i class='bx bx-menu'></i>
        </div>
    </nav>
</header>

<style>
    .admin-badge {
        display: inline-flex;
        align-items: center;
        padding: .2rem .6rem;
        background: var(--couleur-admin-fonce, #1e3a5f);
        color: #fff;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .nav__profil {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        padding: 0.3rem 0.5rem;
        border-radius: 2rem;
        transition: background 0.3s;
    }
    .nav__profil:hover {
        background: var(--premiere-couleur-claire, #e8f5e9);
    }
    .nav__chevron {
        font-size: 1rem;
        color: #999;
        transition: transform 0.3s;
    }
    .nav__profil.ouvert .nav__chevron {
        transform: rotate(180deg);
    }
    .nav__dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 0.5rem);
        right: 0;
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        min-width: 190px;
        overflow: hidden;
        z-index: 200;
        border: 1px solid var(--couleur-bordure, #e0e0e0);
    }
    .nav__profil.ouvert .nav__dropdown {
        display: block;
        animation: dropdownFade 0.2s ease;
    }
    @keyframes dropdownFade {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .nav__dropdown-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.75rem 1rem;
        color: var(--texte-sombre, #333);
        font-weight: 500;
        font-size: 0.9rem;
        transition: background 0.2s;
        text-decoration: none;
    }
    .nav__dropdown-item:hover {
        background: var(--fond-clair, #f5f5f5);
    }
    .nav__dropdown-separateur {
        height: 1px;
        background: var(--couleur-bordure, #e0e0e0);
        margin: 0 .75rem;
    }
    .nav__dropdown-item--deco {
        color: #e53935;
    }
    .nav__dropdown-item--deco:hover {
        background: #fdecea;
    }
</style>

<script>
    (function() {
        const profil = document.getElementById('nav-profil');
        if (!profil) return;
        profil.addEventListener('click', (e) => {
            e.stopPropagation();
            profil.classList.toggle('ouvert');
        });
        document.addEventListener('click', () => {
            profil.classList.remove('ouvert');
        });
    })();
</script>
