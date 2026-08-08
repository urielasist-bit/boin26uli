// ============================================================
//  COUNTDOWN - Badge y contador de días
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    // Badge de días restantes (RSVP)
    function updateDaysBadge() {
      const badge = document.getElementById('daysBadge');
      if (!badge) return;
      var weddingDate = new Date(window.WEDDING_DATE || '2026-06-13');
      var limitDate = new Date(weddingDate);
      limitDate.setDate(limitDate.getDate() - 30);
      var today = new Date();
      var diffTime = limitDate - today;
      var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      if (diffDays > 0) {
        badge.textContent = diffDays;
        badge.style.display = 'inline';
      } else if (diffDays === 0) {
        badge.textContent = window.BADGE_TODAY || '¡Hoy!';
        badge.style.display = 'inline';
      } else {
        badge.textContent = window.BADGE_CLOSED || '¡Cerrado!';
        badge.style.display = 'inline';
        badge.style.background = '#ff4444';
      }
    }
    updateDaysBadge();

    // Contador de días para el sábado
    function updateCountdown() {
      const badge = document.getElementById('countdownBadge');
      if (!badge) return;
      var weddingDate = new Date(window.WEDDING_DATE || '2026-06-13');
      var today = new Date();
      var diffTime = weddingDate - today;
      var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      if (diffDays > 0) {
        badge.textContent = 'Faltan ' + diffDays + ' días';
        badge.style.display = 'inline';
      } else if (diffDays === 0) {
        badge.textContent = window.BADGE_TODAY || '¡Hoy es el día!';
        badge.style.display = 'inline';
        badge.style.background = 'rgba(212, 175, 55, 0.2)';
      } else {
        badge.textContent = window.BADGE_PAST || '¡Ya pasó!';
        badge.style.display = 'inline';
        badge.style.background = 'rgba(255, 68, 68, 0.15)';
        badge.style.borderColor = 'rgba(255, 68, 68, 0.2)';
        badge.style.color = '#ff6666';
      }
    }
    updateCountdown();

    // Contador del Hero
    function updateHeroCountdown() {
      var weddingDate = new Date(window.WEDDING_DATE || '2026-06-13');
      var now = new Date();
      var diff = weddingDate - now;
      var daysEl = document.getElementById('days');
      var hoursEl = document.getElementById('hours');
      var minutesEl = document.getElementById('minutes');
      var secondsEl = document.getElementById('seconds');
      if (!daysEl || !hoursEl || !minutesEl || !secondsEl) return;
      if (diff <= 0) {
        daysEl.textContent = '00';
        hoursEl.textContent = '00';
        minutesEl.textContent = '00';
        secondsEl.textContent = '00';
        document.querySelectorAll('.countdown-label').forEach(function(el) { el.textContent = '¡Llegó!'; });
        return;
      }
      var days = Math.floor(diff / (1000 * 60 * 60 * 24));
      var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((diff % (1000 * 60)) / 1000);
      daysEl.textContent = String(days).padStart(2, '0');
      hoursEl.textContent = String(hours).padStart(2, '0');
      minutesEl.textContent = String(minutes).padStart(2, '0');
      secondsEl.textContent = String(seconds).padStart(2, '0');
    }
    if (document.getElementById('days')) {
      updateHeroCountdown();
      setInterval(updateHeroCountdown, 1000);
    }
  });
})();