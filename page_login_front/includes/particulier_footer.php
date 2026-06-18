<footer class="part-footer">
    <div class="part-footer__contenu bd-grid">

        <div class="part-footer__marque">
            <img src="assets/img/logo-recyclage.png" alt="UpcycleConnect" class="part-footer__logo"
                onerror="this.src='assets/img/user-default.png'">
            <p class="part-footer__desc"><?= __('footer_desc') ?></p>
            <p class="part-footer__slogan"><?= __('footer_slogan') ?></p>
            <div class="part-footer__social">
                <a href="#" aria-label="Facebook"><i class='bx bxl-facebook'></i></a>
                <a href="#" aria-label="Instagram"><i class='bx bxl-instagram'></i></a>
                <a href="#" aria-label="LinkedIn"><i class='bx bxl-linkedin'></i></a>
                <a href="#" aria-label="Twitter"><i class='bx bxl-twitter'></i></a>
            </div>
        </div>

        <div class="part-footer__col">
            <h4 class="part-footer__titre"><?= __('footer_navigation') ?></h4>
            <ul class="part-footer__liste">
                <li><a href="accueil_particulier.php"><i class='bx bx-home-alt'></i> <?= __('nav_accueil') ?></a></li>
                <li><a href="annonces_particulier.php"><i class='bx bx-purchase-tag'></i> <?= __('nav_annonces') ?></a></li>
                <li><a href="evenements_particulier.php"><i class='bx bx-calendar-event'></i> <?= __('nav_evenements') ?></a></li>
                <li><a href="formations_particulier.php"><i class='bx bx-book-reader'></i> <?= __('nav_formations') ?></a></li>
                <li><a href="conseils_particulier.php"><i class='bx bx-bulb'></i> <?= __('nav_conseils') ?></a></li>
            </ul>
        </div>

        <div class="part-footer__col">
            <h4 class="part-footer__titre"><?= __('footer_a_propos') ?></h4>
            <ul class="part-footer__liste">
                <li><a href="qui_sommes_nous.php"><i class='bx bx-info-circle'></i> <?= __('footer_qui_sommes_nous') ?></a></li>
                <li><a href="contact.php"><i class='bx bx-envelope'></i> <?= __('footer_contact') ?></a></li>
                <li><a href="#"><i class='bx bx-file-blank'></i> <?= __('footer_mentions') ?></a></li>
                <li><a href="#"><i class='bx bx-shield-alt-2'></i> <?= __('footer_cgu') ?></a></li>
                <li><a href="#"><i class='bx bx-lock-alt'></i> <?= __('footer_confidentialite') ?></a></li>
            </ul>
        </div>

        <div class="part-footer__col">
            <h4 class="part-footer__titre"><?= __('footer_mon_compte') ?></h4>
            <ul class="part-footer__liste">
                <li><a href="annonces_particulier.php"><i class='bx bx-purchase-tag-alt'></i> <?= __('footer_mes_annonces') ?></a></li>
                <li><a href="#"><i class='bx bx-star'></i> <?= __('footer_mes_favoris') ?></a></li>
                <li><a href="upcycling_score.php"><i class='bx bx-trophy'></i> <?= __('footer_mon_score') ?></a></li>
                <li><a href="traitements/deconnexion.php" class="part-footer__deco"><i class='bx bx-log-out'></i> <?= __('nav_deconnexion') ?></a></li>
            </ul>
        </div>

    </div>

    <div class="part-footer__bas">
        <span>© <?= date('Y') ?> UpcycleConnect — <?= __('footer_droits') ?></span>
        <span class="part-footer__eco"><i class='bx bx-leaf'></i> <?= __('footer_eco') ?></span>
    </div>
</footer>

<style>
    .part-footer {
        background: linear-gradient(160deg, #1B5E20 0%, #2E7D32 60%, #388E3C 100%);
        color: #e8f5e9;
        margin-top: 4rem;
        padding: 3rem 0 0;
    }

    .part-footer__contenu {
        display: grid;
        grid-template-columns: 1.8fr 1fr 1fr 1fr;
        gap: 2.5rem;
        padding-bottom: 2.5rem;
    }

    .part-footer__logo {
        height: 2.4rem;
        width: auto;
        margin-bottom: 0.75rem;
        filter: brightness(0) invert(1);
    }

    .part-footer__desc {
        font-weight: 600;
        font-size: 0.95rem;
        color: #c8e6c9;
        margin: 0 0 0.4rem;
    }

    .part-footer__slogan {
        font-size: 0.82rem;
        color: #a5d6a7;
        line-height: 1.6;
        margin: 0 0 1.25rem;
    }

    .part-footer__social {
        display: flex;
        gap: 0.6rem;
    }

    .part-footer__social a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.2rem;
        height: 2.2rem;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
        color: #e8f5e9;
        font-size: 1.1rem;
        transition: background 0.2s, transform 0.2s;
        text-decoration: none;
    }

    .part-footer__social a:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }

    .part-footer__titre {
        font-family: var(--police-titre);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #a5d6a7;
        margin-bottom: 1rem;
    }

    .part-footer__liste {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .part-footer__liste a {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        color: #c8e6c9;
        font-size: 0.88rem;
        text-decoration: none;
        transition: color 0.2s, padding-left 0.2s;
    }

    .part-footer__liste a i {
        font-size: 1rem;
        color: #81c784;
        transition: color 0.2s;
    }

    .part-footer__liste a:hover {
        color: #ffffff;
        padding-left: 4px;
    }

    .part-footer__liste a:hover i {
        color: #ffffff;
    }

    .part-footer__deco {
        color: #ef9a9a !important;
    }

    .part-footer__deco i {
        color: #ef9a9a !important;
    }

    .part-footer__deco:hover {
        color: #ffcdd2 !important;
    }

    .part-footer__bas {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(0, 0, 0, 0.2);
        font-size: 0.8rem;
        color: #a5d6a7;
    }

    .part-footer__eco {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-style: italic;
    }

    .part-footer__eco i {
        color: #81c784;
        font-size: 1rem;
    }

    @media screen and (max-width: 900px) {
        .part-footer__contenu {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media screen and (max-width: 550px) {
        .part-footer__contenu {
            grid-template-columns: 1fr;
        }

        .part-footer__bas {
            flex-direction: column;
            gap: 0.5rem;
            text-align: center;
        }
    }
</style>
