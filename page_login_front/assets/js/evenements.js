const API = 'http://localhost:8080';
const token  = sessionStorage.getItem('token');
const idUser = sessionStorage.getItem('id_user');

// Types d'activités considérés comme des "événements" (hors formations)
const TYPES_EVENEMENTS = ['atelier', 'conference', 'rencontre', 'événement', 'evenement'];

// --- NAV TOGGLE ---
const navToggle = document.getElementById('nav-toggle');
const navMenu   = document.getElementById('nav-menu');
if (navToggle) {
    navToggle.addEventListener('click', () => navMenu.classList.toggle('show'));
}
document.querySelectorAll('.nav__lien').forEach(lien => {
    lien.addEventListener('click', () => navMenu?.classList.remove('show'));
});

// --- INITIALISATION ---
document.addEventListener('DOMContentLoaded', async () => {
    await chargerUtilisateur();
    await chargerTousEvenements();
    setupFiltres();
});

// --- UTILISATEUR : nom dans la nav ---
async function chargerUtilisateur() {
    if (!idUser || !token) return;
    try {
        const user = await httpClient.get(`${API}/users/${idUser}`, { Authorization: `Bearer ${token}` });
        const navNom = document.querySelector('.nav__nom');
        if (navNom) navNom.textContent = `${user.prenom} ${user.nom.toUpperCase()}`;
    } catch (e) {
        console.error('Erreur chargement utilisateur :', e);
    }
}

// --- TOUS LES ÉVÉNEMENTS (activités hors formations) ---
async function chargerTousEvenements() {
    const container = document.getElementById('tous-evenements');
    if (!container) return;

    try {
        const activites = await httpClient.get(`${API}/activites`, { Authorization: `Bearer ${token}` });
        const evenements = activites.filter(a =>
            !a.type_activite || TYPES_EVENEMENTS.includes(a.type_activite.toLowerCase())
        );

        if (evenements.length === 0) {
            container.innerHTML = '<p style="color:#999; padding:1rem;">Aucun événement à venir pour le moment.</p>';
            return;
        }

        container.innerHTML = evenements.map(a => creerCarteEvenement(a)).join('');

        // Boutons S'inscrire
        container.querySelectorAll('.btn-inscrire').forEach(btn => {
            btn.addEventListener('click', () => inscrireEvenement(btn));
        });

    } catch (e) {
        container.innerHTML = '<p style="color:red; padding:1rem;">Impossible de charger les événements.</p>';
        console.error('Erreur événements :', e);
    }
}

// --- INSCRIPTION À UN ÉVÉNEMENT ---
async function inscrireEvenement(btn) {
    const idActivite = btn.dataset.id;
    if (!idActivite || !idUser) { alert('Veuillez vous connecter pour vous inscrire.'); return; }

    try {
        await httpClient.post(`${API}/reservations`, {
            id_user: idUser,
            id_activite: idActivite,
            statut_paiement: 'en_attente',
            date_reservation: new Date().toISOString()
        }, { Authorization: `Bearer ${token}` });

        btn.textContent = 'Inscrit ✓';
        btn.disabled = true;
        btn.classList.remove('bouton--principal');
        btn.classList.add('bouton--secondaire');
    } catch (e) {
        alert('Erreur lors de l\'inscription.');
        console.error('Erreur inscription :', e);
    }
}

// --- FILTRES par type d'activité ---
function setupFiltres() {
    document.querySelectorAll('[data-filtre]').forEach(btn => {
        btn.addEventListener('click', () => {
            // Mise à jour du bouton actif
            document.querySelectorAll('[data-filtre]').forEach(b => b.classList.remove('actif-filtre'));
            btn.classList.add('actif-filtre');

            const filtre = btn.dataset.filtre;
            const cartes = document.querySelectorAll('#tous-evenements .carte');
            cartes.forEach(carte => {
                const type = carte.dataset.type || '';
                carte.style.display = (filtre === 'tout' || type === filtre) ? '' : 'none';
            });
        });
    });
}

// --- UTILITAIRE : construction d'une carte événement ---
function creerCarteEvenement(a) {
    const date  = new Date(a.date_activite);
    const jour  = date.getDate().toString().padStart(2, '0');
    const mois  = date.toLocaleDateString('fr-FR', { month: 'short' }).toUpperCase();
    const heure = date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
    const prix  = a.prix > 0 ? `${a.prix}€` : 'Gratuit';
    const type  = a.type_activite?.toLowerCase() || 'atelier';
    const places = a.capacite_max ? `${a.capacite_max} places` : 'Places disponibles';

    return `
        <article class="carte evenement" data-type="${type}">
            <div class="carte__date">
                <span class="carte__jour">${jour}</span>
                <span class="carte__mois">${mois}</span>
            </div>
            <div class="carte__contenu">
                <h3 class="carte__titre">${a.titre}</h3>
                <p class="carte__info"><i class='bx bx-map-pin'></i> ${a.lieu} - ${heure}</p>
                <p class="carte__info"><i class='bx bx-euro'></i> ${prix}</p>
                <div class="carte__footer">
                    <span class="carte__places">${places}</span>
                    <button class="bouton bouton--petit bouton--principal btn-inscrire"
                            data-id="${a.id_activite}">S'inscrire</button>
                </div>
            </div>
        </article>
    `;
}
