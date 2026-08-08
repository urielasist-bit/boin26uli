<?php
// sections.php - Gestión de visibilidad de secciones (Versión 2.0 - Toggle Neón + Drag & Drop)
$page_title = 'Gestión de Secciones';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM secciones ORDER BY orden ASC");
$secciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold text-white">
        <i class="fas fa-layer-group text-[#d4af37] mr-2"></i> Secciones de la invitación
    </h2>
    <span class="text-sm text-gray-400">
        <span class="text-[#d4af37]"><?= count(array_filter($secciones, fn($s) => $s['activa'] == 1)) ?></span> activas de <?= count($secciones) ?>
    </span>
</div>

<div class="card-glass mb-4">
    <p class="text-sm text-gray-300 flex items-center gap-2">
        <i class="fas fa-info-circle text-[#d4af37]"></i>
        Activa o desactiva secciones con un clic. Los cambios son <strong>instantáneos</strong>.
        <span class="text-xs text-gray-500 ml-auto">✨ Efecto neón al activar</span>
    </p>
    <p class="text-xs text-gray-400 mt-2 flex items-center gap-2">
        <i class="fas fa-arrows-alt text-[#d4af37]"></i>
        <strong>Arrastra</strong> las filas (icono ☰) para reordenar las secciones. El orden se guarda automáticamente.
    </p>
</div>

<!-- ===== LISTADO DE SECCIONES ===== -->
<div class="table-wrap">
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th class="th-drag">☰</th>
                    <th style="width: 50px;">#</th>
                    <th>Sección</th>
                    <th>Clave</th>
                    <th style="text-align: center;">Estado</th>
                    <th style="text-align: center; width: 180px;">Acción</th>
                </tr>
            </thead>
            <tbody id="sortableSections">
                <?php foreach ($secciones as $sec): ?>
                <tr id="row-<?= $sec['id'] ?>" data-id="<?= $sec['id'] ?>" data-order="<?= $sec['orden'] ?>" class="transition">
                    <td class="text-center">
                        <span class="drag-handle" title="Arrastrar para reordenar">
                            <i class="fas fa-grip-lines"></i>
                        </span>
                    </td>
                    <td class="text-gray-500 text-sm"><?= $sec['orden'] ?></td>
                    <td>
                        <span class="font-medium text-white"><?= htmlspecialchars($sec['nombre']) ?></span>
                    </td>
                    <td>
                        <code class="text-xs bg-[rgba(255,255,255,0.04)] px-2 py-1 rounded text-gray-400"><?= htmlspecialchars($sec['clave']) ?></code>
                    </td>
                    <td style="text-align: center;">
                        <span class="badge-status <?= $sec['activa'] ? 'active' : 'inactive' ?>" id="badge-<?= $sec['id'] ?>">
                            <span class="dot"></span>
                            <?= $sec['activa'] ? 'Activa' : 'Inactiva' ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <!-- TOGGLE NEÓN -->
                        <label class="toggle-neon">
                            <input type="checkbox" 
                                   class="toggle-section" 
                                   data-id="<?= $sec['id'] ?>"
                                   <?= $sec['activa'] ? 'checked' : '' ?>>
                            <span class="track">
                                <span class="thumb"></span>
                            </span>
                            <span class="label"><?= $sec['activa'] ? 'Activo' : 'Inactivo' ?></span>
                        </label>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// ============================================================
// 1. DRAG & DROP (SortableJS)
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.getElementById('sortableSections');
    if (!tbody) return;

    // Inicializar Sortable
    const sortable = new Sortable(tbody, {
        handle: '.drag-handle',
        animation: 300,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        chosenClass: 'sortable-chosen',
        onEnd: function(evt) {
            // Obtener el nuevo orden de los IDs
            const rows = tbody.querySelectorAll('tr');
            const nuevoOrden = [];
            rows.forEach(row => {
                const id = row.dataset.id;
                if (id) nuevoOrden.push(parseInt(id));
            });

            // Actualizar visualmente los números de orden en la columna #
            rows.forEach((row, index) => {
                const orderCell = row.querySelector('td:nth-child(2)');
                if (orderCell) {
                    orderCell.textContent = index + 1;
                }
            });

            // Enviar nuevo orden al servidor
            guardarOrden(nuevoOrden);
        }
    });

    // ============================================================
    // 2. GUARDAR ORDEN VÍA AJAX (CORREGIDO)
    // ============================================================
    function guardarOrden(orden) {
        // Enviar el orden como JSON string en lugar de array
        fetch('actions/reorder_sections.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'orden=' + encodeURIComponent(JSON.stringify(orden))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('✅ ' + data.message, 'success');
                // Actualizar el número de orden en los data attributes
                const rows = document.querySelectorAll('#sortableSections tr');
                rows.forEach((row, index) => {
                    row.dataset.order = index + 1;
                });
            } else {
                showToast('❌ ' + data.message, 'error');
                // Recargar para restaurar el orden original
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('❌ Error de conexión al guardar el orden', 'error');
            setTimeout(() => location.reload(), 1500);
        });
    }

    // ============================================================
    // 3. TOGGLES (activar/desactivar secciones)
    // ============================================================
    const toggles = document.querySelectorAll('.toggle-section');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            const checked = this.checked ? 1 : 0;
            const row = document.getElementById('row-' + id);
            const badge = document.getElementById('badge-' + id);
            const label = this.closest('.toggle-neon').querySelector('.label');
            
            // Deshabilitar durante la petición
            this.disabled = true;
            
            if (badge) {
                badge.innerHTML = '<span class="dot"></span> ⏳ ...';
                badge.className = 'badge-status';
            }
            
            fetch('actions/toggle_section.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + encodeURIComponent(id) + '&activa=' + encodeURIComponent(checked)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar badge
                    if (badge) {
                        badge.innerHTML = '<span class="dot"></span> ' + (checked ? 'Activa' : 'Inactiva');
                        badge.className = 'badge-status ' + (checked ? 'active' : 'inactive');
                    }
                    // Actualizar etiqueta del toggle
                    if (label) {
                        label.textContent = checked ? 'Activo' : 'Inactivo';
                    }
                    showToast(data.message, 'success');
                    
                    // Efecto de brillo en la fila
                    if (checked) {
                        row.style.transition = 'background 0.3s';
                        row.style.background = 'rgba(212, 175, 55, 0.08)';
                        setTimeout(() => { row.style.background = ''; }, 600);
                    }
                } else {
                    // Revertir toggle
                    this.checked = !this.checked;
                    if (badge) {
                        badge.innerHTML = '<span class="dot"></span> ' + (this.checked ? 'Activa' : 'Inactiva');
                        badge.className = 'badge-status ' + (this.checked ? 'active' : 'inactive');
                    }
                    if (label) {
                        label.textContent = this.checked ? 'Activo' : 'Inactivo';
                    }
                    showToast(data.message || 'Error al actualizar', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !this.checked;
                if (badge) {
                    badge.innerHTML = '<span class="dot"></span> ' + (this.checked ? 'Activa' : 'Inactiva');
                    badge.className = 'badge-status ' + (this.checked ? 'active' : 'inactive');
                }
                if (label) {
                    label.textContent = this.checked ? 'Activo' : 'Inactivo';
                }
                showToast('Error de conexión', 'error');
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>