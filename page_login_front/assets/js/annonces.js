// modals
function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

document.getElementById('btn-deposer-annonce')
    ?.addEventListener('click', () => ouvrirModal('modal-annonce'));

document.getElementById('btn-demande-conteneur')
    ?.addEventListener('click', () => {
        resetModalDepot(null, null);
        ouvrirModal('modal-conteneur');
    });

// croix
document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn =>
    btn.addEventListener('click', () => fermerModal(btn.dataset.modal))
);

// clic dehors
window.addEventListener('click', e => {
    ['modal-annonce', 'modal-conteneur'].forEach(id => {
        const modal = document.getElementById(id);
        if (e.target === modal) fermerModal(id);
    });
});

// depot conteneur
const inputIdObjet      = document.getElementById('depot-id-objet');
const preSelectZone     = document.getElementById('depot-objet-preselect');
const nomObjetAffiche   = document.getElementById('depot-nom-objet');
const zoneSelectObjet   = document.getElementById('zone-select-objet');
const selectObjetDepot  = document.getElementById('select-objet-depot');
const btnConfirmerDepot = document.getElementById('btn-confirmer-depot');

// preselect objet ou pas
function resetModalDepot(idObjet, nomObjet) {
    if (!inputIdObjet) return;

    if (idObjet) {
        // objet connu
        inputIdObjet.value = idObjet;
        if (nomObjetAffiche)   nomObjetAffiche.textContent   = nomObjet ?? '';
        if (preSelectZone)     preSelectZone.style.display   = 'block';
        if (zoneSelectObjet)   zoneSelectObjet.style.display = 'none';
        if (selectObjetDepot)  selectObjetDepot.removeAttribute('required');
        if (btnConfirmerDepot) btnConfirmerDepot.disabled    = false;
    } else {
        // select libre
        inputIdObjet.value = '';
        if (preSelectZone)     preSelectZone.style.display   = 'none';
        if (zoneSelectObjet)   zoneSelectObjet.style.display = 'flex';
        if (selectObjetDepot) {
            selectObjetDepot.value = '';
            selectObjetDepot.setAttribute('required', 'required');
        }
        if (btnConfirmerDepot) btnConfirmerDepot.disabled = true;
    }
}

// choix objet
selectObjetDepot?.addEventListener('change', () => {
    const val = selectObjetDepot.value;
    if (inputIdObjet)      inputIdObjet.value        = val;
    if (btnConfirmerDepot) btnConfirmerDepot.disabled = !val;
});

// btns deposer
document.querySelectorAll('.btn-deposer-conteneur').forEach(btn =>
    btn.addEventListener('click', () => {
        resetModalDepot(btn.dataset.id, btn.dataset.nom);
        ouvrirModal('modal-conteneur');
    })
);

// prix vente
const selectType = document.getElementById('select-type-transaction');
const zonePrix   = document.getElementById('zone-prix');
selectType?.addEventListener('change', () => {
    zonePrix.style.display = selectType.value === 'vente' ? 'flex' : 'none';
});

// preview image
const uploadZone  = document.getElementById('upload-zone');
const inputPhoto  = document.getElementById('input-photo');
const placeholder = document.getElementById('upload-placeholder');
const previewWrap = document.getElementById('upload-preview');
const previewImg  = document.getElementById('preview-img');
const btnSuppr    = document.getElementById('btn-suppr-photo');

uploadZone?.addEventListener('click', e => {
    if (!e.target.closest('.upload-zone__supprimer')) inputPhoto.click();
});

inputPhoto?.addEventListener('change', () => {
    if (inputPhoto.files.length) afficherPreview(inputPhoto.files[0]);
});

// drag drop
['dragenter', 'dragover'].forEach(evt =>
    uploadZone?.addEventListener(evt, e => { e.preventDefault(); uploadZone.classList.add('dragover'); })
);
['dragleave', 'drop'].forEach(evt =>
    uploadZone?.addEventListener(evt, e => { e.preventDefault(); uploadZone.classList.remove('dragover'); })
);
uploadZone?.addEventListener('drop', e => {
    const file = e.dataTransfer.files[0];
    if (file?.type.startsWith('image/')) {
        inputPhoto.files = e.dataTransfer.files;
        afficherPreview(file);
    }
});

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
        previewWrap.style.display = '';
    };
    reader.readAsDataURL(file);
}

// suppr annonce
document.querySelectorAll('.bx-trash[data-id]').forEach(btn =>
    btn.addEventListener('click', () => {
        if (confirm('Supprimer cette annonce ?')) {
            window.location.href = 'traitements/suppr_objet.php?id=' + encodeURIComponent(btn.dataset.id);
        }
    })
);
