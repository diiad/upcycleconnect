// menu mobile
const navToggle = document.getElementById('nav-toggle');
const navMenu   = document.getElementById('nav-menu');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('show');
    });
}

// ferme menu au clic
document.querySelectorAll('.nav__lien').forEach(lien => {
    lien.addEventListener('click', () => {
        if (navMenu) navMenu.classList.remove('show');
    });
});

// img cassées
document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function () {
        if (!this.src.includes('user-default')) {
            this.style.display = 'none';
        }
    });
});
