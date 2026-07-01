<?php
session_start();
require_once 'traitements/session_info.php';

$token = $_SESSION['token'] ?? null;

// notifications
$rNotifs = Http::get('http://localhost:8080/notifications', [], $token);
$notifications = is_array($rNotifs['data'] ?? null) ? $rNotifs['data'] : [];

$nb_non_lues = count(array_filter($notifications, fn($n) => empty($n['lu'])));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title><?= __('notif_titre') ?> - UpcycleConnect</title>
    <style>
        .notifications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .btn-marquer-tout {
            background: none; border: none;
            color: var(--premiere-couleur);
            font-weight: 600; cursor: pointer;
        }
        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 0.8rem;
            border: 1px solid var(--couleur-bordure);
            margin-bottom: 0.8rem;
            transition: background 0.2s;
        }
        .notification-item.non-lu {
            background: var(--premiere-couleur-claire);
            border-left: 4px solid var(--premiere-couleur);
        }
        .notification-icon {
            width: 2.5rem; height: 2.5rem;
            border-radius: 50%;
            background: var(--fond-clair);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .notification-icon i { font-size: 1.2rem; color: var(--premiere-couleur); }
        .notification-content { flex: 1; }
        .notification-title { font-weight: 700; margin: 0 0 0.25rem; }
        .notification-message { font-size: 0.85rem; color: #666; margin: 0 0 0.3rem; }
        .notification-date { font-size: 0.7rem; color: #999; }
        .notification-actions { display: flex; gap: 0.5rem; flex-shrink: 0; }
        .btn-notif { background: none; border: none; cursor: pointer; color: #999; font-size: 1.1rem; }
        .btn-notif:hover { color: var(--premiere-couleur); }
        .notification-empty { text-align: center; padding: 3rem; color: #999; }
        .notification-empty i { font-size: 3rem; margin-bottom: 1rem; display: block; }
    </style>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre"><?= __('notif_titre') ?></h1>
                <p><?= __('notif_sous_titre') ?></p>
            </div>
            <i class='bx bx-bell' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <?php if (empty($notifications)): ?>
            <div class="notification-empty">
                <i class='bx bx-bell-off'></i>
                <p><?= __('notif_vide') ?></p>
            </div>
        <?php else: ?>
            <div class="notifications-header">
                <span class="section__badge" id="notif-count">
                    <?= $nb_non_lues ?> <?= $nb_non_lues > 1 ? __('notif_non_lues') : __('notif_non_lue') ?>
                </span>
                <button class="btn-marquer-tout" id="mark-all-read">
                    <i class='bx bx-check-double'></i> <?= __('notif_tout_lire') ?>
                </button>
            </div>

            <div class="accueil__section" id="notifications-list">
                <?php foreach ($notifications as $notif):
                    $lu = !empty($notif['lu']);
                    $icone = match($notif['type'] ?? '') {
                        'validation'  => 'bx-check-circle',
                        'evenement'   => 'bx-calendar-event',
                        'message'     => 'bx-message-dots',
                        'score'       => 'bx-leaf',
                        default       => 'bx-bell',
                    };
                ?>
                    <div class="notification-item <?= $lu ? '' : 'non-lu' ?>" data-id="<?= htmlspecialchars($notif['id_notification'] ?? '') ?>">
                        <div class="notification-icon"><i class='bx <?= $icone ?>'></i></div>
                        <div class="notification-content">
                            <p class="notification-title"><?= htmlspecialchars($notif['titre'] ?? '') ?></p>
                            <p class="notification-message"><?= htmlspecialchars($notif['message'] ?? '') ?></p>
                            <p class="notification-date"><?= htmlspecialchars($notif['date_creation'] ?? '') ?></p>
                        </div>
                        <div class="notification-actions">
                            <button class="btn-notif btn-mark-read" title="<?= __('notif_marquer_lue') ?>"><i class='bx bx-check'></i></button>
                            <button class="btn-notif btn-delete-notif" title="<?= __('notif_supprimer') ?>"><i class='bx bx-trash'></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
    <script>
        const API = 'http://localhost:8080';
        const TOKEN = '<?= htmlspecialchars($_SESSION['token'] ?? '') ?>';

        function updateNotifCount() {
            const unread = document.querySelectorAll('.notification-item.non-lu').length;
            const el = document.getElementById('notif-count');
            if (el) el.textContent = unread + ' non lue' + (unread > 1 ? 's' : '');
        }

        // Marquer une notification comme lue
        document.querySelectorAll('.btn-mark-read').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.notification-item');
                const id   = item.dataset.id;
                fetch(`${API}/notifications/${id}/lu`, {
                    method: 'PUT',
                    headers: { 'Authorization': 'Bearer ' + TOKEN }
                }).then(() => {
                    item.classList.remove('non-lu');
                    updateNotifCount();
                });
            });
        });

        // Supprimer une notification
        document.querySelectorAll('.btn-delete-notif').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.notification-item');
                const id   = item.dataset.id;
                fetch(`${API}/notifications/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + TOKEN }
                }).then(() => {
                    item.remove();
                    updateNotifCount();
                    if (!document.querySelector('.notification-item')) {
                        document.getElementById('notifications-list').innerHTML =
                            '<div class="notification-empty"><i class=\'bx bx-bell-off\'></i><p>Aucune notification pour le moment</p></div>';
                    }
                });
            });
        });

        // Tout marquer lu
        document.getElementById('mark-all-read')?.addEventListener('click', () => {
            document.querySelectorAll('.notification-item.non-lu').forEach(item => {
                fetch(`${API}/notifications/${item.dataset.id}/lu`, {
                    method: 'PUT',
                    headers: { 'Authorization': 'Bearer ' + TOKEN }
                });
                item.classList.remove('non-lu');
            });
            updateNotifCount();
        });
    </script>
</body>
</html>
