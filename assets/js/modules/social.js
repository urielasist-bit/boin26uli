// ============================================================
//  SOCIAL - Botones de compartir en redes
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var socialBtns = document.querySelectorAll('.social-btn');
    var shareUrlEncoded = encodeURIComponent(window.location.href);
    var shareTextEncoded = encodeURIComponent(window.TEXTO_COMPARTIR || '¡Nos casamos! Te invitamos a compartir nuestra alegría. Descubre todos los detalles en:');

    if (socialBtns.length > 0) {
      socialBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
          var social = this.dataset.social;
          var url = '';
          switch(social) {
            case 'facebook':
              url = 'https://www.facebook.com/sharer/sharer.php?u=' + shareUrlEncoded;
              break;
            case 'whatsapp':
              url = 'https://api.whatsapp.com/send?text=' + shareTextEncoded + '%20' + shareUrlEncoded;
              break;
            case 'twitter':
              url = 'https://twitter.com/intent/tweet?url=' + shareUrlEncoded + '&text=' + shareTextEncoded;
              break;
            case 'instagram':
              if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).then(function() {
                  showToast('📋 Enlace copiado. ¡Compártelo en Instagram!', 'success');
                }).catch(function() {
                  fallbackCopyUrl(window.location.href);
                });
              } else {
                fallbackCopyUrl(window.location.href);
              }
              return;
            default: return;
          }
          if (url) {
            window.open(url, '_blank', 'width=600,height=400');
          }
        });
      });
    }
  });
})();