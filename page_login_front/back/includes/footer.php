<footer class="admin-footer">
    <div class="admin-footer__contenu bd-grid">

        <div class="admin-footer__marque">
            <img src="../assets/img/logo-recyclage.png" alt="UpcycleConnect" class="admin-footer__logo"
                onerror="this.src='assets/img/logo-recyclage.png'">
            <p class="admin-footer__desc">Console d'administration<br>
                <span>Accès réservé aux administrateurs</span>
            </p>
        </div>

        <div class="admin-footer__col">
            <h4 class="admin-footer__titre"><i class='bx bx-cog'></i> Outils</h4>
            <ul class="admin-footer__liste">
                <li><a href="#"><i class='bx bx-file-blank'></i> Journal d'audit</a></li>
                <li><a href="#"><i class='bx bx-cloud-download'></i> Sauvegardes</a></li>
                <li><a href="#"><i class='bx bx-code-alt'></i> API</a></li>
            </ul>
        </div>

        <div class="admin-footer__col">
            <h4 class="admin-footer__titre"><i class='bx bx-link'></i> Navigation</h4>
            <ul class="admin-footer__liste">
                <li><a href="backoffice.php"><i class='bx bx-grid-alt'></i> Dashboard</a></li>
                <li><a href="users.php"><i class='bx bx-group'></i> Utilisateurs</a></li>
                <li><a href="../traitements/deconnexion.php" class="admin-footer__deco">
                    <i class='bx bx-log-out'></i> Déconnexion
                </a></li>
            </ul>
        </div>

        <div class="admin-footer__col">
            <h4 class="admin-footer__titre"><i class='bx bx-support'></i> Support</h4>
            <ul class="admin-footer__liste">
                <li><a href="#"><i class='bx bx-envelope'></i> Contacter le support</a></li>
                <li><a href="#"><i class='bx bx-book-open'></i> Documentation</a></li>
            </ul>
        </div>

    </div>

    <div class="admin-footer__bas">
        <span>© <?= date('Y') ?> UpcycleConnect — Accès restreint</span>
    </div>
</footer>

<style>
    .admin-footer {
        background: var(--fond-blanc);
        border-top: 3px solid var(--premiere-couleur);
        margin-top: 3rem;
        padding: 2.5rem 0 0;
    }

    .admin-footer__contenu {
        display: grid;
        grid-template-columns: 1.6fr 1fr 1fr 1fr;
        gap: 2.5rem;
        padding-bottom: 2rem;
    }

    .admin-footer__logo {
        height: 2.2rem;
        width: auto;
        margin-bottom: 0.75rem;
    }

    .admin-footer__desc {
        color: #666;
        font-size: var(--taille-petite);
        line-height: 1.6;
        margin: 0;
    }

    .admin-footer__desc span {
        color: #aaa;
        font-size: 0.8rem;
    }

    .admin-footer__titre {
        font-family: var(--police-titre);
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--premiere-couleur-foncee);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .admin-footer__titre i {
        font-size: 1rem;
    }

    .admin-footer__liste {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .admin-footer__liste a {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        color: #666;
        font-size: var(--taille-petite);
        text-decoration: none;
        transition: color 0.2s, padding-left 0.2s;
    }

    .admin-footer__liste a i {
        font-size: 1rem;
        color: #bbb;
        transition: color 0.2s;
    }

    .admin-footer__liste a:hover {
        color: var(--premiere-couleur);
        padding-left: 4px;
    }

    .admin-footer__liste a:hover i {
        color: var(--premiere-couleur);
    }

    .admin-footer__deco {
        color: #e53935 !important;
    }

    .admin-footer__deco i {
        color: #e53935 !important;
    }

    .admin-footer__deco:hover {
        color: #c62828 !important;
    }

    .admin-footer__bas {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--couleur-bordure);
        background: var(--premiere-couleur-claire);
        font-size: 0.8rem;
        color: #888;
    }

    .admin-footer__version {
        background: var(--premiere-couleur);
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.2rem 0.6rem;
        border-radius: 1rem;
        letter-spacing: 0.05em;
    }

    @media screen and (max-width: 900px) {
        .admin-footer__contenu {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media screen and (max-width: 550px) {
        .admin-footer__contenu {
            grid-template-columns: 1fr;
        }

        .admin-footer__bas {
            flex-direction: column;
            gap: 0.5rem;
            text-align: center;
        }
    }
</style>
