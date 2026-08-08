// ============================================================
//  NAV - Navegación, scroll, progreso, menú hamburguesa
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var nav = document.getElementById('mainNav');
    var progressBar = document.getElementById('progressBar');
    var heroVideo = document.querySelector('.hero-video');
    var heroOverlay = document.querySelector('.hero-overlay');
    var welcomeGlow = document.querySelector('.welcome-glow');
    var welcomeFlower = document.querySelector('.welcome-flower');
    var welcomeBg = document.querySelector('.welcome-bg');

    function handleScroll() {
      var scrollY = window.scrollY;
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      
      if (nav) {
        if (scrollY > 80) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
      }
      if (progressBar) {
        var progress = docHeight > 0 ? (scrollY / docHeight) * 100 : 0;
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', Math.round(progress));
      }
      if (heroVideo && heroVideo.getBoundingClientRect().top < window.innerHeight) {
        heroVideo.style.transform = 'translateY(' + (scrollY * 0.03) + 'px)';
      }
      if (heroOverlay) {
        var maxScroll = window.innerHeight * 0.8;
        var progressOverlay = Math.min(scrollY / maxScroll, 1);
        heroOverlay.style.backgroundColor = 'rgba(0, 0, 0, ' + (progressOverlay * 0.15) + ')';
      }
      if (welcomeGlow) {
        var welcomeSection = document.getElementById('bienvenida');
        if (welcomeSection) {
          var rect = welcomeSection.getBoundingClientRect();
          var viewportHeight = window.innerHeight;
          var visible = Math.min(1, Math.max(0, 1 - (rect.top / viewportHeight)));
          welcomeGlow.style.opacity = visible * 0.6;
        }
      }
      if (welcomeFlower) {
        welcomeFlower.style.transform = 'translateY(' + (scrollY * -0.015) + 'px)';
      }
      if (welcomeBg) {
        welcomeBg.style.transform = 'translateY(' + (scrollY * 0.02) + 'px)';
      }
    }

    window.addEventListener('scroll', throttle(handleScroll, 100));
    handleScroll();

    // Indicador de sección activa
    var sections = document.querySelectorAll('section[id]');
    var navLinks = document.querySelectorAll('.nav-links a');
    if (sections.length && navLinks.length) {
      var observerOptions = { threshold: 0.25, rootMargin: '0px 0px -100px 0px' };
      var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            var currentId = entry.target.id;
            navLinks.forEach(function(link) {
              link.classList.remove('active');
              if (link.getAttribute('href') === '#' + currentId) {
                link.classList.add('active');
              }
            });
          }
        });
      }, observerOptions);
      sections.forEach(function(section) { observer.observe(section); });
    }

    // Ripple effect
    document.querySelectorAll('.nav-links a').forEach(function(link) {
      link.addEventListener('click', function(e) {
        var rect = this.getBoundingClientRect();
        var ripple = document.createElement('span');
        ripple.className = 'ripple';
        var size = Math.max(rect.width, rect.height);
        ripple.style.width = size + 'px';
        ripple.style.height = size + 'px';
        ripple.style.left = (e.clientX - rect.left - size/2) + 'px';
        ripple.style.top = (e.clientY - rect.top - size/2) + 'px';
        this.appendChild(ripple);
        setTimeout(function() { ripple.remove(); }, 600);
      });
    });

    // Menú hamburguesa
    var navToggle = document.getElementById('navToggle');
    var navLinksContainer = document.getElementById('navLinks');
    var isMenuOpen = false;
    if (navToggle && navLinksContainer) {
      navToggle.addEventListener('click', function() {
        isMenuOpen = !isMenuOpen;
        var icon = this.querySelector('i');
        if (isMenuOpen) {
          navLinksContainer.classList.remove('closing');
          navLinksContainer.classList.add('open');
          if (icon) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
          }
          this.setAttribute('aria-expanded', 'true');
          document.body.style.overflow = 'hidden';
        } else {
          navLinksContainer.classList.add('closing');
          if (icon) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
          }
          this.setAttribute('aria-expanded', 'false');
          document.body.style.overflow = '';
          setTimeout(function() {
            navLinksContainer.classList.remove('open', 'closing');
          }, 300);
        }
      });
      navLinksContainer.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
          if (window.innerWidth <= 768 && isMenuOpen) {
            navToggle.click();
          }
        });
      });
      window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && isMenuOpen) {
          navToggle.click();
        }
      });
    }

    // Pausar vídeo del hero cuando no es visible
    var heroVideoElement = document.querySelector('.hero-video');
    if (heroVideoElement) {
      var videoObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) heroVideoElement.play();
          else heroVideoElement.pause();
        });
      }, { threshold: 0.1 });
      videoObserver.observe(heroVideoElement);
    }

    // Botón volver arriba
    var backTopBtn = document.querySelector('.footer-backtop');
    if (backTopBtn) {
      backTopBtn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        var hero = document.getElementById('hero');
        if (hero) hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
        else window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  });
})();