<?php $page_courante = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
    <h2 class="admin-sidebar__titre">Espace salarié</h2>
    <ul class="admin-sidebar__menu">
        <li class="admin-sidebar__item">
            <a href="dashboard.php" class="admin-sidebar__lien <?= $page_courante === 'dashboard.php' ? 'actif' : '' ?>">
                <i class='bx bx-home-alt'></i> Tableau de bord
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="activites.php" class="admin-sidebar__lien <?= $page_courante === 'activites.php' ? 'actif' : '' ?>">
                <i class='bx bx-calendar-event'></i> Mes activités
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="planning.php" class="admin-sidebar__lien <?= $page_courante === 'planning.php' ? 'actif' : '' ?>">
                <i class='bx bx-calendar-check'></i> Planning
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="articles.php" class="admin-sidebar__lien <?= $page_courante === 'articles.php' ? 'actif' : '' ?>">
                <i class='bx bx-news'></i> Articles & Conseils
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="objets.php" class="admin-sidebar__lien <?= $page_courante === 'objets.php' ? 'actif' : '' ?>">
                <i class='bx bx-box'></i> Validation annonces
            </a>
        </li>
        <li class="admin-sidebar__item">
            <a href="forum.php" class="admin-sidebar__lien <?= $page_courante === 'forum.php' ? 'actif' : '' ?>">
                <i class='bx bx-chat'></i> Modération forum
            </a>
        </li>
    </ul>
</aside>
