// ============================================================
//  CALENDAR - Botón "Agregar al calendario"
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-cal').forEach(function(button) {
      var eventId = button.dataset.event;
      var stored = getStorage('event_' + eventId);
      if (stored === 'added') {
        button.classList.add('added');
        button.querySelector('i').className = 'fas fa-check';
        button.querySelector('span').textContent = 'Agregado';
      }
      button.addEventListener('click', function() {
        var id = this.dataset.event;
        var isAdded = this.classList.toggle('added');
        var icon = this.querySelector('i');
        var text = this.querySelector('span');
        if (isAdded) {
          icon.className = 'fas fa-check';
          text.textContent = 'Agregado';
          setStorage('event_' + id, 'added');
          this.style.transform = 'scale(0.95)';
          setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        } else {
          icon.className = 'far fa-calendar-plus';
          text.textContent = 'Agregar';
          removeStorage('event_' + id);
        }
      });
    });
  });
})();