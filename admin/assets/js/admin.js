// ============================================================
// ADMIN.JS - Interacciones premium del panel de control
// Versión 2.0 · "Lujo Silencioso"
// ============================================================

document.addEventListener('DOMContentLoaded', function() {

    // ==========================================================
    // 1. SIDEBAR TOGGLE (Mobile + Desktop)
    // ==========================================================
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburger');

    function toggleSidebar() {
        const isOpen = sidebar.classList.contains('open');
        sidebar.classList.toggle('open');
        if (sidebarOverlay) sidebarOverlay.classList.toggle('open');
        document.body.style.overflow = isOpen ? '' : 'hidden';
    }

    if (hamburger) {
        hamburger.addEventListener('click', toggleSidebar);
    }
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }

    // Cerrar sidebar al redimensionar a > 768px
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            if (sidebarOverlay) sidebarOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }
    });

    // ==========================================================
    // 2. TOAST NOTIFICATIONS (mejorado)
    // ==========================================================
    window.showToast = function(message, type = 'info', duration = 4000) {
        const container = document.querySelector('.toast-container');
        if (!container) {
            const c = document.createElement('div');
            c.className = 'toast-container';
            document.body.appendChild(c);
        }
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        
        toast.innerHTML = `
            <span class="icon">${icons[type] || 'ℹ️'}</span>
            <span class="message">${message}</span>
            <button class="close" aria-label="Cerrar">&times;</button>
        `;
        
        document.querySelector('.toast-container').appendChild(toast);
        
        const closeBtn = toast.querySelector('.close');
        closeBtn.addEventListener('click', function() {
            removeToast(toast);
        });
        
        let timer = setTimeout(() => removeToast(toast), duration);
        
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', () => {
            timer = setTimeout(() => removeToast(toast), duration);
        });
        
        function removeToast(el) {
            if (el.classList.contains('hiding')) return;
            el.classList.add('hiding');
            setTimeout(() => {
                el.remove();
                if (document.querySelector('.toast-container')?.children.length === 0) {
                    document.querySelector('.toast-container')?.remove();
                }
            }, 300);
        }
        
        return toast;
    };

    // ==========================================================
    // 3. CONFIRMACIÓN PARA ELIMINAR (mejorada)
    // ==========================================================
    window.confirmDelete = function(message = '¿Estás seguro? Esta acción no se puede deshacer.') {
        return new Promise((resolve) => {
            // Crear modal de confirmación personalizado
            const overlay = document.createElement('div');
            overlay.className = 'modal-overlay open';
            overlay.style.display = 'flex';
            overlay.innerHTML = `
                <div class="modal-content" style="max-width: 420px;">
                    <button class="modal-close" onclick="this.closest('.modal-overlay').remove()">&times;</button>
                    <h3><i class="fas fa-exclamation-triangle" style="color: var(--error, #e74c3c);"></i> Confirmar</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">${message}</p>
                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                        <button class="btn btn-ghost" onclick="this.closest('.modal-overlay').remove(); resolve(false)">Cancelar</button>
                        <button class="btn btn-danger" onclick="this.closest('.modal-overlay').remove(); resolve(true)">Eliminar</button>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);
            
            // Guardar referencia a resolve para usarla en los botones
            overlay._resolve = resolve;
            
            // Cerrar al hacer clic fuera
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.remove();
                    resolve(false);
                }
            });
        });
    };

    // ==========================================================
    // 4. VALIDACIÓN DE FORMULARIOS EN TIEMPO REAL
    // ==========================================================
    document.querySelectorAll('form').forEach(form => {
        const inputs = form.querySelectorAll('.form-control[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            input.addEventListener('input', function() {
                if (this.classList.contains('is-valid') || this.classList.contains('is-invalid')) {
                    validateField(this);
                }
            });
        });
    });

    function validateField(input) {
        const isValid = input.value.trim() !== '';
        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
        }
        return isValid;
    }

    // ==========================================================
    // 5. TOGGLES (Switch) - Comportamiento adicional
    // ==========================================================
    document.querySelectorAll('.toggle input[type="checkbox"]').forEach(toggle => {
        toggle.addEventListener('change', function() {
            // Disparar evento personalizado para que otros scripts puedan escucharlo
            this.dispatchEvent(new CustomEvent('toggleChanged', {
                detail: { checked: this.checked, id: this.dataset.id }
            }));
        });
    });

    // ==========================================================
    // 6. BÚSQUEDA GLOBAL (placeholder)
    // ==========================================================
    const searchToggle = document.querySelector('.search-toggle');
    if (searchToggle) {
        searchToggle.addEventListener('click', function() {
            showToast('🔍 Búsqueda global: próximamente podrás buscar en todo el contenido.', 'info', 3000);
        });
    }

    // ==========================================================
    // 7. NOTIFICACIONES (placeholder)
    // ==========================================================
    const bell = document.querySelector('.notification-bell');
    if (bell) {
        bell.addEventListener('click', function() {
            showToast('🔔 No tienes notificaciones pendientes.', 'info', 2500);
        });
    }

    // ==========================================================
    // 8. CERRAR SESIÓN CON CONFIRMACIÓN
    // ==========================================================
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('¿Cerrar sesión?')) {
                window.location.href = 'logout.php';
            }
        });
    }

    // ==========================================================
    // 9. EFECTO DE CELEBRACIÓN (confetti sutil)
    // ==========================================================
    window.celebrate = function() {
        const colors = ['#d4af37', '#f5f0eb', '#c8c2bc', '#e8c84a'];
        for (let i = 0; i < 20; i++) {
            const el = document.createElement('div');
            el.style.cssText = `
                position: fixed;
                width: 6px;
                height: 6px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                left: ${Math.random() * 100}vw;
                top: -10px;
                border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
                opacity: ${Math.random() * 0.8 + 0.2};
                z-index: 99999;
                pointer-events: none;
                animation: confettiFall ${Math.random() * 2 + 2}s linear forwards;
                animation-delay: ${Math.random() * 0.5}s;
            `;
            document.body.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }
    };

    // Inyectar keyframes de confetti si no existen
    if (!document.querySelector('#confettiStyles')) {
        const style = document.createElement('style');
        style.id = 'confettiStyles';
        style.textContent = `
            @keyframes confettiFall {
                0% { transform: translateY(0) rotate(0deg); opacity: 1; }
                100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }

    // ==========================================================
    // 10. INICIALIZACIÓN: aplicar validación a campos con valor
    // ==========================================================
    document.querySelectorAll('.form-control[required]').forEach(input => {
        if (input.value.trim() !== '') {
            input.classList.add('is-valid');
        }
    });

    // ==========================================================
    // 11. INICIALIZACIÓN DE EDITORES QUILL
    // ==========================================================
    document.querySelectorAll('.quill-editor').forEach(function(container) {
        const editorId = container.id;
        const hiddenInput = document.getElementById(editorId + '_hidden');
        
        if (!hiddenInput) return;
        
        // Configurar el editor Quill
        const quill = new Quill('#' + editorId, {
            theme: 'snow',
            placeholder: container.dataset.placeholder || 'Escribe aquí...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'blockquote'],
                    ['clean']
                ]
            }
        });
        
        // Si hay contenido previo, cargarlo en el editor
        if (hiddenInput.value) {
            quill.root.innerHTML = hiddenInput.value;
        }
        
        // Guardar el contenido en el hidden input cuando cambie
        quill.on('text-change', function() {
            hiddenInput.value = quill.root.innerHTML;
        });
        
        // Guardar referencia al editor para acceso posterior
        container._quill = quill;
    });
    
    // ==========================================================
    // 12. MINI EDITOR PARA TÍTULOS (Normal + Dorado)
    // ==========================================================
    document.querySelectorAll('.mini-editor').forEach(function(wrapper) {
        const normalInput = wrapper.querySelector('.normal-input');
        const goldInput = wrapper.querySelector('.gold-input');
        const previewSpan = wrapper.querySelector('.preview');
        const hiddenInput = wrapper.querySelector('.mini-editor-hidden');
        
        if (!normalInput || !goldInput || !hiddenInput) return;
        
        function updatePreview() {
            const normalText = normalInput.value.trim();
            const goldText = goldInput.value.trim();
            
            let combined = '';
            if (normalText) combined += normalText + ' ';
            if (goldText) combined += '<span class="gold">' + goldText + '</span>';
            
            // Guardar en el hidden input con el HTML completo
            hiddenInput.value = combined.trim();
            
            // Mostrar preview visual
            if (previewSpan) {
                previewSpan.innerHTML = combined.trim() || 'Vista previa';
            }
        }
        
        normalInput.addEventListener('input', updatePreview);
        goldInput.addEventListener('input', updatePreview);
        
        // Inicializar preview
        updatePreview();
    });

    // ==========================================================
    // 13. VERIFICAR QUE SORTABLE ESTÉ DISPONIBLE (opcional)
    // ==========================================================
    // SortableJS se carga desde CDN en header.php
    // La inicialización se hace en sections.php
    console.log('SortableJS disponible:', typeof Sortable !== 'undefined');

    console.log('✨ Admin Panel v2.0 · "Lujo Silencioso" cargado.');
});