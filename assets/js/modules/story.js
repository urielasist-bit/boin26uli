// ============================================================
//  STORY - Vídeo placeholder, typewriter, momentos
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var videoPlaceholder = document.getElementById('storyVideo');
    if (videoPlaceholder) {
      videoPlaceholder.addEventListener('click', function() {
        this.style.transform = 'scale(0.97)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        var playBtn = this.querySelector('.video-play-btn i');
        if (playBtn) {
          playBtn.className = 'fas fa-spinner fa-pulse';
          setTimeout(function() { playBtn.className = 'fas fa-play'; }, 1500);
        }
        var label = this.querySelector('.video-label');
        if (label) {
          var originalText = label.textContent;
          label.textContent = '🎬 Cargando tráiler...';
          setTimeout(function() {
            label.textContent = originalText;
            showToast('🎬 ¡Próximamente! El tráiler cinematográfico de nuestra historia estará disponible pronto.', 'info');
          }, 1500);
        } else {
          showToast('🎬 ¡Próximamente! El tráiler cinematográfico de nuestra historia estará disponible pronto.', 'info');
        }
      });
      videoPlaceholder.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
      });
    }

    var galleryBtn = document.getElementById('storyGalleryBtn');
    if (galleryBtn) {
      galleryBtn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        showToast('📸 Galería de momentos: Próximamente podrás ver todas las fotos de nuestra historia.', 'info');
      });
    }

    var typewriterElement = document.getElementById('typewriterText');
    if (typewriterElement) {
      var originalText = typewriterElement.textContent;
      typewriterElement.textContent = '';
      var typewriterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            var charIndex = 0;
            var typingInterval = setInterval(function() {
              if (charIndex <= originalText.length) {
                typewriterElement.textContent = originalText.substring(0, charIndex);
                charIndex++;
              } else {
                clearInterval(typingInterval);
                typewriterElement.style.borderRight = '2px solid #d4af37';
                setTimeout(function() { typewriterElement.style.borderRight = 'none'; }, 1500);
              }
            }, 40);
            typewriterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });
      typewriterObserver.observe(typewriterElement.parentElement);
    }

    var storyMoments = document.querySelectorAll('.story-moment');
    storyMoments.forEach(function(moment) {
      moment.addEventListener('click', function(e) {
        if (e.target.closest('.moment-text') || e.target.closest('.moment-icon')) {
          var tooltip = this.querySelector('.moment-tooltip');
          if (tooltip) {
            var isVisible = tooltip.style.display === 'inline-block';
            tooltip.style.display = isVisible ? 'none' : 'inline-block';
            if (!isVisible) tooltip.style.animation = 'tooltipFade 0.3s ease forwards';
          }
        }
      });
      moment.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
      });
    });
  });
})();