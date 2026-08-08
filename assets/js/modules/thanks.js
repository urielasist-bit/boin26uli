// ============================================================
//  THANKS - Corazón like, compartir, partículas
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var thanksHeart = document.getElementById('thanksHeart');
    if (thanksHeart) {
      var isLiked = getStorage('thanksLiked', false);
      if (isLiked) thanksHeart.classList.add('liked');
      thanksHeart.addEventListener('click', function(e) {
        e.preventDefault();
        isLiked = !isLiked;
        this.classList.toggle('liked');
        setStorage('thanksLiked', isLiked);
        var icon = this.querySelector('i');
        if (icon) {
          icon.style.transform = 'scale(1.3)';
          setTimeout(function() { icon.style.transform = ''; }, 300);
        }
      });
      thanksHeart.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
      });
    }

    var shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
      shareBtn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        if (navigator.share) {
          navigator.share({
            title: 'Invitación de boda · María & José',
            text: '¡Nos casamos! Te invitamos a nuestra boda. Descubre todos los detalles:',
            url: window.location.href
          }).catch(function() { fallbackShare(); });
        } else {
          fallbackShare();
        }
      });

      function fallbackShare() {
        var url = window.location.href;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(url).then(function() {
            showToast('✅ ¡Enlace copiado! Compártelo con quien quieras.', 'success');
          }).catch(function() {
            showToast('📋 Copia este enlace para compartir: ' + url, 'info');
          });
        } else {
          showToast('📋 Copia este enlace para compartir: ' + url, 'info');
        }
      }
    }

    var particlesContainer = document.getElementById('thanksParticles');
    if (particlesContainer) {
      for (var i = 0; i < 8; i++) {
        var particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = Math.random() * 100 + '%';
        particle.style.width = (Math.random() * 3 + 1) + 'px';
        particle.style.height = particle.style.width;
        particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
        particle.style.animationDelay = (Math.random() * 8) + 's';
        particle.style.opacity = Math.random() * 0.3 + 0.05;
        particlesContainer.appendChild(particle);
      }
    }
  });
})();