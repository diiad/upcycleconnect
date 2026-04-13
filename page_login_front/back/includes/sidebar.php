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
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-briefcase'></i> Professionnels
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-box'></i> Annonces / Objets
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-calendar-event'></i> Événements / Formations
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-credit-card'></i> Transactions & Abonnements
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="conteneurs.php" class="admin-sidebar__lien <?= $page_courante === 'conteneurs.php' ? 'actif' : '' ?>">
                <i class='bx bx-cabinet'></i> Conteneurs / Box
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-file'></i> Documents & Codes
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="#" class="admin-sidebar__lien">
                <i class='bx bx-cog'></i> Configuration
            </a>
        </li>
    </ul>
</aside>
