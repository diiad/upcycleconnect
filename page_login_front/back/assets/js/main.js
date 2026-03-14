const navToggle = document.getElementById('nav-toggle');
const navMenu = document.getElementById('nav-menu');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('show');
    });
}

document.querySelectorAll('.validation .bouton--validation, .validation .bouton--refus').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const carte = btn.closest('.carte');
        if (carte) {
            carte.style.transition = 'all 0.3s';
            carte.style.opacity = '0.5';
            setTimeout(() => {
                carte.remove();
                const badge = document.querySelector('.section__badge');
                if (badge) {
                    let count = parseInt(badge.textContent);
                    badge.textContent = isNaN(count) ? '0' : (count - 1) + ' en attente';
                }
            }, 300);
        }
    });
});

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