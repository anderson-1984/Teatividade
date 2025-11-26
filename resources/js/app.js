/**
 * ============================================================
 * JS e CSS base do AdminLTE 3 (modo local, sem CDN)
 * ============================================================
 */

// ✅ PRIMEIRO: Importar jQuery e expor globalmente
import jQuery from 'jquery';
globalThis.jQuery = jQuery;
globalThis.$ = jQuery;
window.jQuery = jQuery;
window.$ = jQuery;

// CSS imports - AdminLTE e dependências PRIMEIRO
import 'bootstrap/dist/css/bootstrap.min.css';
import 'admin-lte/dist/css/adminlte.min.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'overlayscrollbars/css/OverlayScrollbars.min.css';
import 'icheck-bootstrap/icheck-bootstrap.min.css';
import 'daterangepicker/daterangepicker.css';

// ✅ IMPORTANTE: CSS customizado POR ÚLTIMO para sobrescrever AdminLTE
import '../css/app.css';

// Carregar Popper.js (necessário para Bootstrap)
import 'popper.js';

// Bootstrap
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// AdminLTE
import 'admin-lte/dist/js/adminlte.min.js';

// Font Awesome
import '@fortawesome/fontawesome-free/js/all.min.js';

// Plugins opcionais
import 'moment';
import 'daterangepicker';

// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM carregado! jQuery:', typeof jQuery);

    // Sidebar toggle
    if (jQuery.fn.PushMenu) {
        jQuery('[data-widget="pushmenu"]').PushMenu('init');
    }
});
