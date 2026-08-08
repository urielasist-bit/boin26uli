// ============================================================
//  ANIMATIONS - Fade-up con IntersectionObserver
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var fadeElements = document.querySelectorAll('.fade-up');
    if (fadeElements.length > 0) {
      var fadeObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.2,
        rootMargin: '0px 0px -40px 0px'
      });
      fadeElements.forEach(function(el) {
        fadeObserver.observe(el);
      });
    }
  });
})();