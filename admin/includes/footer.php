<?php
// footer.php - Cierre de layout y scripts (Versión 3.0 - con componentes)
?>
        </main>
    </div>
</div>

<!-- ===== SCRIPTS ===== -->
<script src="assets/js/admin.js"></script>
<script src="assets/js/components.js"></script>

<!-- Toast container (se crea dinámicamente desde JS) -->

<script>
// Inicializar cualquier elemento que necesite JS adicional
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar mensaje flash como toast si existe
    <?php if (isset($_SESSION['flash_toast'])): ?>
        showToast('<?= htmlspecialchars($_SESSION['flash_toast']) ?>', '<?= $_SESSION['flash_type'] ?? 'info' ?>');
        <?php unset($_SESSION['flash_toast'], $_SESSION['flash_type']); ?>
    <?php endif; ?>
    
    // Efecto de celebración si se acaba de guardar algo exitosamente
    <?php if (isset($_GET['celebrate']) && $_GET['celebrate'] == '1'): ?>
        setTimeout(() => celebrate(), 300);
    <?php endif; ?>
});
</script>

</body>
</html>