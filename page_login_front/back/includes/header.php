<?php $page_courante = basename($_SERVER['PHP_SELF']); ?>

<header class="en-tete admin-header">
    <nav class="nav bd-grid">
        <div>
            <a href="../index.php" class="nav__logo">
                <img src="../assets/img/logo-recyclage.png" alt="UpcycleConnect Admin" class="nav__logo-img">
            </a>
        </div>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__liste">
                <li class="nav__item"><a href="backoffice.php"
                        class="nav__lien <?= $page_courante === 'backoffice.php' ? 'actif' : '' ?>">Dashboard</a></li>
                <li class="nav__item"><a href="users.php"
                        class="nav__lien <?= $page_courante === 'users.php' ? 'actif' : '' ?>">Utilisateurs</a></li>
                <li class="nav__item"><a href="#"
                        class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Annonces</a></li>
                <li class="nav__item"><a href="#"
                        class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Événements</a></li>
                <li class="nav__item"><a href="#"
                        class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Finances</a></li>
                <li class="nav__item"><a href="conteneurs.php"
                        class="nav__lien <?= $page_courante === 'conteneurs.php' ? 'actif' : '' ?>">Conteneurs</a></li>
                <li class="nav__item nav__utilisateur">
                    <div class="nav__profil" id="nav-profil">
                        <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?></span>
                        <img src="assets/img/téléchargement (1).jpg" alt="Admin" class="nav__avatar"
                            onerror="this.src='assets/img/téléchargement (1).jpg'">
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
        min-width: 180px;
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