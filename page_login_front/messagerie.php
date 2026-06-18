<?php
session_start();
require_once 'traitements/session_info.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Messagerie - UpcycleConnect</title>
    <style>
        .messagerie-container {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 0;
            background: white;
            border-radius: 1rem;
            border: 1px solid var(--couleur-bordure);
            overflow: hidden;
            min-height: 600px;
        }
        .conversations-list {
            border-right: 1px solid var(--couleur-bordure);
            background: var(--fond-clair);
        }
        .conversations-header {
            padding: 1rem;
            border-bottom: 1px solid var(--couleur-bordure);
            background: white;
        }
        .conversations-header input {
            width: 100%;
            padding: 0.6rem 1rem;
            border: 1px solid var(--couleur-bordure);
            border-radius: 2rem;
            outline: none;
            box-sizing: border-box;
        }
        .conversation-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1rem;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid var(--couleur-bordure);
        }
        .conversation-item:hover { background: white; }
        .conversation-item.active {
            background: var(--premiere-couleur-claire);
            border-left: 3px solid var(--premiere-couleur);
        }
        .conv-avatar {
            width: 3rem; height: 3rem;
            border-radius: 50%;
            background: var(--premiere-couleur);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 1.1rem;
            flex-shrink: 0;
        }
        .conv-info { flex: 1; min-width: 0; }
        .conv-nom { font-weight: 700; margin: 0 0 0.2rem; }
        .conv-dernier { font-size: 0.75rem; color: #888; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .conv-date { font-size: 0.7rem; color: #999; flex-shrink: 0; }
        .conv-badge {
            background: var(--premiere-couleur); color: white;
            border-radius: 1rem; padding: 0.15rem 0.5rem;
            font-size: 0.7rem; font-weight: 600;
        }
        .chat-area { display: flex; flex-direction: column; height: 100%; min-height: 600px; }
        .chat-header {
            padding: 1rem; border-bottom: 1px solid var(--couleur-bordure);
            display: flex; align-items: center; gap: 0.8rem; background: white;
        }
        .chat-messages {
            flex: 1; padding: 1rem; overflow-y: auto;
            display: flex; flex-direction: column; gap: 1rem;
            background: #f9f9f9; max-height: 460px;
        }
        .message-bubble {
            max-width: 70%; padding: 0.8rem 1rem;
            border-radius: 1rem; position: relative;
        }
        .message-bubble.reçu {
            background: white; border: 1px solid var(--couleur-bordure);
            align-self: flex-start; border-bottom-left-radius: 0.2rem;
        }
        .message-bubble.envoyé {
            background: var(--premiere-couleur); color: white;
            align-self: flex-end; border-bottom-right-radius: 0.2rem;
        }
        .message-bubble.envoyé .message-heure { color: rgba(255,255,255,0.7); }
        .message-texte { margin: 0; font-size: 0.9rem; }
        .message-heure { font-size: 0.65rem; margin-top: 0.3rem; display: block; color: #999; }
        .chat-input {
            padding: 1rem; border-top: 1px solid var(--couleur-bordure);
            display: flex; gap: 0.5rem; background: white;
        }
        .chat-input input {
            flex: 1; padding: 0.8rem;
            border: 1px solid var(--couleur-bordure);
            border-radius: 2rem; outline: none;
        }
        .btn-send {
            background: var(--premiere-couleur); color: white;
            border: none; border-radius: 2rem; padding: 0 1.5rem; cursor: pointer;
        }
        .alerte-info {
            background: #fff3e0; color: #e65100;
            border: 1px solid #ffcc80; border-radius: 0.75rem;
            padding: 0.9rem 1.25rem; margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .messagerie-container { grid-template-columns: 1fr; }
            .conversations-list { display: none; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre"><?= __('msg_titre') ?></h1>
                <p><?= __('msg_sous_titre') ?></p>
            </div>
            <i class='bx bx-message-rounded-dots' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <div class="alerte-info">
            <i class='bx bx-info-circle' style="font-size:1.4rem; flex-shrink:0;"></i>
            <span><?= __('msg_en_dev') ?></span>
        </div>

        <div class="messagerie-container">
            <div class="conversations-list">
                <div class="conversations-header">
                    <input type="text" placeholder="<?= __('msg_rechercher') ?>">
                </div>
                <div class="conversation-item active">
                    <div class="conv-avatar"><?= strtoupper(mb_substr($user['prenom'] ?? 'U', 0, 1)) ?>S</div>
                    <div class="conv-info">
                        <p class="conv-nom">Sophie M.</p>
                        <p class="conv-dernier">Merci pour votre réponse !</p>
                    </div>
                    <div class="conv-date">10:30</div>
                    <span class="conv-badge">2</span>
                </div>
                <div class="conversation-item">
                    <div class="conv-avatar">PL</div>
                    <div class="conv-info">
                        <p class="conv-nom">Pierre L.</p>
                        <p class="conv-dernier">Quand pouvez-vous récupérer l'objet ?</p>
                    </div>
                    <div class="conv-date">Hier</div>
                </div>
                <div class="conversation-item">
                    <div class="conv-avatar">CE</div>
                    <div class="conv-info">
                        <p class="conv-nom">Claire E.</p>
                        <p class="conv-dernier">Super, je suis intéressée !</p>
                    </div>
                    <div class="conv-date">Hier</div>
                </div>
            </div>

            <div class="chat-area">
                <div class="chat-header">
                    <div class="conv-avatar" style="width:2.5rem; height:2.5rem; font-size:0.9rem;">
                        <?= strtoupper(mb_substr($user['prenom'] ?? 'U', 0, 1)) ?>S
                    </div>
                    <div>
                        <p class="conv-nom" style="margin:0;">Sophie M.</p>
                        <p style="font-size:0.7rem; color:#888; margin:0;"><?= __('msg_apercu') ?></p>
                    </div>
                </div>
                <div class="chat-messages" id="chat-messages">
                    <div class="message-bubble reçu">
                        <p class="message-texte">Bonjour ! Je suis intéressée par votre table basse.</p>
                        <span class="message-heure">10:15</span>
                    </div>
                    <div class="message-bubble envoyé">
                        <p class="message-texte">Bonjour, oui elle est toujours disponible !</p>
                        <span class="message-heure">10:20</span>
                    </div>
                    <div class="message-bubble reçu">
                        <p class="message-texte">Parfait, quel est le prix ?</p>
                        <span class="message-heure">10:22</span>
                    </div>
                    <div class="message-bubble envoyé">
                        <p class="message-texte">40€, elle est en très bon état, poncée et vernie.</p>
                        <span class="message-heure">10:25</span>
                    </div>
                </div>
                <div class="chat-input">
                    <input type="text" placeholder="<?= __('msg_input_ph') ?>" id="message-input" disabled>
                    <button class="btn-send" id="send-message" disabled><i class='bx bx-send'></i></button>
                </div>
            </div>
        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
    <script>
        document.querySelectorAll('.conversation-item').forEach(conv => {
            conv.addEventListener('click', () => {
                document.querySelectorAll('.conversation-item').forEach(c => c.classList.remove('active'));
                conv.classList.add('active');
            });
        });
    </script>
</body>
</html>
