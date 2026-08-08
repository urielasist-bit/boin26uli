// ============================================================
//  HASHTAG - Copiar, AR, galería placeholders
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var copyBtn = document.getElementById('copyHashtag');
    var hashtagText = document.getElementById('hashtagText');
    var copyFeedback = document.getElementById('copyFeedback');

    if (copyBtn && hashtagText) {
      copyBtn.addEventListener('click', function(e) {
        e.preventDefault();
        var textToCopy = hashtagText.textContent.trim();
        this.style.transform = 'scale(0.92)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 150);
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(textToCopy).then(function() {
            showCopyFeedback();
          }).catch(function() {
            fallbackCopy(textToCopy);
          });
        } else {
          fallbackCopy(textToCopy);
        }
      });

      function fallbackCopy(text) {
        var textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        textarea.style.pointerEvents = 'none';
        document.body.appendChild(textarea);
        textarea.select();
        try {
          document.execCommand('copy');
          showCopyFeedback();
        } catch (e) {
          showToast('No se pudo copiar el hashtag. Por favor, cópialo manualmente.', 'error');
        }
        document.body.removeChild(textarea);
      }

      function showCopyFeedback() {
        if (copyFeedback) {
          copyFeedback.classList.add('show');
          var icon = copyBtn.querySelector('i');
          if (icon) {
            var originalIcon = icon.className;
            icon.className = 'fas fa-check';
            icon.style.color = '#27ae60';
            setTimeout(function() {
              icon.className = originalIcon;
              icon.style.color = '';
            }, 1500);
          }
          setTimeout(function() { copyFeedback.classList.remove('show'); }, 2000);
        }
      }
    }

    var arFilterBtn = document.getElementById('arFilterBtn');
    var galleryBtnHashtag = document.getElementById('galleryBtn');
    if (arFilterBtn) {
      arFilterBtn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        showToast('📸 Filtro AR personalizado: Próximamente podrás descargar el filtro para Instagram.', 'info');
      });
    }
    if (galleryBtnHashtag) {
      galleryBtnHashtag.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        showToast('🖼️ Galería en vivo: Próximamente podrás ver todas las fotos compartidas con nuestro hashtag.', 'info');
      });
    }

    var galleryPlaceholders = document.querySelectorAll('.gallery-placeholder');
    if (galleryPlaceholders.length > 0) {
      galleryPlaceholders.forEach(function(el, index) {
        var icon = el.querySelector('i');
        var label = el.querySelector('span');
        if (icon) {
          setTimeout(function() {
            icon.className = 'fas fa-camera';
            icon.style.color = 'rgba(212, 175, 55, 0.12)';
            if (label) {
              label.textContent = '📸 Foto ' + (index + 1);
              label.style.color = 'rgba(255,255,255,0.06)';
            }
            var overlay = el.querySelector('.placeholder-overlay');
            if (overlay) {
              overlay.style.background = 'linear-gradient(135deg, transparent 30%, rgba(212,175,55,0.04), transparent 70%)';
              overlay.style.opacity = '1';
            }
          }, 1200 + index * 300);
        }
      });
    }
  });
})();