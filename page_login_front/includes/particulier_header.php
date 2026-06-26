<?php
$page_courante = basename($_SERVER['PHP_SELF']);
?>
<header class="en-tete">
    <nav class="nav bd-grid">
        <div>
            <a href="accueil_particulier.php" class="nav__logo">
                <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="nav__logo-img">
            </a>
        </div>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__liste">
                <li class="nav__item"><a href="accueil_particulier.php" class="nav__lien <?= $page_courante === 'accueil_particulier.php' ? 'actif' : '' ?>"><?= __('nav_accueil') ?></a></li>
                <li class="nav__item"><a href="annonces_particulier.php" class="nav__lien <?= $page_courante === 'annonces_particulier.php' ? 'actif' : '' ?>"><?= __('nav_annonces') ?></a></li>
                <li class="nav__item"><a href="evenements_particulier.php" class="nav__lien <?= $page_courante === 'evenements_particulier.php' ? 'actif' : '' ?>"><?= __('nav_evenements') ?></a></li>
                <li class="nav__item"><a href="formations_particulier.php" class="nav__lien <?= $page_courante === 'formations_particulier.php' ? 'actif' : '' ?>"><?= __('nav_formations') ?></a></li>
                <li class="nav__item"><a href="conseils_particulier.php" class="nav__lien <?= $page_courante === 'conseils_particulier.php' ? 'actif' : '' ?>"><?= __('nav_conseils') ?></a></li>
                <li class="nav__item"><a href="projets_particulier.php" class="nav__lien <?= $page_courante === 'projets_particulier.php' ? 'actif' : '' ?>"><?= __('nav_projets_pros') ?></a></li>
                <li class="nav__item"><a href="forum_particulier.php" class="nav__lien <?= $page_courante === 'forum_particulier.php' || $page_courante === 'sujet_particulier.php' ? 'actif' : '' ?>"><?= __('nav_forum') ?></a></li>
                <li class="nav__item"><a href="planning_particulier.php" class="nav__lien <?= $page_courante === 'planning_particulier.php' ? 'actif' : '' ?>"><?= __('nav_planning') ?></a></li>
                <li class="nav__item nav__utilisateur">
                    <?php lang_switcher(); ?>
                    <div class="nav__profil" id="nav-profil">
                        <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?></span>
                        <img src="assets/img/avatar-particulier.jpg" alt="Profil" class="nav__avatar" onerror="this.src='assets/img/user-default.png'">
                        <i class='bx bx-chevron-down nav__chevron'></i>
                        <div class="nav__dropdown" id="nav-dropdown">
                            <a href="profil_particulier.php" class="nav__dropdown-item <?= $page_courante === 'profil_particulier.php' ? 'actif' : '' ?>">
                                <i class='bx bx-user-circle'></i> <?= __('nav_mon_profil') ?>
                            </a>
                            <a href="notifications.php" class="nav__dropdown-item <?= $page_courante === 'notifications.php' ? 'actif' : '' ?>">
                                <i class='bx bx-bell'></i> <?= 'notifications' ?>
                            </a>
                            <a href="messagerie.php" class="nav__dropdown-item <?= $page_courante === 'messagerie.php' ? 'actif' : '' ?>">
                                <i class='bx bx-message-dots'></i> <?='messagerie' ?>
                            </a>
                            <a href="upcycling_score.php" class="nav__dropdown-item <?= $page_courante === 'upcycling_score.php' ? 'actif' : '' ?>">
                                <i class='bx bx-leaf'></i> Mon score upcycling
                            </a>
                            <div style="height:1px;background:#eee;margin:0 .75rem;"></div>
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