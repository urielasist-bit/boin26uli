// ============================================================
//  PROGRAM - Tabs con slider y botón de descarga
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var programTabs = document.querySelectorAll('.program-tab');
    var programPanels = document.querySelectorAll('.program-panel');
    var tabSlider = document.getElementById('tabSlider');
    var isProgramAnimating = false;

    function updateSlider(index) {
      if (!tabSlider) return;
      tabSlider.classList.remove('position-1', 'position-2', 'position-3');
      if (index === 0) tabSlider.classList.add('position-1');
      else if (index === 1) tabSlider.classList.add('position-2');
      else if (index === 2) tabSlider.classList.add('position-3');
    }

    function activateTab(index) {
      if (isProgramAnimating) return;
      isProgramAnimating = true;
      programTabs.forEach(function(tab, i) {
        tab.classList.toggle('active', i === index);
        tab.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });
      programPanels.forEach(function(panel, i) {
        panel.classList.toggle('active', i === index);
      });
      updateSlider(index);
      setTimeout(function() { isProgramAnimating = false; }, 600);
    }

    programTabs.forEach(function(tab, index) {
      tab.addEventListener('click', function(e) {
        e.preventDefault();
        if (!this.classList.contains('active')) activateTab(index);
      });
      tab.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
          e.preventDefault();
          var nextIndex = (index + 1) % programTabs.length;
          activateTab(nextIndex);
          programTabs[nextIndex].focus();
        }
        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
          e.preventDefault();
          var prevIndex = (index - 1 + programTabs.length) % programTabs.length;
          activateTab(prevIndex);
          programTabs[prevIndex].focus();
        }
      });
    });

    var hasActive = Array.from(programTabs).some(function(tab) { return tab.classList.contains('active'); });
    if (!hasActive && programTabs.length > 0) activateTab(0);

    document.querySelectorAll('.btn-panel-download').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        showToast('📄 Descargando el programa completo en PDF... (Próximamente disponible)', 'info');
      });
    });
  });
})();