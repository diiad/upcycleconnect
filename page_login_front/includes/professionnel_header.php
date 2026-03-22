<header class="en-tete">
    <nav class="nav bd-grid">
        <div>
            <a href="accueil_professionnel.php" class="nav__logo">
                <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="nav__logo-img">
            </a>
        </div>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__liste">
                <li class="nav__item"><a href="accueil_professionnel.php" class="nav__lien actif">Tableau de bord</a></li>
                <li class="nav__item"><a href="#" class="nav__lien">Annonces</a></li>
                <li class="nav__item"><a href="#" class="nav__lien">Projets</a></li>
                <li class="nav__item"><a href="#" class="nav__lien">Stats</a></li>
                <li class="nav__item"><a href="#" class="nav__lien">Abonnement</a></li>
                <li class="nav__item nav__utilisateur">
                    <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? ''))?></span>
                    <img src="assets/img/avatar-pro.jpg" alt="Profil" class="nav__avatar" onerror="this.src='assets/img/user-default.png'">
                </li>
            </ul>
        </div>

        <div class="nav__toggle" id="nav-toggle">
            <i class='bx bx-menu'></i>
        </div>
    </nav>
</header>