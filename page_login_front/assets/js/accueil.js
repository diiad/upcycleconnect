const navToggle = document.getElementById('nav-toggle');
const navMenu = document.getElementById('nav-menu');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('show');
    });
}

const boutons = document.querySelectorAll('.bouton');
boutons.forEach(bouton => {
    bouton.addEventListener('click', (e) => {
        if (bouton.getAttribute('onclick')) return;
        
        e.preventDefault();
        const texteBouton = bouton.textContent.trim();
        console.log(`Action: ${texteBouton} - Fonctionnalité à développer`);
        
        bouton.style.transform = 'scale(0.95)';
        setTimeout(() => {
            bouton.style.transform = 'scale(1)';
        }, 200);
    });
});

const boutonsFavoris = document.querySelectorAll('.carte__favori');
boutonsFavoris.forEach(bouton => {
    bouton.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const icone = bouton.querySelector('i');
        if (icone.classList.contains('bx-heart')) {
            icone.classList.remove('bx-heart');
            icone.classList.add('bxs-heart');
            icone.style.color = 'var(--couleur-rappel)';
        } else {
            icone.classList.remove('bxs-heart');
            icone.classList.add('bx-heart');
            icone.style.color = '';
        }
    });
});

const boutonsValidation = document.querySelectorAll('.bouton--validation, .bouton--refus');
boutonsValidation.forEach(bouton => {
    bouton.addEventListener('click', (e) => {
        e.preventDefault();
        
        const carte = bouton.closest('.carte, .validation, .moderation');
        const typeAction = bouton.classList.contains('bouton--validation') ? 'validé' : 'refusé';
        
        if (carte) {
            carte.style.transition = 'all 0.3s';
            carte.style.opacity = '0.5';
            carte.style.transform = 'scale(0.95)';
            
            setTimeout(() => {
                carte.remove();
                console.log(`Élément ${typeAction} et supprimé`);
                
                mettreAJourCompteurs();
            }, 300);
        }
    });
});

const iconesAction = document.querySelectorAll('.bx-edit-alt, .bx-trash');
iconesAction.forEach(icone => {
    icone.addEventListener('click', (e) => {
        e.preventDefault();
        const action = icone.classList.contains('bx-edit-alt') ? 'modifier' : 'supprimer';
        const ligne = icone.closest('.carte, .conseil-gestion');
        
        if (action === 'modifier') {
            alert('Fonctionnalité de modification à venir');
        } else {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                ligne.style.transition = 'all 0.3s';
                ligne.style.opacity = '0';
                setTimeout(() => ligne.remove(), 300);
            }
        }
    });
});

const boutonsRecuperer = document.querySelectorAll('.objet-liste .bouton');
boutonsRecuperer.forEach(bouton => {
    bouton.addEventListener('click', (e) => {
        e.preventDefault();
        const objet = bouton.closest('.carte');
        const nomObjet = objet.querySelector('h3')?.textContent || 'objet';
        
        if (confirm(`Voulez-vous récupérer ${nomObjet} ?`)) {
            bouton.textContent = 'Réservé';
            bouton.classList.remove('bouton--principal');
            bouton.classList.add('bouton--secondaire');
            bouton.disabled = true;
            
            const badge = objet.querySelector('.badge-statut');
            if (badge) {
                badge.textContent = 'Réservé';
                badge.classList.remove('alerte', 'dispo');
                badge.classList.add('recupere');
            }
        }
    });
});

function mettreAJourCompteurs() {
    const badgeSection = document.querySelector('.section__badge');
    if (badgeSection) {
        const validationsRestantes = document.querySelectorAll('.validation').length;
        badgeSection.textContent = `${validationsRestantes} en attente`;
    }
    
    const kpiAlertes = document.querySelector('.carte--kpi .kpi-valeur');
}

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function() {
        if (!this.src.includes('user-default')) {
            this.style.display = 'none';
            const parent = this.parentElement;
            if (parent && !parent.querySelector('.bx')) {
                const icone = document.createElement('i');
                icone.className = 'bx bx-image-alt';
                icone.style.fontSize = '3rem';
                icone.style.color = 'var(--couleur-bordure)';
                icone.style.padding = '1rem';
                parent.appendChild(icone);
            }
        }
    });
});

document.querySelectorAll('.nav__lien').forEach(lien => {
    lien.addEventListener('click', () => {
        if (navMenu && navMenu.classList.contains('show')) {
            navMenu.classList.remove('show');
        }
    });
});

const barresProgression = document.querySelectorAll('.barre-progression__remplissage');
barresProgression.forEach(barre => {
    const largeur = barre.style.width;
    if (largeur) {
        barre.style.width = '0%';
        setTimeout(() => {
            barre.style.transition = 'width 1s ease-in-out';
            barre.style.width = largeur;
        }, 100);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    console.log('Page chargée - Type d\'utilisateur détecté :', 
        document.body.classList.contains('particulier') ? 'particulier' : 
        document.body.classList.contains('professionnel') ? 'professionnel' : 'salarié');
    
    mettreAJourCompteurs();
});
