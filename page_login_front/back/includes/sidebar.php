<?php
$page_courante = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <h2 class="admin-sidebar__titre">Gestion centrale</h2>
    <ul class="admin-sidebar__menu">
        <li class="admin-sidebar__item">
            <a href="backoffice.php" class="admin-sidebar__lien <?= $page_courante === 'backoffice.php' ? 'actif' : '' ?>">
                <i class='bx bx-home-alt'></i> Vue d'ensemble
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="users.php" class="admin-sidebar__lien <?= $page_courante === 'users.php' ? 'actif' : '' ?>">
                <i class='bx bx-user'></i> Utilisateurs
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="professionnels.php" class="admin-sidebar__lien <?= $page_courante === 'professionnels.php' ? 'actif' : '' ?>">
                <i class='bx bx-briefcase'></i> Professionnels
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="objets.php" class="admin-sidebar__lien <?= $page_courante === 'objets.php' ? 'actif' : '' ?>">
                <i class='bx bx-box'></i> Annonces / Objets
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="activites.php" class="admin-sidebar__lien <?= $page_courante === 'activites.php' ? 'actif' : '' ?>">
                <i class='bx bx-calendar-event'></i> Événements / Formations
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="articles.php" class="admin-sidebar__lien <?= $page_courante === 'articles.php' ? 'actif' : '' ?>">
                <i class='bx bx-news'></i> Articles & Conseils
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="transactions.php" class="admin-sidebar__lien <?= $page_courante === 'transactions.php' ? 'actif' : '' ?>">
                <i class='bx bx-credit-card'></i> Transactions
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="abonnements.php" class="admin-sidebar__lien <?= $page_courante === 'abonnements.php' ? 'actif' : '' ?>">
                <i class='bx bx-badge-check'></i> Abonnements
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="conteneurs.php" class="admin-sidebar__lien <?= $page_courante === 'conteneurs.php' ? 'actif' : '' ?>">
                <i class='bx bx-cabinet'></i> Conteneurs / Box
            </a>
        </li>
        <!--<li class="admin-sidebar__item">             pour l'instant pas besoin de cet onglet
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-file'></i> Documents & Codes
            </a>
        </li> -->
        <li class="admin-sidebar__item">
            <a href="projets.php" class="admin-sidebar__lien <?= $page_courante === 'projets.php' ? 'actif' : '' ?>">
                <i class='bx bx-folder-open'></i> Projets upcycling
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="forum.php" class="admin-sidebar__lien <?= $page_courante === 'forum.php' ? 'actif' : '' ?>">
                <i class='bx bx-chat'></i> Forum
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="publicites.php" class="admin-sidebar__lien <?= $page_courante === 'publicites.php' ? 'actif' : '' ?>">
                <i class='bx bx-broadcast'></i> Publicités
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="stats_ia.php" class="admin-sidebar__lien <?= $page_courante === 'stats_ia.php' ? 'actif' : '' ?>">
                <i class='bx bx-brain'></i> Statistiques
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="configuration.php" class="admin-sidebar__lien <?= $page_courante === 'configuration.php' ? 'actif' : '' ?>">
                <i class='bx bx-cog'></i> Configuration
            </a>
        </li>
    </ul>
</aside>
