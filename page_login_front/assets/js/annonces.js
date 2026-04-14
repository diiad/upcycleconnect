// ============================================================
//  annonces.js — interactions de la page Mes Annonces
// ============================================================

// --- Helpers modaux ---
function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

// Boutons d'ouverture
document.getElementById('btn-deposer-annonce')
    ?.addEventListener('click', () => ouvrirModal('modal-annonce'));
document.getElementById('btn-demande-conteneur')
    ?.addEventListener('click', () => ouvrirModal('modal-conteneur'));

// Fermeture via croix (data-modal)
document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn =>
    btn.addEventListener('click', () => fermerModal(btn.dataset.modal))
);
// Fallback : croix du modal conteneur (pas de data-modal)
document.querySelector('#modal-conteneur .modal__fermer')
    ?.addEventListener('click', () => fermerModal('modal-conteneur'));

// Fermeture en cliquant en dehors du modal
window.addEventListener('click', e => {
    ['modal-annonce', 'modal-conteneur'].forEach(id => {
        const modal = document.getElementById(id);
        if (e.target === modal) fermerModal(id);
    });
});

// --- Champ prix : visible uniquement pour les ventes ---
const selectType = document.getElementById('select-type-transaction');
const zonePrix   = document.getElementById('zone-prix');
selectType?.addEventListener('change', () => {
    zonePrix.style.display = selectType.value === 'vente' ? 'flex' : 'none';
});

// --- Upload d'image : aperçu & drag-and-drop ---
const uploadZone  = document.getElementById('upload-zone');
const inputPhoto  = document.getElementById('input-photo');
const placeholder = document.getElementById('upload-placeholder');
const previewWrap = document.getElementById('upload-preview');
const previewImg  = document.getElementById('preview-img');
const btnSuppr    = document.getElementById('btn-suppr-photo');

// Clic sur la zone → ouvre le sélecteur de fichier
uploadZone?.addEventListener('click', e => {
    if (!e.target.closest('.upload-zone__supprimer')) inputPhoto.click();
});

// Changement de fichier via l'input
inputPhoto?.addEventListener('change', () => {
    if (inputPhoto.files.length) afficherPreview(inputPhoto.files[0]);
});

// Drag & Drop
['dragenter', 'dragover'].forEach(evt =>
    uploadZone?.addEventListener(evt, e => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    })
);
['dragleave', 'drop'].forEach(evt =>
    uploadZone?.addEventListener(evt, e => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
    })
);
uploadZone?.addEventListener('drop', e => {
    const file = e.dataTransfer.files[0];
    if (file?.type.startsWith('image/')) {
        inputPhoto.files = e.dataTransfer.files;
        afficherPreview(file);
    }
});

// Supprimer l'image sélectionnée
btnSuppr?.addEventListener('click', e => {
    e.stopPropagation();
    inputPhoto.value = '';
    previewWrap.style.display = 'none';
    placeholder.style.display = '';
});

function afficherPreview(file) {
    if (file.size > 5 * 1024 * 1024) {
        alert('L\'image ne doit pas dépasser 5 Mo.');
        inputPhoto.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        previewImg.src = e.target.result;
        placeholder.style.display = 'none';
        previewWrap.style.display  = '';
    };
    reader.readAsDataURL(file);
}

// --- Suppression d'une annonce ---
document.querySelectorAll('.bx-trash[data-id]').forEach(btn =>
    btn.addEventListener('click', () => {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')) {
            window.location.href = 'traitements/suppr_objet.php?id=' + encodeURIComponent(btn.dataset.id);
        }
    })
);
