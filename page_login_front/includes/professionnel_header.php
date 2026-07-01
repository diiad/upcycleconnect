<?php
$page_courante = basename($_SERVER['PHP_SELF']);
?>
<header class="en-tete">
    <nav class="nav bd-grid">
        <div>
            <a href="accueil_professionnel.php" class="nav__logo">
                <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="nav__logo-img">
            </a>
        </div>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__liste">
                <li class="nav__item">
                    <a href="accueil_professionnel.php" class="nav__lien <?= $page_courante === 'accueil_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_tableau_bord') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="evenements_professionnel.php" class="nav__lien <?= $page_courante === 'evenements_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_evenements') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="formations_professionnel.php" class="nav__lien <?= $page_courante === 'formations_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_formations') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="conseils_professionnel.php" class="nav__lien <?= $page_courante === 'conseils_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_conseils') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="projets_professionnel.php" class="nav__lien <?= $page_courante === 'projets_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_mes_projets') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="forum_professionnel.php" class="nav__lien <?= in_array($page_courante, ['forum_professionnel.php', 'sujet_professionnel.php']) ? 'actif' : '' ?>">
                        <?= __('nav_forum') ?>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="planning_professionnel.php" class="nav__lien <?= $page_courante === 'planning_professionnel.php' ? 'actif' : '' ?>">
                        <?= __('nav_planning') ?>
                    </a>
                </li>
                <li class="nav__item nav__utilisateur">
                    <?php lang_switcher(); ?>
                    <div class="nav__profil" id="nav-profil">
                        <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?></span>
                        <img src="assets/img/avatar-pro.jpg" alt="Profil" class="nav__avatar" onerror="this.src='assets/img/user-default.png'">
                        <i class='bx bx-chevron-down nav__chevron'></i>
                        <div class="nav__dropdown" id="nav-dropdown">
                            <a href="profil_professionnel.php" class="nav__dropdown-item">
                                <i class='bx bx-user-circle'></i> <?= __('nav_mon_profil') ?>
                            </a>
                            <a href="abonnement.php" class="nav__dropdown-item <?= $page_courante === 'abonnement.php' ? 'actif' : '' ?>">
                                <i class='bx bx-crown'></i> Mon abonnement
                            </a>
                            <a href="factures.php" class="nav__dropdown-item <?= $page_courante === 'factures.php' ? 'actif' : '' ?>">
                                <i class='bx bx-receipt'></i> Mes factures
                            </a>
                            <a href="publicites_professionnel.php" class="nav__dropdown-item <?= $page_courante === 'publicites_professionnel.php' ? 'actif' : '' ?>">
                                <i class='bx bx-broadcast'></i> Mes publicités
                            </a>
                            <a href="traitements/deconnexion.php" class="nav__dropdown-item nav__dropdown-item--deco">
                                <i class='bx bx-log-out'></i> <?= __('nav_deconnexion') ?>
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
        color: var(--couleur-rappel, #e53935);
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
