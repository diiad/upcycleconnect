<footer class="admin-footer">
    <div class="admin-footer__contenu bd-grid">
        <div class="admin-footer__marque">
            <img src="../assets/img/logo-recyclage.png" alt="UpcycleConnect" class="admin-footer__logo"
                onerror="this.src='../../assets/img/logo-recyclage.png'">
            <p class="admin-footer__desc">Espace salarié<br>
                <span>Accès réservé aux salariés UpcycleConnect</span>
            </p>
        </div>

        <div class="admin-footer__col">
            <h4 class="admin-footer__titre"><i class='bx bx-link'></i> Navigation</h4>
            <ul class="admin-footer__liste">
                <li><a href="dashboard.php"><i class='bx bx-grid-alt'></i> Tableau de bord</a></li>
                <li><a href="activites.php"><i class='bx bx-calendar-event'></i> Mes activités</a></li>
                <li><a href="articles.php"><i class='bx bx-news'></i> Articles</a></li>
                <li><a href="../../traitements/deconnexion.php" class="admin-footer__deco">
                    <i class='bx bx-log-out'></i> Déconnexion
                </a></li>
            </ul>
        </div>

        <div class="admin-footer__col">
            <h4 class="admin-footer__titre"><i class='bx bx-cog'></i> Actions rapides</h4>
            <ul class="admin-footer__liste">
                <li><a href="objets.php"><i class='bx bx-check-shield'></i> Valider des annonces</a></li>
                <li><a href="forum.php"><i class='bx bx-chat'></i> Modérer le forum</a></li>
            </ul>
        </div>
    </div>

    <div class="admin-footer__bas">
        <span>© <?= date('Y') ?> UpcycleConnect — Espace salarié</span>
    </div>
</footer>
