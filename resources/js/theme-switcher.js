// Gestion des thèmes DSFR (clair/sombre/système)
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('fr-theme-modal');
    const radios = document.querySelectorAll('input[name="fr-radios-theme"]');
    const themeButton = document.querySelector('[aria-controls="fr-theme-modal"]');
    const closeButton = modal?.querySelector('.fr-btn--close');
    
    // Fonction pour obtenir le thème actuel
    function getCurrentTheme() {
        return localStorage.getItem('scheme') || 'system';
    }
    
    // Fonction pour appliquer le thème
    function applyTheme(theme) {
        const root = document.documentElement;
        
        if (theme === 'light') {
            root.setAttribute('data-fr-theme', 'light');
            root.style.colorScheme = 'light';
            localStorage.setItem('scheme', 'light');
        } else if (theme === 'dark') {
            root.setAttribute('data-fr-theme', 'dark');
            root.style.colorScheme = 'dark';
            localStorage.setItem('scheme', 'dark');
        } else {
            // Système
            root.removeAttribute('data-fr-theme');
            root.setAttribute('data-fr-scheme', 'system');
            
            // Appliquer selon les préférences système
            if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                root.style.colorScheme = 'dark';
            } else {
                root.style.colorScheme = 'light';
            }
            
            localStorage.setItem('scheme', 'system');
        }
    }
    
    // Initialiser le thème au chargement
    const currentTheme = getCurrentTheme();
    applyTheme(currentTheme);
    
    // Cocher le bon radio bouton
    radios.forEach(radio => {
        if (radio.value === currentTheme) {
            radio.checked = true;
        }
    });
    
    // Gérer les changements de thème
    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                applyTheme(this.value);
            }
        });
    });
    
    // Ouvrir la modale
    themeButton?.addEventListener('click', function() {
        modal?.showModal();
        modal?.classList.add('fr-modal--opened');
        document.body.style.overflow = 'hidden';
    });
    
    // Fermer la modale
    function closeModal() {
        modal?.close();
        modal?.classList.remove('fr-modal--opened');
        document.body.style.overflow = '';
    }
    
    closeButton?.addEventListener('click', closeModal);
    
    // Fermer la modale en cliquant à l'extérieur
    modal?.addEventListener('click', function(e) {
        const modalContent = modal.querySelector('.fr-modal__body');
        if (!modalContent?.contains(e.target)) {
            closeModal();
        }
    });
    
    // Fermer avec Escape
    modal?.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
    
    // Écouter les changements de préférences système
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
        if (getCurrentTheme() === 'system') {
            applyTheme('system');
        }
    });
});
