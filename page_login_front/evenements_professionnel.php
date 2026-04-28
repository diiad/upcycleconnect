<?php
session_start();
require_once 'traitements/session_info.php';

$responseActivites = Http::get('http://localhost:8081/activites', [], $_SESSION['token'] ?? null);
$toutes_activites = $responseActivites['data'] ?? [];
if (!is_array($toutes_activites)) $toutes_activites = [];

$filtre = $_GET['type'] ?? 'tout';
$filtres_valides = ['tout', 'atelier', 'evenement'];
if (!in_array($filtre, $filtres_valides)) $filtre = 'tout';

$evenements = [];
if (is_array($toutes_activites)) {
    foreach ($toutes_activites as $a) {
        $type = strtolower($a['type_activite'] ?? '');
        if ($type === 'formation') continue;
        if ($filtre !== 'tout' && $type !== $filtre) continue;
        $evenements[] = $a;
    }
    usort($evenements, fn($a, $b) =>
        strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0)
    );
}

function formatJourEv(string $date): string { return date('d', strtotime($date)); }
function formatMoisEv(string $date): string { return strtoupper(date_create($date)->format('M')); }
function formatHeureEv(string $date): string { return date('H\hi', strtotime($date)); }

$labels = ['tout' => 'Tous', 'atelier' => 'Ateliers', 'evenement' => 'Événements'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Événements - UpcycleConnect Pro</title>
    <style>
        .calendar-container {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--ombre-carte);
            border: 1px solid var(--couleur-bordure);
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .calendar-nav {
            display: flex;
            gap: 0.5rem;
        }
        .calendar-nav button {
            background: var(--premiere-couleur-claire);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            cursor: pointer;
            font-weight: 600;
            color: var(--premiere-couleur-foncee);
            transition: all 0.2s;
        }
        .calendar-nav button:hover {
            background: var(--premiere-couleur);
            color: #fff;
        }
        .calendar-month-year {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--premiere-couleur-foncee);
        }
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            color: #888;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.25rem;
        }
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            font-weight: 500;
            color: #555;
        }
        .calendar-day:hover {
            background: var(--premiere-couleur-claire);
            transform: scale(1.05);
        }
        .calendar-day--other-month {
            color: #ccc;
        }
        .calendar-day--today {
            background: var(--premiere-couleur);
            color: #fff;
        }
        .calendar-day--today:hover {
            background: var(--premiere-couleur-foncee);
        }
        .calendar-day--has-event {
            position: relative;
        }
        .calendar-day--has-event .event-dot {
            position: absolute;
            bottom: 4px;
            width: 6px;
            height: 6px;
            background: var(--couleur-rappel);
            border-radius: 50%;
        }
        .calendar-day--has-event.calendar-day--today .event-dot {
            background: #fff;
        }
        .calendar-day-number {
            font-size: 0.95rem;
        }
        .calendar-legend {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--couleur-bordure);
            font-size: 0.75rem;
        }
        .calendar-legend span {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .calendar-legend .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--couleur-rappel);
        }
        .modal-calendar {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal-calendar.ouvert {
            display: flex;
            opacity: 1;
        }
        .modal-calendar__contenu {
            background: #fff;
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            transform: scale(0.7);
            transition: transform 0.3s cubic-bezier(0.34, 1.2, 0.64, 1);
        }
        .modal-calendar.ouvert .modal-calendar__contenu {
            transform: scale(1);
        }
        .modal-calendar__entete {
            background: var(--premiere-couleur);
            color: #fff;
            padding: 1rem 1.5rem;
            border-radius: 1rem 1rem 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-calendar__entete h3 {
            margin: 0;
            font-size: 1.1rem;
        }
        .modal-calendar__fermer {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.8rem;
            cursor: pointer;
            line-height: 1;
        }
        .modal-calendar__corps {
            padding: 1.5rem;
        }
        .modal-event-item {
            border-bottom: 1px solid var(--couleur-bordure);
            padding: 1rem 0;
            cursor: pointer;
            transition: background 0.2s;
        }
        .modal-event-item:last-child {
            border-bottom: none;
        }
        .modal-event-item:hover {
            background: var(--premiere-couleur-claire);
            padding-left: 0.5rem;
        }
        .modal-event-titre {
            font-weight: 700;
            color: var(--premiere-couleur-foncee);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .modal-event-info {
            font-size: 0.8rem;
            color: #666;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .modal-event-info i {
            color: var(--premiere-couleur);
        }
        .event-detail-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1100;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .event-detail-modal.ouvert {
            display: flex;
            opacity: 1;
        }
        .event-detail-modal__contenu {
            background: #fff;
            border-radius: 1rem;
            max-width: 550px;
            width: 90%;
            transform: scale(0.7) translateY(50px);
            transition: transform 0.4s cubic-bezier(0.34, 1.2, 0.64, 1);
        }
        .event-detail-modal.ouvert .event-detail-modal__contenu {
            transform: scale(1) translateY(0);
        }
        .event-detail-modal__entete {
            background: linear-gradient(135deg, var(--premiere-couleur), var(--premiere-couleur-foncee));
            color: #fff;
            padding: 1.2rem 1.5rem;
            border-radius: 1rem 1rem 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .event-detail-modal__entete h3 {
            margin: 0;
            font-size: 1.2rem;
        }
        .event-detail-modal__fermer {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.8rem;
            cursor: pointer;
        }
        .event-detail-modal__corps {
            padding: 1.5rem;
        }
        .event-detail-ligne {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .event-detail-ligne i {
            width: 1.5rem;
            color: var(--premiere-couleur);
            font-size: 1.2rem;
        }
        .event-detail-ligne strong {
            width: 100px;
            color: #888;
        }
        .event-detail-description {
            margin-top: 1rem;
            padding: 0.8rem;
            background: var(--fond-clair);
            border-radius: 0.5rem;
            line-height: 1.5;
        }
        @media (max-width: 768px) {
            .calendar-day-number {
                font-size: 0.75rem;
            }
            .calendar-month-year {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <?php if (($_GET['succes'] ?? '') === 'inscrit'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Inscription confirmée !</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de l'inscription.</div>
        <?php elseif (($_GET['erreur'] ?? '') === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Données manquantes.</div>
        <?php endif; ?>

        <div class="calendar-container">
            <div class="calendar-header">
                <div class="calendar-nav">
                    <button id="calendar-prev"><i class='bx bx-chevron-left'></i></button>
                    <button id="calendar-next"><i class='bx bx-chevron-right'></i></button>
                </div>
                <div class="calendar-month-year" id="calendar-month-year"></div>
                <button id="calendar-today" class="bouton bouton--petit">Aujourd'hui</button>
            </div>
            <div class="calendar-weekdays">
                <span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span>
            </div>
            <div class="calendar-days" id="calendar-days"></div>
            <div class="calendar-legend">
                <span><i class="dot"></i> Jours avec événement(s) inscrit</span>
            </div>
        </div>

        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Événements à venir</h2>
                <div class="filtres">
                    <?php foreach ($labels as $val => $label): ?>
                        <a href="?type=<?= $val ?>" class="bouton bouton--petit <?= $filtre === $val ? 'actif-filtre' : '' ?>"><?= $label ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="grille-cartes grille-cartes--trois">
                <?php if (empty($evenements)): ?>
                    <p style="color:#999; padding:1rem;">Aucun événement à venir pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($evenements as $a):
                        $dateStr = $a['date_activite'] ?? '';
                        $type = strtolower($a['type_activite'] ?? '');
                        $prix = ($a['prix'] ?? 0) > 0 ? number_format((float)$a['prix'], 2, ',', '') . ' €' : 'Gratuit';
                        $places = isset($a['capacite_max']) ? (int)$a['capacite_max'] . ' place(s)' : 'Places disponibles';
                    ?>
                        <article class="carte evenement">
                            <div class="carte__date">
                                <span class="carte__jour"><?= $dateStr ? formatJourEv($dateStr) : '--' ?></span>
                                <span class="carte__mois"><?= $dateStr ? formatMoisEv($dateStr) : '---' ?></span>
                            </div>
                            <div class="carte__contenu">
                                <span class="badge-statut <?= $type === 'atelier' ? 'en-cours' : 'dispo' ?>" style="margin-bottom:.5rem;display:inline-block;"><?= ucfirst($type) ?></span>
                                <h3 class="carte__titre"><?= htmlspecialchars($a['titre']) ?></h3>
                                <?php if (!empty($a['description'])): ?>
                                    <p class="carte__info" style="color:#666;font-size:.85rem;margin-bottom:.5rem;"><?= htmlspecialchars(mb_substr($a['description'], 0, 80)) ?></p>
                                <?php endif; ?>
                                <p class="carte__info"><i class='bx bx-map-pin'></i> <?= htmlspecialchars($a['lieu'] ?? 'Lieu non précisé') ?></p>
                                <p class="carte__info"><i class='bx bx-time'></i> <?= $dateStr ? formatHeureEv($dateStr) : 'Heure non précisée' ?></p>
                                <p class="carte__info"><i class='bx bx-euro'></i> <?= $prix ?></p>
                                <div class="carte__footer">
                                    <span class="carte__places"><i class='bx bx-group'></i> <?= $places ?></span>
                                    <form method="post" action="traitements/reservation_create.php">
                                        <input type="hidden" name="id_activite" value="<?= htmlspecialchars($a['id_activite']) ?>">
                                        <input type="hidden" name="retour" value="evenements_professionnel.php">
                                        <button type="submit" class="bouton bouton--petit bouton--principal">S'inscrire</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="modal-calendar" class="modal-calendar">
        <div class="modal-calendar__contenu">
            <div class="modal-calendar__entete">
                <h3><i class='bx bx-calendar-event'></i> Événements du <span id="modal-date-label"></span></h3>
                <button class="modal-calendar__fermer" id="close-modal-calendar">&times;</button>
            </div>
            <div class="modal-calendar__corps" id="modal-calendar-events">
            </div>
        </div>
    </div>

    <div id="event-detail-modal" class="event-detail-modal">
        <div class="event-detail-modal__contenu">
            <div class="event-detail-modal__entete">
                <h3><i class='bx bx-info-circle'></i> Détail de l'événement</h3>
                <button class="event-detail-modal__fermer" id="close-event-detail">&times;</button>
            </div>
            <div class="event-detail-modal__corps" id="event-detail-content">
            </div>
        </div>
    </div>

    <?php require_once 'includes/professionnel_footer.php'; ?>

    <script>
    let currentDate = new Date();
    let userEvents = {};

    fetch('traitements/get_user_events.php')
        .then(res => res.json())
        .then(data => {
            if (data.events) userEvents = data.events;
            renderCalendar();
        })
        .catch(() => renderCalendar());

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const firstDayOfMonth = new Date(year, month, 1);
        const startDayOfWeek = firstDayOfMonth.getDay() === 0 ? 6 : firstDayOfMonth.getDay() - 1;
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const prevMonthDays = new Date(year, month, 0).getDate();
        const today = new Date();
        const isCurrentMonth = today.getFullYear() === year && today.getMonth() === month;

        const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
        document.getElementById('calendar-month-year').innerHTML = `${monthNames[month]} ${year}`;

        let daysHtml = '';
        for (let i = startDayOfWeek - 1; i >= 0; i--) {
            const day = prevMonthDays - i;
            daysHtml += `<div class="calendar-day calendar-day--other-month"><span class="calendar-day-number">${day}</span></div>`;
        }
        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const hasEvent = userEvents[dateStr] && userEvents[dateStr].length > 0;
            const isToday = isCurrentMonth && today.getDate() === day;
            let classes = 'calendar-day';
            if (isToday) classes += ' calendar-day--today';
            if (hasEvent) classes += ' calendar-day--has-event';
            daysHtml += `<div class="${classes}" data-date="${dateStr}"><span class="calendar-day-number">${day}</span>${hasEvent ? '<span class="event-dot"></span>' : ''}</div>`;
        }
        const totalCells = startDayOfWeek + daysInMonth;
        const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
        for (let i = 1; i <= remainingCells; i++) {
            daysHtml += `<div class="calendar-day calendar-day--other-month"><span class="calendar-day-number">${i}</span></div>`;
        }
        document.getElementById('calendar-days').innerHTML = daysHtml;

        document.querySelectorAll('.calendar-day[data-date]').forEach(day => {
            day.addEventListener('click', () => {
                const date = day.dataset.date;
                const events = userEvents[date];
                if (events && events.length > 0) {
                    showEventsModal(date, events);
                }
            });
        });
    }

    function showEventsModal(date, events) {
        const dateObj = new Date(date);
        const formattedDate = dateObj.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        document.getElementById('modal-date-label').innerHTML = formattedDate;

        let html = '';
        events.forEach(event => {
            const eventDate = new Date(event.date_activite);
            const heure = eventDate.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            const typeIcon = event.type_activite === 'formation' ? 'bx-certification' : (event.type_activite === 'atelier' ? 'bx-wrench' : 'bx-calendar-event');
            const typeClass = event.type_activite === 'formation' ? 'formation' : (event.type_activite === 'atelier' ? 'atelier' : 'evenement');
            html += `
                <div class="modal-event-item" data-event='${JSON.stringify(event)}'>
                    <div class="modal-event-titre">
                        <i class='bx ${typeIcon}'></i>
                        <span class="badge-statut ${typeClass}">${event.type_activite}</span>
                        <span>${escapeHtml(event.titre)}</span>
                    </div>
                    <div class="modal-event-info">
                        <span><i class='bx bx-map-pin'></i> ${escapeHtml(event.lieu)}</span>
                        <span><i class='bx bx-time'></i> ${heure}</span>
                        <span><i class='bx bx-euro'></i> ${event.prix > 0 ? event.prix.toFixed(2) + ' €' : 'Gratuit'}</span>
                    </div>
                </div>
            `;
        });
        document.getElementById('modal-calendar-events').innerHTML = html;
        const modal = document.getElementById('modal-calendar');
        modal.classList.add('ouvert');

        document.querySelectorAll('.modal-event-item').forEach(item => {
            item.addEventListener('click', () => {
                const event = JSON.parse(item.dataset.event);
                showEventDetail(event);
                modal.classList.remove('ouvert');
            });
        });
    }

    function showEventDetail(event) {
        const eventDate = new Date(event.date_activite);
        const dateFormatted = eventDate.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const heureFormatted = eventDate.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        const typeIcon = event.type_activite === 'formation' ? 'bx-certification' : (event.type_activite === 'atelier' ? 'bx-wrench' : 'bx-calendar-event');
        const typeClass = event.type_activite === 'formation' ? 'formation' : (event.type_activite === 'atelier' ? 'atelier' : 'evenement');

        let html = `
            <div class="event-detail-ligne">
                <i class='bx ${typeIcon}'></i>
                <strong>Type</strong>
                <span class="badge-statut ${typeClass}">${event.type_activite}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-heading'></i>
                <strong>Titre</strong>
                <span>${escapeHtml(event.titre)}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-calendar'></i>
                <strong>Date</strong>
                <span>${dateFormatted}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-time'></i>
                <strong>Horaire</strong>
                <span>${heureFormatted}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-map-pin'></i>
                <strong>Lieu</strong>
                <span>${escapeHtml(event.lieu)}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-group'></i>
                <strong>Capacité max</strong>
                <span>${event.capacite_max === 'Illimitée' ? 'Illimitée' : event.capacite_max + ' personnes'}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-euro'></i>
                <strong>Prix</strong>
                <span>${event.prix > 0 ? event.prix.toFixed(2) + ' €' : 'Gratuit'}</span>
            </div>
            <div class="event-detail-ligne">
                <i class='bx bx-credit-card'></i>
                <strong>Paiement</strong>
                <span class="badge-statut ${event.statut_paiement === 'paye' ? 'actif' : 'en-cours'}">${event.statut_paiement === 'paye' ? 'Payé' : 'En attente'}</span>
            </div>
        `;
        if (event.description) {
            html += `
                <div class="event-detail-description">
                    <i class='bx bx-align-left'></i> <strong>Description</strong><br>
                    ${escapeHtml(event.description)}
                </div>
            `;
        }
        document.getElementById('event-detail-content').innerHTML = html;
        const modal = document.getElementById('event-detail-modal');
        modal.classList.add('ouvert');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    document.getElementById('calendar-prev').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });
    document.getElementById('calendar-next').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });
    document.getElementById('calendar-today').addEventListener('click', () => {
        currentDate = new Date();
        renderCalendar();
    });
    document.getElementById('close-modal-calendar').addEventListener('click', () => {
        document.getElementById('modal-calendar').classList.remove('ouvert');
    });
    document.getElementById('close-event-detail').addEventListener('click', () => {
        document.getElementById('event-detail-modal').classList.remove('ouvert');
    });
    document.getElementById('modal-calendar').addEventListener('click', (e) => {
        if (e.target === document.getElementById('modal-calendar')) {
            document.getElementById('modal-calendar').classList.remove('ouvert');
        }
    });
    document.getElementById('event-detail-modal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('event-detail-modal')) {
            document.getElementById('event-detail-modal').classList.remove('ouvert');
        }
    });
    </script>
</body>
</html>