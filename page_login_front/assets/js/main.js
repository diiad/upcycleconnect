const creerCompte = document.getElementById('creer-compte');
const connecter = document.getElementById('connecter');
const connexionForm = document.getElementById('connexion-form');
const creationForm = document.getElementById('creation-form');
const motDePasseOublie = document.getElementById('mot-de-passe-oublie');

const ongletsConnexion = document.querySelectorAll('#connexion-form .connexion__onglet');
const typeUtilisateur = document.getElementById('type-utilisateur');

const ongletsCreation = document.querySelectorAll('#creation-form .connexion__onglet');
const typeInscription = document.getElementById('type-inscription');

function activerOnglet(onglets, champCache, ongletChoisi) {
    onglets.forEach(onglet => {
        onglet.classList.remove('actif');
    });
    ongletChoisi.classList.add('actif');
    champCache.value = ongletChoisi.getAttribute('data-type');
}

if (ongletsConnexion.length > 0 && typeUtilisateur) {
    ongletsConnexion.forEach(onglet => {
        onglet.addEventListener('click', function() {
            activerOnglet(ongletsConnexion, typeUtilisateur, this);
        });
    });
}

if (ongletsCreation.length > 0 && typeInscription) {
    ongletsCreation.forEach(onglet => {
        onglet.addEventListener('click', function() {
            activerOnglet(ongletsCreation, typeInscription, this);
        });
    });
}

if (creerCompte) {
    creerCompte.addEventListener('click', ()=>{
        connexionForm.classList.remove('visible');
        connexionForm.classList.add('cache');
        creationForm.classList.remove('cache');
        creationForm.classList.add('visible');
    });
}

if (connecter) {
    connecter.addEventListener('click', ()=>{
        creationForm.classList.remove('visible');
        creationForm.classList.add('cache');
        connexionForm.classList.remove('cache');
        connexionForm.classList.add('visible');
    });
}

if (motDePasseOublie) {
    motDePasseOublie.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Fonctionnalité "Mot de passe oublié" en cours de développement.');
    });
}

const formulaires = document.querySelectorAll('form');
formulaires.forEach(formulaire => {
    formulaire.addEventListener('submit', (e) => {
        e.preventDefault();
        const formulaireActif = formulaire.classList.contains('visible') ? formulaire : null;
        if (formulaireActif) {
            const type = formulaireActif.querySelector('input[type="hidden"]')?.value || 'non spécifié';
            alert(`Connexion en tant que ${type} simulée.`);
        }
    });
});