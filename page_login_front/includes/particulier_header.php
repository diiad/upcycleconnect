<header class="en-tete">
        <nav class="nav bd-grid">
            <div>
                <a href="accueil_particulier.php" class="nav__logo">
                    <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="nav__logo-img">
                </a>
            </div>

            <div class="nav__menu" id="nav-menu">
                <ul class="nav__liste">
                    <li class="nav__item"><a href="accueil_particulier.php" class="nav__lien actif">Accueil</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Annonces</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Événements</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Conseils</a></li>
                    <li class="nav__item"><a href="#" class="nav__lien">Formations</a></li>
                    <li class="nav__item nav__utilisateur">
                        <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . strtoupper($user['nom'] ?? '')) ?></span>
<img src="assets/img/avatar-particulier.jpg" alt="Profil" class="nav__avatar" onerror="this.src='assets/img/user-default.png'">
</li>
</ul>
</div>

<div class="nav__toggle" id="nav-toggle">
    <i class='bx bx-menu'></i>
</div>
</nav>
</header>