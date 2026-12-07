{{--
    Script unique de l'espace admin : toasts SweetAlert2, modales Bootstrap pilotées par Livewire,
    réinitialisation des formulaires à la fermeture et éditeur Quill partagé.
    Les vues Livewire ne doivent plus enregistrer elles-mêmes « notify », « showDeleteModal » ou
    « hideDeleteModal » (sinon les toasts s'affichent en double).
--}}
<script>
(function () {
    'use strict';

    // Événement Livewire → identifiant de la modale Bootstrap. Ajouter ici toute nouvelle modale.
    var MODALS = {
        Announce: 'announceModal', Contract: 'contractModal', Doc: 'documentModal', Email: 'emailModal',
        Event: 'eventModal', Interview: 'interviewModal', Job: 'jobModal', Meeting: 'meetingModal',
        Message: 'messageModal', Mission: 'missionModal', Page: 'pageModal', Perf: 'performanceModal',
        Post: 'postModal', Project: 'projectModal', Reply: 'replyModal', Resignation: 'resignationModal',
        Resource: 'resourceModal', Staff: 'staffModal', Training: 'trainingModal', View: 'viewCandidateModal',
        Volunteer: 'volunteerModal', Workshop: 'workshopModal', Faq: 'faqModal', User: 'userModal',
        Partner: 'partnerModal'
    };

    // Plus proche ancêtre (soi-même inclus) portant l'attribut wire:id : évite l'échappement CSS du « : ».
    function livewireHost(el) {
        while (el && el.nodeType === 1) {
            if (el.hasAttribute('wire:id')) { return el; }
            el = el.parentElement;
        }
        return null;
    }

    function payloadOf(data) { return Array.isArray(data) ? (data[0] || {}) : (data || {}); }
    function isDark() { return document.documentElement.getAttribute('data-bs-theme') === 'dark'; }

    function showModal(id) {
        var el = document.getElementById(id);
        if (el && window.bootstrap) { window.bootstrap.Modal.getOrCreateInstance(el).show(); }
    }
    function hideModal(id) {
        var el = document.getElementById(id);
        var m = el && window.bootstrap ? window.bootstrap.Modal.getInstance(el) : null;
        if (m) { m.hide(); }
    }

    // Toast unique (le type est normalisé : success | error | warning | info).
    function toast(data) {
        var p = payloadOf(data);
        var icon = ['success', 'error', 'warning', 'info', 'question'].indexOf(p.type) > -1 ? p.type : 'info';
        if (!window.Swal) { return; }
        window.Swal.fire({
            icon: icon, text: p.message || '', toast: true, position: 'top-end',
            timer: icon === 'error' ? 6000 : 3500, timerProgressBar: true, showConfirmButton: false,
            background: isDark() ? '#1E1E2D' : '#fff', color: isDark() ? '#fff' : '#212529'
        });
    }

    function register() {
        if (window.__adminLivewireBound) { return; }
        window.__adminLivewireBound = true;

        Livewire.on('notify', toast);
        Livewire.on('showDeleteModal', function () { showModal('deleteConfirmModal'); });
        Livewire.on('hideDeleteModal', function () { hideModal('deleteConfirmModal'); });
        Object.keys(MODALS).forEach(function (name) {
            Livewire.on('open' + name + 'Modal', function () { showModal(MODALS[name]); });
            Livewire.on('close' + name + 'Modal', function () { hideModal(MODALS[name]); });
        });
    }
    if (window.Livewire) { register(); } else { document.addEventListener('livewire:init', register); }

    // Fermeture d'une modale (croix, Échap, clic extérieur) : le formulaire revient à zéro.
    // Le composant doit exposer la méthode indiquée par data-reset (resetFields). La modale de suppression n'a rien à réinitialiser
    // côté formulaire, mais on libère l'identifiant en attente.
    document.addEventListener('hidden.bs.modal', function (e) {
        var modal = e.target;
        // Opt-in : seules les modales portant data-reset="nomDeMéthode" déclenchent une action serveur
        // ($wire renvoie une fonction pour n'importe quel nom, même inexistant).
        var method = modal && modal.getAttribute ? modal.getAttribute('data-reset') : null;
        if (!method) { return; }
        var host = livewireHost(modal);
        if (!host || !window.Livewire) { return; }
        var component = window.Livewire.find(host.getAttribute('wire:id'));
        // Livewire.find() renvoie déjà l'objet $wire du composant.
        var wire = component;
        if (wire) { wire[method](); }
    });

    // Recherche globale : le champ reçoit le focus à l'ouverture.
    document.addEventListener('shown.bs.modal', function (e) {
        if (e.target && e.target.id === 'searchResultsModal') {
            var input = document.getElementById('globalSearchInput');
            if (input) { input.focus(); }
        }
    });

    // Session expirée (419) ou verrouillée (423) pendant une action Livewire : on recharge pour retomber
    // sur l'écran de connexion / de verrouillage au lieu d'afficher la page d'erreur dans une fenêtre.
    document.addEventListener('livewire:init', function () {
        if (!window.Livewire || !window.Livewire.hook) { return; }
        window.Livewire.hook('request', function (ctx) {
            if (ctx && typeof ctx.fail === 'function') {
                ctx.fail(function (f) {
                    if (f && (f.status === 419 || f.status === 423)) {
                        if (typeof f.preventDefault === 'function') { f.preventDefault(); }
                        window.location.reload();
                    }
                });
            }
        });
    });

    // Éditeur Quill partagé : adminQuill('#quill-editor', { prop: 'content', placeholder: '…', toolbar: [...] }).
    window.adminQuill = function (selector, opts) {
        var host = document.querySelector(selector);
        if (!host || !window.Quill) { return null; }
        var editor = new window.Quill(selector, {
            theme: 'snow', placeholder: opts.placeholder || '',
            modules: { toolbar: opts.toolbar || [['bold', 'italic'], [{ list: 'bullet' }], ['link']] }
        });
        var wireOf = function () {
            var root = livewireHost(host);
            // Livewire.find() renvoie déjà l'objet $wire du composant.
            return root ? window.Livewire.find(root.getAttribute('wire:id')) : null;
        };
        // Quill → Livewire (seulement les saisies de l'utilisateur).
        editor.on('text-change', function (delta, old, source) {
            if (source !== 'user') { return; }
            var w = wireOf();
            if (w) { w.set(opts.prop, editor.root.innerHTML); }
        });
        // Livewire → Quill, et remise à zéro silencieuse à la fermeture de la modale.
        editor.setHtml = function (html) { editor.root.innerHTML = html || ''; };
        editor.clear = function () { editor.setContents([], 'silent'); };
        var modal = host.closest('.modal');
        if (modal) { modal.addEventListener('hidden.bs.modal', function () { editor.clear(); }); }
        return editor;
    };
})();
</script>
