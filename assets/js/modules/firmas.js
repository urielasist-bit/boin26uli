// ============================================================
//  FIRMAS - Libro de firmas digital
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var firmaForm = document.getElementById('firmaForm');
    var firmasList = document.getElementById('firmasList');
    var firmasCount = document.getElementById('firmasCount');

    function loadFirmas() {
      return getStorage('firmas', []);
    }

    function renderFirmas() {
      var firmas = loadFirmas();
      if (!firmasList) return;
      if (firmas.length === 0) {
        firmasList.innerHTML = '<p class="firmas-empty">No hay mensajes aún. Sé el primero en firmar.</p>';
      } else {
        var html = '';
        for (var i = 0; i < firmas.length; i++) {
          var f = firmas[i];
          html += '<div class="firma-item">';
          html += '<span class="firma-nombre">' + f.nombre + '</span>';
          html += '<span class="firma-fecha">' + f.fecha + '</span>';
          html += '<p class="firma-texto">' + f.texto + '</p>';
          html += '</div>';
        }
        firmasList.innerHTML = html;
      }
      if (firmasCount) firmasCount.textContent = '(' + firmas.length + ')';
    }

    if (firmaForm) {
      firmaForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var nombre = document.getElementById('firmaNombre').value.trim();
        var texto = document.getElementById('firmaMensaje').value.trim();
        if (!nombre || !texto) {
          showToast('Por favor, completa tu nombre y mensaje.', 'warning');
          return;
        }
        var firmas = loadFirmas();
        firmas.unshift({ nombre: nombre, texto: texto, fecha: new Date().toLocaleString() });
        setStorage('firmas', firmas);
        renderFirmas();
        this.reset();
        showToast('¡Firma enviada! Gracias por tu mensaje.', 'success');
      });
    }
    renderFirmas();
  });
})();