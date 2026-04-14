const API = 'http://localhost:8080';
const token  = sessionStorage.getItem('token');
const idUser = sessionStorage.getItem('id_user');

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
    await chargerFormationsDispo();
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

// --- FORMATIONS DISPONIBLES (activités de type "formation") ---
async function chargerFormationsDispo() {
    const container = document.getElementById('formations-dispo');
    if (!container) return;

    try {
        const activites = await httpClient.get(`${API}/activites`, { Authorization: `Bearer ${token}` });
        const formations = activites.filter(a =>
            a.type_activite?.toLowerCase() === 'formation'
        );

        if (formations.length === 0) {
            container.innerHTML = '<p style="color:#999; padding:1rem;">Aucune formation disponible pour le moment.</p>';
            return;
        }

        container.innerHTML = formations.map(f => creerCarteFormation(f)).join('');

        // Boutons S'inscrire
        container.querySelectorAll('.btn-inscrire').forEach(btn => {
            btn.addEventListener('click', () => inscrireFormation(btn));
        });

    } catch (e) {
        container.innerHTML = '<p style="color:red; padding:1rem;">Impossible de charger les formations.</p>';
        console.error('Erreur formations :', e);
    }
}

// --- INSCRIPTION À UNE FORMATION ---
async function inscrireFormation(btn) {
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
        console.error('Erreur inscription formation :', e);
    }
}

// --- UTILITAIRE : construction d'une carte formation ---
function creerCarteFormation(f) {
    const date  = new Date(f.date_activite);
    const dateStr = date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
    const prix  = f.prix > 0 ? `${f.prix}€` : 'Gratuit';

    return `
        <div class="carte formation">
            <i class='bx bx-certification' style="font-size: 2rem; color: var(--premiere-couleur);"></i>
            <h3>${f.titre}</h3>
            <p>${f.lieu} — débute le ${dateStr}</p>
            <p><i class='bx bx-euro'></i> ${prix}</p>
            <button class="bouton bouton--petit bouton--principal btn-inscrire"
                    data-id="${f.id_activite}">S'inscrire</button>
        </div>
    `;
}
