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
                <li class="nav__item"><a href="index.html" class="nav__lien <?= $page_courante === 'backoffice.php' ? 'actif' : '' ?>">Dashboard</a></li>
                <li class="nav__item"><a href="#" class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Utilisateurs</a></li>
                <li class="nav__item"><a href="#" class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Annonces</a></li>
                <li class="nav__item"><a href="#" class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Événements</a></li>
                <li class="nav__item"><a href="#" class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Finances</a></li>
                <li class="nav__item"><a href="#" class="nav__lien <?= $page_courante === 'index.php' ? 'actif' : '' ?>">Conteneurs</a></li>
                <li class="nav__item nav__utilisateur">
                    <span class="nav__nom"><?= htmlspecialchars(($user['prenom'] ?? '')) ?></span>
                    <img src="assets/img/téléchargement (1).jpg" alt="Admin" class="nav__avatar" onerror="this.src='assets/img/téléchargement (1).jpg'">
                </li>
            </ul>
        </div>

        <div class="nav__toggle" id="nav-toggle">
            <i class='bx bx-menu'></i>
        </div>
    </nav>
</header>