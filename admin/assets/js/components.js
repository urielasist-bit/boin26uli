// ============================================================
// components.js - Componentes JS reutilizables
// ============================================================

/**
 * Inicializar sistema de tags
 */
function initTags(tagsInputId, tagsHiddenId, tagsContainerId) {
    var tags = [];
    var input = document.getElementById(tagsInputId);
    var hidden = document.getElementById(tagsHiddenId);
    var container = document.getElementById(tagsContainerId);
    
    if (!input || !hidden || !container) return;
    
    // Cargar tags existentes
    if (hidden.value) {
        try {
            tags = JSON.parse(hidden.value);
        } catch(e) {
            tags = hidden.value.split(',').map(s => s.trim()).filter(s => s);
        }
    }
    
    function renderTags() {
        container.innerHTML = '';
        tags.forEach(function(tag, index) {
            var span = document.createElement('span');
            span.className = 'tag-item';
            span.innerHTML = tag + ' <button type="button" class="tag-remove" data-index="' + index + '">&times;</button>';
            container.appendChild(span);
        });
        hidden.value = JSON.stringify(tags);
        if (typeof updatePreview === 'function') updatePreview();
    }
    
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var val = this.value.trim();
            if (val && !tags.includes(val)) {
                tags.push(val);
                renderTags();
                this.value = '';
            }
        }
    });
    
    container.addEventListener('click', function(e) {
        var btn = e.target.closest('.tag-remove');
        if (btn) {
            var idx = parseInt(btn.dataset.index);
            tags.splice(idx, 1);
            renderTags();
        }
    });
    
    renderTags();
}

/**
 * Inicializar subida de imágenes con progreso
 */
function initGallery(galleryInputId, progressContainerId, previewContainerId) {
    var input = document.getElementById(galleryInputId);
    var progressBar = document.getElementById(progressContainerId);
    var previewContainer = document.getElementById(previewContainerId);
    
    if (!input) return;
    
    var galeriaActual = [];
    var portadaSeleccionada = 0;
    
    function renderGaleriaPreview() {
        if (!previewContainer) return;
        previewContainer.innerHTML = '';
        if (galeriaActual.length === 0) {
            previewContainer.innerHTML = '<span class="text-xs text-gray-500">No hay imágenes subidas aún.</span>';
            return;
        }
        galeriaActual.forEach(function(url, index) {
            var item = document.createElement('div');
            item.className = 'galeria-item' + (index === portadaSeleccionada ? ' active' : '');
            item.innerHTML = `
                <img src="${url}" alt="Imagen ${index+1}" loading="lazy">
                ${index === portadaSeleccionada ? '<span class="portada-badge">★ Portada</span>' : ''}
                <button type="button" class="delete-image" data-index="${index}" title="Eliminar imagen">&times;</button>
            `;
            item.addEventListener('click', function(e) {
                if (e.target.classList.contains('delete-image')) return;
                portadaSeleccionada = index;
                renderGaleriaPreview();
                if (typeof updatePreview === 'function') updatePreview();
            });
            var deleteBtn = item.querySelector('.delete-image');
            deleteBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var idx = parseInt(this.dataset.index);
                galeriaActual.splice(idx, 1);
                if (portadaSeleccionada >= galeriaActual.length) {
                    portadaSeleccionada = Math.max(0, galeriaActual.length - 1);
                }
                renderGaleriaPreview();
                if (typeof updatePreview === 'function') updatePreview();
            });
            previewContainer.appendChild(item);
        });
    }
    
    input.addEventListener('change', function(e) {
        var files = this.files;
        if (files.length === 0) return;
        var progressFill = document.getElementById('uploadProgressBar');
        var progressText = document.getElementById('uploadProgressText');
        if (progressBar) progressBar.style.display = 'block';
        var total = files.length;
        var loaded = 0;
        for (var i = 0; i < files.length; i++) {
            var reader = new FileReader();
            reader.onload = function(ev) {
                galeriaActual.push(ev.target.result);
                loaded++;
                var percent = Math.round((loaded / total) * 100);
                if (progressFill) progressFill.style.width = percent + '%';
                if (progressText) progressText.textContent = percent + '%';
                if (loaded === total) {
                    setTimeout(function() {
                        if (progressBar) progressBar.style.display = 'none';
                    }, 600);
                    renderGaleriaPreview();
                    if (typeof updatePreview === 'function') updatePreview();
                }
            };
            reader.readAsDataURL(files[i]);
        }
        this.value = '';
    });
    
    renderGaleriaPreview();
    return { galeriaActual, portadaSeleccionada };
}

/**
 * Inicializar doble vista (cards/table)
 */
function initDualView() {
    var viewCards = document.getElementById('viewCards');
    var viewTable = document.getElementById('viewTable');
    var grid = document.getElementById('itemsGrid');
    var table = document.getElementById('itemsTable');
    
    if (!viewCards || !viewTable || !grid || !table) return;
    
    function setView(view) {
        if (view === 'cards') {
            grid.style.display = 'grid';
            table.style.display = 'none';
            viewCards.classList.add('active');
            viewTable.classList.remove('active');
            viewCards.style.borderColor = '#d4af37';
            viewCards.style.color = '#d4af37';
            viewCards.style.background = 'rgba(212,175,55,0.08)';
            viewTable.style.borderColor = 'rgba(255,255,255,0.06)';
            viewTable.style.color = '#5a554f';
            viewTable.style.background = 'rgba(255,255,255,0.02)';
        } else {
            grid.style.display = 'none';
            table.style.display = 'block';
            viewTable.classList.add('active');
            viewCards.classList.remove('active');
            viewTable.style.borderColor = '#d4af37';
            viewTable.style.color = '#d4af37';
            viewTable.style.background = 'rgba(212,175,55,0.08)';
            viewCards.style.borderColor = 'rgba(255,255,255,0.06)';
            viewCards.style.color = '#5a554f';
            viewCards.style.background = 'rgba(255,255,255,0.02)';
        }
    }
    
    viewCards.addEventListener('click', function() { setView('cards'); });
    viewTable.addEventListener('click', function() { setView('table'); });
    
    return setView;
}

/**
 * Inicializar filtros y búsqueda
 */
function initFilters(searchInputId, filterSelectId, itemSelector) {
    var searchInput = document.getElementById(searchInputId);
    var filterSelect = document.getElementById(filterSelectId);
    
    function filterItems() {
        var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        var filter = filterSelect ? filterSelect.value : 'all';
        document.querySelectorAll(itemSelector).forEach(function(item) {
            var text = item.dataset.search || '';
            var category = item.dataset.category || 'all';
            var matchQuery = text.includes(query);
            var matchFilter = filter === 'all' || category === filter;
            item.style.display = (matchQuery && matchFilter) ? '' : 'none';
        });
    }
    
    if (searchInput) searchInput.addEventListener('input', filterItems);
    if (filterSelect) filterSelect.addEventListener('change', filterItems);
    
    return filterItems;
}

/**
 * Inicializar modal
 */
function initModal(modalId, openBtnSelector, closeSelector) {
    var modal = document.getElementById(modalId);
    if (!modal) return;
    
    function openModal(id) {
        if (id) {
            if (typeof editItem === 'function') editItem(id);
            return;
        }
        if (typeof resetForm === 'function') resetForm();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }
    
    document.querySelectorAll(openBtnSelector).forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var id = this.dataset.id || 0;
            openModal(id);
        });
    });
    
    document.querySelectorAll(closeSelector).forEach(function(el) {
        el.addEventListener('click', closeModal);
    });
    
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
    
    return { openModal, closeModal };
}

/**
 * Función para seleccionar icono (llamada desde onclick)
 */
function selectIcon(value) {
    var hidden = document.getElementById('icon');
    if (hidden) hidden.value = value;
    document.querySelectorAll('#iconSelector .icon-option').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#iconSelector .icon-option[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    if (typeof updatePreview === 'function') updatePreview();
}

/**
 * Función para seleccionar gradiente (llamada desde onclick)
 */
function selectGradient(value) {
    var hidden = document.getElementById('gradiente_clave');
    if (hidden) hidden.value = value;
    document.querySelectorAll('#gradientSelector .gradient-option').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#gradientSelector .gradient-option[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    if (typeof updatePreview === 'function') updatePreview();
}

/**
 * Función para seleccionar estrellas
 */
function setRating(value) {
    var hidden = document.getElementById('puntuacion');
    if (hidden) hidden.value = value;
    document.querySelectorAll('#starSelector .star').forEach(function(star, index) {
        if (index < value) {
            star.classList.add('active');
            star.style.color = '#d4af37';
            star.style.textShadow = '0 0 20px rgba(212,175,55,0.2)';
        } else {
            star.classList.remove('active');
            star.style.color = '#3a3535';
            star.style.textShadow = 'none';
        }
    });
    var label = document.querySelector('#starSelector .star-label');
    if (label) {
        label.textContent = value + ' estrella' + (value > 1 ? 's' : '');
    }
    if (typeof updatePreview === 'function') updatePreview();
}

// ============================================================
// EXPORTAR FUNCIONES GLOBALES
// ============================================================
window.initTags = initTags;
window.initGallery = initGallery;
window.initDualView = initDualView;
window.initFilters = initFilters;
window.initModal = initModal;
window.selectIcon = selectIcon;
window.selectGradient = selectGradient;
window.setRating = setRating;