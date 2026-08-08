// ============================================================
//  MAIN.JS - INVITACIÓN PREMIUM (Optimizado)
//  Versión con throttle, pausa de vídeo, formulario RSVP,
//  contador en Hero, votación de música, libro de firmas y compartir
// ============================================================

document.addEventListener('DOMContentLoaded', function() {

  // ==========================================================
  //  FUNCIÓN THROTTLE (limitador de ejecución)
  // ==========================================================
  function throttle(func, limit) {
    let inThrottle;
    return function() {
      const args = arguments;
      const context = this;
      if (!inThrottle) {
        func.apply(context, args);
        inThrottle = true;
        setTimeout(() => inThrottle = false, limit);
      }
    };
  }

  // ==========================================================
  //  0.1 SISTEMA DE TOAST NOTIFICATIONS
  // ==========================================================

  function showToast(message, type, duration) {
    type = type || 'info';
    duration = duration || 4000;
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.setAttribute('aria-live', 'polite');
      container.setAttribute('aria-atomic', 'true');
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.setAttribute('role', 'alert');

    let icon = 'ℹ️';
    if (type === 'success') icon = '✅';
    else if (type === 'error') icon = '❌';
    else if (type === 'warning') icon = '⚠️';
    else if (type === 'info') icon = 'ℹ️';

    toast.innerHTML = '<span class="toast-icon">' + icon + '</span><span class="toast-message">' + message + '</span><button class="toast-close" aria-label="Cerrar notificación">×</button>';

    container.appendChild(toast);

    const closeBtn = toast.querySelector('.toast-close');
    closeBtn.addEventListener('click', function() {
      removeToast(toast);
    });

    let timer = setTimeout(function() {
      removeToast(toast);
    }, duration);

    toast.addEventListener('mouseenter', function() {
      clearTimeout(timer);
    });
    toast.addEventListener('mouseleave', function() {
      timer = setTimeout(function() {
        removeToast(toast);
      }, duration);
    });

    function removeToast(element) {
      if (element.classList.contains('hiding')) return;
      element.classList.add('hiding');
      setTimeout(function() {
        if (element.parentNode) element.parentNode.removeChild(element);
        if (container.children.length === 0) {
          if (container.parentNode) container.parentNode.removeChild(container);
        }
      }, 300);
    }

    return toast;
  }

  // ==========================================================
  //  0.2 FUNCIONES ENVOLTORIO PARA LOCALSTORAGE
  // ==========================================================

  function setStorage(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
      return true;
    } catch (e) {
      console.warn('No se pudo guardar "' + key + '" en localStorage:', e);
      return false;
    }
  }

  function getStorage(key, defaultValue) {
    defaultValue = defaultValue || null;
    try {
      const item = localStorage.getItem(key);
      if (item === null) return defaultValue;
      return JSON.parse(item);
    } catch (e) {
      console.warn('No se pudo leer "' + key + '" de localStorage:', e);
      return defaultValue;
    }
  }

  function removeStorage(key) {
    try {
      localStorage.removeItem(key);
      return true;
    } catch (e) {
      console.warn('No se pudo eliminar "' + key + '" de localStorage:', e);
      return false;
    }
  }

  // ==========================================================
  //  1. BADGE DE DÍAS RESTANTES (RSVP) - AHORA USA window.WEDDING_DATE
  // ==========================================================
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

  // ==========================================================
  //  2. CONTADOR DE DÍAS PARA EL SÁBADO - AHORA USA window.WEDDING_DATE
  // ==========================================================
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

  // ==========================================================
  //  3. BOTÓN "AGREGAR AL CALENDARIO"
  // ==========================================================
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

  // ==========================================================
  //  4. NAVEGACIÓN: COMPRESIÓN, PROGRESO, PARALLAX, VIÑETA
  // ==========================================================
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
      if (scrollY > 80) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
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

  // ==========================================================
  //  5. NAV: INDICADOR DE SECCIÓN ACTIVA
  // ==========================================================
  var sections = document.querySelectorAll('section[id]');
  var navLinks = document.querySelectorAll('.nav-links a');

  if (sections.length && navLinks.length) {
    var observerOptions = {
      threshold: 0.25,
      rootMargin: '0px 0px -100px 0px'
    };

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

  // ==========================================================
  //  6. NAV: RIPPLE EFFECT AL HACER CLIC
  // ==========================================================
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

  // ==========================================================
  //  7. MENÚ HAMBURGUESA
  // ==========================================================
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

  // ==========================================================
  //  8. FADE-UP CON INTERSECTION OBSERVER
  // ==========================================================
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
      threshold: 0.2,  // aumentado de 0.1 a 0.2 para activar menos veces
      rootMargin: '0px 0px -40px 0px'
    });
    fadeElements.forEach(function(el) { fadeObserver.observe(el); });
  }

  // ==========================================================
  //  NUEVO RSVP: FORMULARIO CON VALIDACIÓN Y ENVÍO (SIN BARRA DE PROGRESO)
  // ==========================================================
  
  var rsvpForm = document.getElementById('rsvpForm');
  var formError = document.getElementById('rsvpFormError');
  var rsvpFormSuccess = document.getElementById('rsvpFormSuccess');
  var submitBtn = document.getElementById('rsvpSubmitBtn');
  var counterElement = document.getElementById('rsvpCounter');
  
  // --- Mostrar/ocultar campo de detalle de alergias ---
  var alergiasSelect = document.getElementById('rsvpAlergias');
  var alergiasDetalle = document.getElementById('rsvpAlergiasDetalle');
  if (alergiasSelect && alergiasDetalle) {
    alergiasSelect.addEventListener('change', function() {
      if (this.value === 'Otra (especificar)') {
        alergiasDetalle.style.display = 'block';
        alergiasDetalle.required = true;
      } else {
        alergiasDetalle.style.display = 'none';
        alergiasDetalle.required = false;
        alergiasDetalle.value = '';
      }
    });
  }
  
  // --- Mostrar/ocultar campo de niños ---
  var niniosCheck = document.getElementById('rsvpNiniosCheck');
  var niniosCountContainer = document.getElementById('niniosCountContainer');
  if (niniosCheck && niniosCountContainer) {
    niniosCheck.addEventListener('change', function() {
      niniosCountContainer.style.display = this.checked ? 'flex' : 'none';
    });
  }
  
  // --- Envío del formulario ---
  if (rsvpForm) {
    rsvpForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      formError.style.display = 'none';
      rsvpFormSuccess.style.display = 'none';
      
      var nombre = document.getElementById('rsvpNombre').value.trim();
      var email = document.getElementById('rsvpEmail').value.trim();
      var checkboxes = document.querySelectorAll('#eventCheckboxes input[type="checkbox"]:checked');
      
      if (!nombre || !email) {
        var errorMsg = '<?= $RSVP_ERROR_CAMPOS ?>' || 'Por favor, completa tu nombre y correo electrónico.';
        formError.textContent = errorMsg;
        formError.style.display = 'block';
        if (!nombre) document.getElementById('rsvpNombre').focus();
        else document.getElementById('rsvpEmail').focus();
        return;
      }
      
      if (checkboxes.length === 0) {
        formError.textContent = 'Por favor, selecciona al menos un evento al que asistirás.';
        formError.style.display = 'block';
        document.querySelector('#eventCheckboxes input[type="checkbox"]').focus();
        return;
      }
      
      var formData = {
        nombre: nombre,
        email: email,
        telefono: document.getElementById('rsvpTelefono').value.trim(),
        eventos: Array.from(checkboxes).map(function(cb) { return cb.value; }),
        acompanantes: parseInt(document.getElementById('rsvpAcompanantes').value) || 1,
        alergias: document.getElementById('rsvpAlergias').value,
        alergiasDetalle: document.getElementById('rsvpAlergiasDetalle').value.trim(),
        traeNinios: document.getElementById('rsvpNiniosCheck').checked ? 'Sí' : 'No',
        cuantosNinios: document.getElementById('rsvpCuantosNinios').value || 0,
        transporte: document.getElementById('rsvpTransporte').value,
        hotel: document.getElementById('rsvpHotel').value,
        mensaje: document.getElementById('rsvpMensaje').value.trim(),
        cancion: document.getElementById('rsvpCancion').value.trim()
      };
      
      submitBtn.disabled = true;
      submitBtn.querySelector('.btn-text').textContent = 'Enviando...';
      
      setStorage('rsvp_confirmado', formData);
      
      setTimeout(function() {
        var currentCount = parseInt(counterElement.textContent) || 120;
        currentCount++;
        counterElement.textContent = currentCount;
        setStorage('rsvp_count', currentCount);
        
        rsvpFormSuccess.style.display = 'block';
        var successText = document.getElementById('rsvpSuccessText');
        if (successText) {
          successText.textContent = '¡Gracias por confirmar! Te esperamos con los brazos abiertos.';
        }
        
        rsvpForm.querySelectorAll('.form-block, .form-actions').forEach(function(el) {
          el.style.display = 'none';
        });
        
        confettiEffect();
        
        submitBtn.disabled = false;
        submitBtn.querySelector('.btn-text').textContent = 'Confirmar mi asistencia';
        
      }, 1500);
    });
  }
  
  // --- Cargar datos guardados si ya confirmó ---
  function loadRsvpState() {
    var saved = getStorage('rsvp_confirmado');
    if (saved && rsvpForm) {
      rsvpFormSuccess.style.display = 'block';
      var successText = document.getElementById('rsvpSuccessText');
      if (successText) successText.textContent = '¡Ya has confirmado tu asistencia! 🙌';
      var small = rsvpFormSuccess.querySelector('small');
      if (small) small.textContent = 'Si necesitas modificar algún dato, contáctanos.';
      rsvpForm.querySelectorAll('.form-block, .form-actions').forEach(function(el) {
        el.style.display = 'none';
      });
    }
  }
  loadRsvpState();
  
  // --- Contador social con animación ---
  if (counterElement) {
    var savedCount = getStorage('rsvp_count');
    if (savedCount) {
      counterElement.textContent = savedCount;
    } else {
      var target = parseInt(counterElement.textContent);
      var current = 0;
      var duration = 2000;
      var startTime = performance.now();
      function animateCounter(currentTime) {
        var elapsed = currentTime - startTime;
        var progress = Math.min(elapsed / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        current = Math.round(eased * target);
        counterElement.textContent = current;
        if (progress < 1) requestAnimationFrame(animateCounter);
        else counterElement.textContent = target;
      }
      requestAnimationFrame(animateCounter);
    }
  }

  // ==========================================================
  //  CONFETTI (usado en RSVP y otros lugares) - OPTIMIZADO
  // ==========================================================
  function confettiEffect() {
    // Reducido de 30 a 15 confetis
    for (var i = 0; i < 15; i++) {
      var confetti = document.createElement('div');
      confetti.className = 'confetti-piece';
      var colors = ['#d4af37', '#f0ece6', '#b5ada6', '#8a8580'];
      var randomColor = colors[Math.floor(Math.random() * colors.length)];
      confetti.style.cssText = 'position: fixed; width: 6px; height: 6px; background: ' + randomColor + '; left: ' + (Math.random() * 100) + 'vw; top: -10px; border-radius: ' + (Math.random() > 0.5 ? '50%' : '2px') + '; opacity: ' + (Math.random() * 0.8 + 0.2) + '; z-index: 9999; pointer-events: none; animation: confettiFall ' + (Math.random() * 3 + 3) + 's linear forwards; animation-delay: ' + (Math.random() * 0.8) + 's;';
      document.body.appendChild(confetti);
      setTimeout(function(c) { c.remove(); }, 4000, confetti);
    }
  }

  // Estilos confetti (solo si no existen)
  if (!document.querySelector('#confettiStyles')) {
    var style = document.createElement('style');
    style.id = 'confettiStyles';
    style.textContent = '@keyframes confettiFall { 0% { transform: translateY(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(110vh) rotate(720deg); opacity: 0; } }';
    document.head.appendChild(style);
  }

  // ==========================================================
  //  12. DRESS CODE: MODAL DE DETALLES DE LOOKS
  // ==========================================================
  var detailButtons = document.querySelectorAll('.btn-detail');

  var modalHTML = '<div class="dresscode-modal" id="dresscodeModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle"><div class="modal-overlay" id="modalOverlay"></div><div class="modal-content"><button class="modal-close" id="modalClose" aria-label="Cerrar detalles"><i class="fas fa-times"></i></button><div class="modal-body" id="modalBody"></div></div></div>';
  document.body.insertAdjacentHTML('beforeend', modalHTML);

  var modalStyles = document.createElement('style');
  modalStyles.textContent = '.dresscode-modal{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:2rem;animation:modalFadeIn 0.4s cubic-bezier(0.22,1,0.36,1);}.dresscode-modal.open{display:flex;}@keyframes modalFadeIn{0%{opacity:0;transform:scale(0.95);}100%{opacity:1;transform:scale(1);}}.dresscode-modal .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);z-index:-1;}.dresscode-modal .modal-content{background:#1a1a1a;border-radius:20px;max-width:600px;width:100%;padding:2.5rem;position:relative;border:1px solid rgba(212,175,55,0.1);box-shadow:0 30px 80px rgba(0,0,0,0.5);max-height:90vh;overflow-y:auto;}.dresscode-modal .modal-close{position:absolute;top:1rem;right:1rem;background:none;border:none;color:#b5ada6;font-size:1.2rem;cursor:pointer;transition:color 0.3s ease;padding:0.5rem;}.dresscode-modal .modal-close:hover{color:#d4af37;}.dresscode-modal .modal-body h3{font-family:"Playfair Display",serif;font-size:2rem;color:#f0ece6;margin-bottom:0.5rem;}.dresscode-modal .modal-body .modal-subtitle{color:#d4af37;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:1.5rem;display:block;}.dresscode-modal .modal-body p{color:#b5ada6;line-height:1.8;margin-bottom:1.5rem;}.dresscode-modal .modal-body .modal-details{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;}.dresscode-modal .modal-body .modal-details .detail-item{background:rgba(255,255,255,0.02);padding:1rem;border-radius:12px;border:1px solid rgba(212,175,55,0.05);}.dresscode-modal .modal-body .modal-details .detail-item .label{font-size:0.6rem;text-transform:uppercase;letter-spacing:0.1em;color:#5a554f;display:block;margin-bottom:0.2rem;}.dresscode-modal .modal-body .modal-details .detail-item .value{color:#f0ece6;font-size:0.9rem;}.dresscode-modal .modal-body .modal-details .detail-item .value i{color:#d4af37;margin-right:0.4rem;}@media(max-width:768px){.dresscode-modal .modal-content{padding:1.5rem;margin:1rem;}.dresscode-modal .modal-body .modal-details{grid-template-columns:1fr;}.dresscode-modal .modal-body h3{font-size:1.6rem;}}@media(prefers-reduced-motion:reduce){.dresscode-modal{animation:none;}}';
  document.head.appendChild(modalStyles);

  var lookData = {
    1: {
      title: 'Chic Playero',
      subtitle: 'Viernes · Cóctel de bienvenida',
      description: 'Un estilo relajado pero sofisticado, perfecto para la brisa marina. Los tonos arena, beige y marfil se combinan con toques dorados para un look cálido y elegante.',
      details: {
        'Para ella': 'Vestido midi fluido, sandalias planas o de cuña, joyería dorada sencilla.',
        'Para él': 'Pantalón de lino, camisa blanca o beige, mocasines o alpargatas.',
        'Accesorios': 'Sombrero de ala ancha, gafas de sol, bolso de mimbre.',
        'Color clave': 'Arena y dorado'
      }
    },
    2: {
      title: 'Black Tie Opcional',
      subtitle: 'Sábado · Ceremonia y Recepción',
      description: 'La máxima elegancia para la noche más importante. El negro, el gris oscuro y el oro crean un look atemporal y sofisticado que hará brillar la ocasión.',
      details: {
        'Para ella': 'Vestido de gala largo o midi, tacón, joyería dorada o perlas.',
        'Para él': 'Traje oscuro o esmoquin, camisa blanca, pajarita o corbata.',
        'Accesorios': 'Clutch, gemelos, pañuelo de bolsillo.',
        'Color clave': 'Negro y oro'
      }
    },
    3: {
      title: 'Blanco Total',
      subtitle: 'Domingo · Brunch de Despedida',
      description: 'Pureza y luminosidad en un look completamente blanco. Ideal para un brunch elegante, con texturas y capas que aportan profundidad al conjunto.',
      details: {
        'Para ella': 'Vestido o conjunto blanco, sandalias doradas, accesorios en tonos marfil.',
        'Para él': 'Traje o pantalón blanco, camisa clara, mocasines o zapatos náuticos.',
        'Accesorios': 'Sombrero de paja, gafas de sol, bolso de rafia.',
        'Color clave': 'Blanco total con toques dorados'
      }
    },
    4: {
      title: 'Cocktail Elegante',
      subtitle: 'Sábado · Recepción y Baile',
      description: 'Un estilo sofisticado y festivo para la celebración. Los tonos oscuros se combinan con detalles dorados y burdeos para un look con carácter.',
      details: {
        'Para ella': 'Vestido cocktail, tacón, joyería dorada statement.',
        'Para él': 'Traje oscuro, camisa, corbata o pajarita.',
        'Accesorios': 'Clutch metalizado, gemelos, reloj elegante.',
        'Color clave': 'Negro, burdeos y oro'
      }
    }
  };

  function openLookModal(lookId) {
    var modal = document.getElementById('dresscodeModal');
    var body = document.getElementById('modalBody');
    var data = lookData[lookId];
    if (!modal || !body || !data) return;
    
    var detailsHTML = '';
    for (var key in data.details) {
      if (data.details.hasOwnProperty(key)) {
        detailsHTML += '<div class="detail-item"><span class="label">' + key + '</span><span class="value">' + data.details[key] + '</span></div>';
      }
    }
    
    body.innerHTML = '<h3 id="modalTitle">' + data.title + '</h3><span class="modal-subtitle">' + data.subtitle + '</span><p>' + data.description + '</p><div class="modal-details">' + detailsHTML + '</div><button class="btn btn-gold" style="width:100%; justify-content:center;" onclick="document.getElementById(\'dresscodeModal\').classList.remove(\'open\')">Entendido</button>';
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    var modal = document.getElementById('dresscodeModal');
    if (modal) {
      modal.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  detailButtons.forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var lookId = parseInt(this.dataset.look);
      openLookModal(lookId);
    });
  });

  document.getElementById('modalOverlay').addEventListener('click', closeModal);
  document.getElementById('modalClose').addEventListener('click', closeModal);

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeModal();
    }
  });

  // ==========================================================
  //  13. DRESS CODE: MOODBOARD BOTÓN
  // ==========================================================
  var moodboardBtn = document.querySelector('.dresscode-action .btn-gold');
  if (moodboardBtn) {
    moodboardBtn.addEventListener('click', function(e) {
      e.preventDefault();
      showToast('✨ Próximamente: Moodboard de estilo con referencias de moda para cada look.', 'info');
    });
  }

  // ==========================================================
  //  14. REGALOS: FILTROS POR CATEGORÍA
  // ==========================================================
  var giftTabs = document.querySelectorAll('.gifts-tab');

  function renderGifts(category) {
    category = category || 'all';
    var grid = document.getElementById('giftsGrid');
    if (!grid) return;
    var cards = grid.querySelectorAll('.gift-card');
    
    cards.forEach(function(card) {
      var cardCategory = card.dataset.category;
      if (category === 'all' || cardCategory === category) {
        card.classList.remove('hidden');
      } else {
        card.classList.add('hidden');
      }
    });
  }

  giftTabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      giftTabs.forEach(function(t) { t.classList.remove('active'); });
      this.classList.add('active');
      var category = this.dataset.category;
      renderGifts(category);
    });
  });

  // ==========================================================
  //  15. REGALOS: MODAL DE DETALLES Y RESERVA
  // ==========================================================

  var giftData = {
    1: {
      title: 'Luna de miel',
      category: 'experiencias',
      price: 'Desde $100',
      description: 'Contribuye a nuestra aventura soñada. Cada dólar nos acerca más a explorar nuevos horizontes juntos.',
      details: {
        'Destino': '🌴 Caribe o Europa',
        'Duración': '10 días',
        'Incluye': 'Vuelos, hotel y experiencias',
        'Estado': '✨ Disponible'
      }
    },
    2: {
      title: 'Cava de autor',
      category: 'objetos',
      price: '$50',
      description: 'Botellas seleccionadas de la mejor cosecha para brindar en nuestra boda y atesorar para siempre.',
      details: {
        'Tipo': '🥂 Cava brut nature',
        'Añada': '2018',
        'Botellas': '6 unidades',
        'Estado': '🍾 Disponible'
      }
    },
    3: {
      title: 'Álbum de lujo',
      category: 'objetos',
      price: '$80',
      description: 'Un álbum de edición limitada con las mejores fotografías de nuestra boda. Arte para recordar cada instante.',
      details: {
        'Formato': '📖 30x30 cm',
        'Páginas': '120 páginas',
        'Acabado': 'Tapa dura con foil dorado',
        'Estado': '📸 Disponible'
      }
    },
    4: {
      title: 'Vajilla de diseño',
      category: 'objetos',
      price: '$60',
      description: 'Piezas únicas de cerámica artesanal para nuestra mesa. Cada plato cuenta una historia.',
      details: {
        'Material': '🏺 Cerámica esmaltada',
        'Piezas': 'Servicio para 12',
        'Diseño': 'Minimalista con detalles dorados',
        'Estado': '🍽️ Disponible'
      }
    },
    5: {
      title: 'Cena romántica',
      category: 'experiencias',
      price: '$120',
      description: 'Una velada íntima en un restaurante con estrella Michelin para celebrar nuestro amor.',
      details: {
        'Restaurante': '🌟 2 estrellas Michelin',
        'Menú': 'Degustación con maridaje',
        'Incluye': 'Transporte privado',
        'Estado': '🌹 Disponible'
      }
    },
    6: {
      title: 'Fondo común',
      category: 'contribuciones',
      price: 'Desde $1',
      description: 'Contribuye con la cantidad que desees para ayudarnos a construir nuestro futuro juntos.',
      details: {
        'Flexibilidad': '💫 Total',
        'Destino': 'Nuestro hogar y proyectos',
        'Mínimo': '$1',
        'Estado': '🎁 Siempre disponible'
      }
    }
  };

  var giftModalHTML = '<div class="gift-modal" id="giftModal" role="dialog" aria-modal="true" aria-labelledby="giftModalTitle"><div class="modal-overlay" id="giftModalOverlay"></div><div class="modal-content"><button class="modal-close" id="giftModalClose" aria-label="Cerrar detalles"><i class="fas fa-times"></i></button><div class="modal-body" id="giftModalBody"></div></div></div>';
  document.body.insertAdjacentHTML('beforeend', giftModalHTML);

  var giftModalStyles = document.createElement('style');
  giftModalStyles.textContent = '.gift-modal{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:2rem;animation:modalFadeIn 0.4s cubic-bezier(0.22,1,0.36,1);}.gift-modal.open{display:flex;}@keyframes modalFadeIn{0%{opacity:0;transform:scale(0.95);}100%{opacity:1;transform:scale(1);}}.gift-modal .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);z-index:-1;}.gift-modal .modal-content{background:#1a1a1a;border-radius:20px;max-width:600px;width:100%;padding:2.5rem;position:relative;border:1px solid rgba(212,175,55,0.1);box-shadow:0 30px 80px rgba(0,0,0,0.5);max-height:90vh;overflow-y:auto;}.gift-modal .modal-close{position:absolute;top:1rem;right:1rem;background:none;border:none;color:#b5ada6;font-size:1.2rem;cursor:pointer;transition:color 0.3s ease;padding:0.5rem;}.gift-modal .modal-close:hover{color:#d4af37;}.gift-modal .modal-body h3{font-family:"Playfair Display",serif;font-size:2rem;color:#f0ece6;margin-bottom:0.3rem;}.gift-modal .modal-body .modal-subtitle{color:#d4af37;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:1.5rem;display:block;}.gift-modal .modal-body .modal-price{display:inline-block;padding:0.3rem 1.2rem;border:1px solid rgba(212,175,55,0.15);border-radius:50px;color:#d4af37;font-size:0.9rem;margin-bottom:1.5rem;}.gift-modal .modal-body p{color:#b5ada6;line-height:1.8;margin-bottom:1.5rem;}.gift-modal .modal-body .modal-details{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;}.gift-modal .modal-body .modal-details .detail-item{background:rgba(255,255,255,0.02);padding:1rem;border-radius:12px;border:1px solid rgba(212,175,55,0.05);}.gift-modal .modal-body .modal-details .detail-item .label{font-size:0.6rem;text-transform:uppercase;letter-spacing:0.1em;color:#5a554f;display:block;margin-bottom:0.2rem;}.gift-modal .modal-body .modal-details .detail-item .value{color:#f0ece6;font-size:0.9rem;}.gift-modal .modal-body .modal-details .detail-item .value i{color:#d4af37;margin-right:0.4rem;}.gift-modal .modal-body .modal-reserve{display:flex;gap:1rem;align-items:center;flex-wrap:wrap;margin-top:1rem;}.gift-modal .modal-body .modal-reserve .btn{flex:1;justify-content:center;min-width:140px;}.gift-modal .modal-body .modal-reserve .btn-reserved{background:rgba(212,175,55,0.08);border-color:#d4af37;color:#d4af37;cursor:default;}.gift-modal .modal-body .modal-reserve .btn-reserved i{margin-right:0.5rem;}.gift-modal .modal-body .modal-reserve .btn-reserving{opacity:0.6;cursor:wait;pointer-events:none;}.gift-modal .modal-body .modal-reserve .btn-success{background:#27ae60;color:#f0ece6;border-color:#27ae60;}.gift-modal .modal-body .modal-reserve .btn-success i{margin-right:0.5rem;}.gift-modal .modal-body .modal-reserve .btn-error{background:#e74c3c;color:#f0ece6;border-color:#e74c3c;}.gift-modal .modal-body .modal-success-message{background:rgba(39,174,96,0.1);border:1px solid rgba(39,174,96,0.2);border-radius:12px;padding:1rem;margin-top:1rem;color:#27ae60;font-size:0.9rem;text-align:center;animation:modalFadeIn 0.4s ease;}@media(max-width:768px){.gift-modal .modal-content{padding:1.5rem;margin:1rem;}.gift-modal .modal-body .modal-details{grid-template-columns:1fr;}.gift-modal .modal-body h3{font-size:1.6rem;}.gift-modal .modal-body .modal-reserve{flex-direction:column;}}@media(prefers-reduced-motion:reduce){.gift-modal{animation:none;}}';
  document.head.appendChild(giftModalStyles);

  function openGiftModal(giftId) {
    var modal = document.getElementById('giftModal');
    var body = document.getElementById('giftModalBody');
    var data = giftData[giftId];
    if (!modal || !body || !data) return;
    
    var detailsHTML = '';
    for (var key in data.details) {
      if (data.details.hasOwnProperty(key)) {
        detailsHTML += '<div class="detail-item"><span class="label">' + key + '</span><span class="value">' + data.details[key] + '</span></div>';
      }
    }
    
    var isReserved = getStorage('gift_' + giftId + '_reserved') === true;
    var reserveButtonHTML = isReserved ? '<button class="btn btn-reserved" disabled><i class="fas fa-check"></i> Reservado</button>' : '<button class="btn btn-gold" data-gift-reserve="' + giftId + '">Reservar este regalo</button>';
    
    body.innerHTML = '<h3 id="giftModalTitle">' + data.title + '</h3><span class="modal-subtitle">' + data.category.charAt(0).toUpperCase() + data.category.slice(1) + '</span><span class="modal-price">' + data.price + '</span><p>' + data.description + '</p><div class="modal-details">' + detailsHTML + '</div><div class="modal-reserve">' + reserveButtonHTML + '<button class="btn btn-sm" id="giftModalCloseBtn" style="border-color:rgba(255,255,255,0.1);color:#b5ada6;">Cerrar</button></div>';
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    
    var reserveBtn = body.querySelector('[data-gift-reserve]');
    if (reserveBtn) {
      reserveBtn.addEventListener('click', function() {
        var id = parseInt(this.dataset.giftReserve);
        
        if (getStorage('gift_' + id + '_reserved') === true) {
          this.classList.remove('btn-reserving');
          this.className = 'btn btn-reserved';
          this.innerHTML = '<i class="fas fa-check"></i> Reservado';
          this.disabled = true;
          showToast('Este regalo ya ha sido reservado.', 'warning');
          return;
        }
        
        this.classList.add('btn-reserving');
        this.textContent = 'Reservando...';
        this.disabled = true;
        
        setTimeout(function() {
          setStorage('gift_' + id + '_reserved', true);
          
          this.classList.remove('btn-reserving');
          this.className = 'btn btn-success';
          this.innerHTML = '<i class="fas fa-check-circle"></i> ¡Reservado con éxito!';
          this.disabled = true;
          
          updateGiftCounter();
          
          var card = document.querySelector('.gift-card[data-gift="' + id + '"]');
          if (card) {
            var reservedSpan = card.querySelector('.gift-reserved');
            if (reservedSpan) {
              var current = parseInt(reservedSpan.dataset.reserved) || 0;
              reservedSpan.dataset.reserved = current + 1;
              reservedSpan.textContent = (current + 1) + ' reservados';
              reservedSpan.classList.add('reserved');
            }
          }
          
          var successMsg = document.createElement('div');
          successMsg.className = 'modal-success-message';
          successMsg.innerHTML = '🎉 ¡Gracias! Tu generosidad significa el mundo para nosotros.';
          var reserveContainer = body.querySelector('.modal-reserve');
          if (reserveContainer) {
            reserveContainer.appendChild(successMsg);
          }
          
          showToast('¡Regalo reservado con éxito! Muchas gracias.', 'success');
          
        }.bind(this), 500);
      });
    }
    
    var closeBtn = body.querySelector('#giftModalCloseBtn');
    if (closeBtn) {
      closeBtn.addEventListener('click', closeGiftModal);
    }
  }

  function closeGiftModal() {
    var modal = document.getElementById('giftModal');
    if (modal) {
      modal.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  document.querySelectorAll('.btn-gift-detail').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var giftId = parseInt(this.dataset.gift);
      openGiftModal(giftId);
    });
  });

  document.getElementById('giftModalOverlay').addEventListener('click', closeGiftModal);
  document.getElementById('giftModalClose').addEventListener('click', closeGiftModal);

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeGiftModal();
    }
  });

  // ==========================================================
  //  16. REGALOS: CONTADOR DE REGALOS RESERVADOS
  // ==========================================================

  function updateGiftCounter() {
    var counter = document.getElementById('giftsCounter');
    if (!counter) return;
    
    var totalReserved = 0;
    var cards = document.querySelectorAll('.gift-card');
    cards.forEach(function(card) {
      var reservedSpan = card.querySelector('.gift-reserved');
      if (reservedSpan) {
        var count = parseInt(reservedSpan.dataset.reserved) || 0;
        totalReserved += count;
      }
    });
    
    if (totalReserved === 0) {
      for (var i = 1; i <= 6; i++) {
        if (getStorage('gift_' + i + '_reserved') === true) {
          totalReserved++;
        }
      }
    }
    
    if (counter.textContent !== String(totalReserved)) {
      counter.textContent = totalReserved;
      counter.classList.remove('pop');
      void counter.offsetWidth;
      counter.classList.add('pop');
    }
  }

  updateGiftCounter();

  // ==========================================================
  //  17. REGALOS: BOTÓN PRINCIPAL
  // ==========================================================

  var mainGiftButton = document.getElementById('giftsMainButton');
  if (mainGiftButton) {
    mainGiftButton.addEventListener('click', function(e) {
      e.preventDefault();
      showToast('✨ Próximamente: Lista de bodas completa con todas las opciones de regalos.', 'info');
    });
  }

  // ==========================================================
  //  18. HISTORIA: VIDEO PLACEHOLDER
  // ==========================================================
  var videoPlaceholder = document.getElementById('storyVideo');

  if (videoPlaceholder) {
    videoPlaceholder.addEventListener('click', function() {
      this.style.transform = 'scale(0.97)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      
      var playBtn = this.querySelector('.video-play-btn i');
      if (playBtn) {
        playBtn.className = 'fas fa-spinner fa-pulse';
        setTimeout(function() {
          playBtn.className = 'fas fa-play';
        }, 1500);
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

  // ==========================================================
  //  19. HISTORIA: BOTÓN DE GALERÍA
  // ==========================================================
  var galleryBtn = document.getElementById('storyGalleryBtn');

  if (galleryBtn) {
    galleryBtn.addEventListener('click', function(e) {
      e.preventDefault();
      this.style.transform = 'scale(0.95)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      showToast('📸 Galería de momentos: Próximamente podrás ver todas las fotos de nuestra historia.', 'info');
    });
  }

  // ==========================================================
  //  20. HISTORIA: EFECTO TYPEWRITER
  // ==========================================================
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
              setTimeout(function() {
                typewriterElement.style.borderRight = 'none';
              }, 1500);
            }
          }, 40);
          typewriterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    
    typewriterObserver.observe(typewriterElement.parentElement);
  }

  // ==========================================================
  //  21. HISTORIA: INTERACCIÓN EN MOMENTOS
  // ==========================================================
  var storyMoments = document.querySelectorAll('.story-moment');
  storyMoments.forEach(function(moment) {
    moment.addEventListener('click', function(e) {
      if (e.target.closest('.moment-text') || e.target.closest('.moment-icon')) {
        var tooltip = this.querySelector('.moment-tooltip');
        if (tooltip) {
          var isVisible = tooltip.style.display === 'inline-block';
          tooltip.style.display = isVisible ? 'none' : 'inline-block';
          if (!isVisible) {
            tooltip.style.animation = 'tooltipFade 0.3s ease forwards';
          }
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

  // ==========================================================
  //  22. ALOJAMIENTO: HOTEL DETAIL MODAL
  // ==========================================================

  var hotelData = {
    1: {
      title: 'Resort [Nombre]',
      location: '[Ciudad]',
      price: 'Desde [precio] por noche',
      description: 'Un resort de lujo con todas las comodidades para una estancia inolvidable. Disfruta de piscinas, spa y gastronomía de primer nivel.',
      details: {
        'Habitaciones': 'Suite Deluxe, Junior Suite, Suite Presidencial',
        'Servicios': 'Spa, piscina, restaurante 5*, gimnasio',
        'Distancia': '5 min del evento en transporte privado',
        'Tarifa especial': '10% de descuento para invitados'
      }
    },
    2: {
      title: 'Hotel Boutique [Nombre]',
      location: '[Ciudad]',
      price: 'Desde [precio] por noche',
      description: 'Un hotel de encanto con atención personalizada y un ambiente íntimo. Perfecto para quienes buscan exclusividad y tranquilidad.',
      details: {
        'Habitaciones': 'Suite Junior, Suite Superior',
        'Servicios': 'Terraza, desayuno incluido, concierge',
        'Distancia': '10 min del evento',
        'Tarifa especial': 'Desayuno gratuito para invitados'
      }
    },
    3: {
      title: 'Apartamentos [Nombre]',
      location: '[Ciudad]',
      price: 'Desde [precio] por noche',
      description: 'Amplios apartamentos totalmente equipados, ideales para familias o grupos que buscan espacio y privacidad.',
      details: {
        'Habitaciones': '2 y 3 habitaciones',
        'Servicios': 'Cocina, lavandería, estacionamiento',
        'Distancia': '15 min del evento',
        'Tarifa especial': 'Descuento por estancia prolongada'
      }
    }
  };

  var hotelModalHTML = '<div class="hotel-modal" id="hotelModal" role="dialog" aria-modal="true" aria-labelledby="hotelModalTitle"><div class="modal-overlay" id="hotelModalOverlay"></div><div class="modal-content"><button class="modal-close" id="hotelModalClose" aria-label="Cerrar detalles"><i class="fas fa-times"></i></button><div class="modal-body" id="hotelModalBody"></div></div></div>';
  document.body.insertAdjacentHTML('beforeend', hotelModalHTML);

  var hotelModalStyles = document.createElement('style');
  hotelModalStyles.textContent = '.hotel-modal{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:2rem;animation:modalFadeIn 0.4s cubic-bezier(0.22,1,0.36,1);}.hotel-modal.open{display:flex;}@keyframes modalFadeIn{0%{opacity:0;transform:scale(0.95);}100%{opacity:1;transform:scale(1);}}.hotel-modal .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);z-index:-1;}.hotel-modal .modal-content{background:#1a1a1a;border-radius:20px;max-width:600px;width:100%;padding:2.5rem;position:relative;border:1px solid rgba(212,175,55,0.1);box-shadow:0 30px 80px rgba(0,0,0,0.5);max-height:90vh;overflow-y:auto;}.hotel-modal .modal-close{position:absolute;top:1rem;right:1rem;background:none;border:none;color:#b5ada6;font-size:1.2rem;cursor:pointer;transition:color 0.3s ease;padding:0.5rem;}.hotel-modal .modal-close:hover{color:#d4af37;}.hotel-modal .modal-body h3{font-family:"Playfair Display",serif;font-size:2rem;color:#f0ece6;margin-bottom:0.3rem;}.hotel-modal .modal-body .modal-location{color:#b5ada6;font-size:0.9rem;margin-bottom:0.5rem;}.hotel-modal .modal-body .modal-location i{color:#d4af37;margin-right:0.3rem;}.hotel-modal .modal-body .modal-price{display:inline-block;padding:0.3rem 1.2rem;border:1px solid rgba(212,175,55,0.15);border-radius:50px;color:#d4af37;font-size:0.9rem;margin-bottom:1.5rem;}.hotel-modal .modal-body p{color:#b5ada6;line-height:1.8;margin-bottom:1.5rem;}.hotel-modal .modal-body .modal-details{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;}.hotel-modal .modal-body .modal-details .detail-item{background:rgba(255,255,255,0.02);padding:1rem;border-radius:12px;border:1px solid rgba(212,175,55,0.05);}.hotel-modal .modal-body .modal-details .detail-item .label{font-size:0.6rem;text-transform:uppercase;letter-spacing:0.1em;color:#5a554f;display:block;margin-bottom:0.2rem;}.hotel-modal .modal-body .modal-details .detail-item .value{color:#f0ece6;font-size:0.9rem;}.hotel-modal .modal-body .modal-actions{display:flex;gap:1rem;flex-wrap:wrap;}.hotel-modal .modal-body .modal-actions .btn{flex:1;justify-content:center;min-width:120px;}.hotel-modal .modal-body .modal-actions .btn-maps{border-color:rgba(255,255,255,0.1);color:#b5ada6;}.hotel-modal .modal-body .modal-actions .btn-maps:hover{border-color:#d4af37;color:#d4af37;}@media(max-width:768px){.hotel-modal .modal-content{padding:1.5rem;margin:1rem;}.hotel-modal .modal-body .modal-details{grid-template-columns:1fr;}.hotel-modal .modal-body h3{font-size:1.6rem;}.hotel-modal .modal-body .modal-actions{flex-direction:column;}}@media(prefers-reduced-motion:reduce){.hotel-modal{animation:none;}}';
  document.head.appendChild(hotelModalStyles);

  function openHotelModal(hotelId) {
    var modal = document.getElementById('hotelModal');
    var body = document.getElementById('hotelModalBody');
    var data = hotelData[hotelId];
    if (!modal || !body || !data) return;
    
    var detailsHTML = '';
    for (var key in data.details) {
      if (data.details.hasOwnProperty(key)) {
        detailsHTML += '<div class="detail-item"><span class="label">' + key + '</span><span class="value">' + data.details[key] + '</span></div>';
      }
    }
    
    body.innerHTML = '<h3 id="hotelModalTitle">' + data.title + '</h3><div class="modal-location"><i class="fas fa-map-pin"></i> ' + data.location + '</div><span class="modal-price">' + data.price + '</span><p>' + data.description + '</p><div class="modal-details">' + detailsHTML + '</div><div class="modal-actions"><button class="btn btn-gold" id="hotelReserveBtn">Reservar ahora</button><button class="btn btn-maps" id="hotelMapsBtn"><i class="fas fa-map-marked-alt"></i> Ver en mapa</button><button class="btn btn-sm" id="hotelModalCloseBtn" style="border-color:rgba(255,255,255,0.1);color:#b5ada6;">Cerrar</button></div>';
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    
    var reserveBtn = body.querySelector('#hotelReserveBtn');
    if (reserveBtn) {
      reserveBtn.addEventListener('click', function() {
        showToast('🔗 Serás redirigido a la página de reserva del hotel.', 'info');
      });
    }
    
    var mapsBtn = body.querySelector('#hotelMapsBtn');
    if (mapsBtn) {
      mapsBtn.addEventListener('click', function() {
        showToast('🗺️ Abriendo Google Maps con la ubicación del hotel.', 'info');
      });
    }
    
    var closeBtn = body.querySelector('#hotelModalCloseBtn');
    if (closeBtn) {
      closeBtn.addEventListener('click', closeHotelModal);
    }
  }

  function closeHotelModal() {
    var modal = document.getElementById('hotelModal');
    if (modal) {
      modal.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  document.querySelectorAll('.btn-hotel-detail').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var hotelId = parseInt(this.dataset.hotel);
      openHotelModal(hotelId);
    });
  });

  document.getElementById('hotelModalOverlay').addEventListener('click', closeHotelModal);
  document.getElementById('hotelModalClose').addEventListener('click', closeHotelModal);

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeHotelModal();
    }
  });

  // ==========================================================
  //  23. ALOJAMIENTO: MAPA PLACEHOLDER
  // ==========================================================
  var mapPlaceholder = document.getElementById('lodgingMap');
  if (mapPlaceholder) {
    mapPlaceholder.addEventListener('click', function() {
      this.style.transform = 'scale(0.97)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      showToast('🗺️ Mapa interactivo: Próximamente podrás ver la ubicación de todos los hoteles y lugares del evento.', 'info');
    });
    mapPlaceholder.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
    });
  }

  // ==========================================================
  //  24. ALOJAMIENTO: BOTONES DE SERVICIO
  // ==========================================================
  document.querySelectorAll('.btn-service').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var isTransfer = this.classList.contains('transfer');
      if (isTransfer) {
        showToast('🚐 Solicitud de transfer enviada. Te contactaremos en breve para confirmar los detalles.', 'success');
      } else {
        showToast('📧 Mensaje enviado al concierge. Te responderemos en menos de 24 horas.', 'success');
      }
    });
  });

  // ==========================================================
  //  25. PROGRAMA: TABS CON SLIDER
  // ==========================================================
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
    
    setTimeout(function() {
      isProgramAnimating = false;
    }, 600);
  }

  programTabs.forEach(function(tab, index) {
    tab.addEventListener('click', function(e) {
      e.preventDefault();
      if (!this.classList.contains('active')) {
        activateTab(index);
      }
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
  if (!hasActive && programTabs.length > 0) {
    activateTab(0);
  }

  // ==========================================================
  //  26. PROGRAMA: BOTÓN DE DESCARGA
  // ==========================================================
  document.querySelectorAll('.btn-panel-download').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      this.style.transform = 'scale(0.95)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      showToast('📄 Descargando el programa completo en PDF... (Próximamente disponible)', 'info');
    });
  });

  // ==========================================================
  //  NUEVA SECCIÓN MÚSICA: REPRODUCTOR YOUTUBE + VOTACIÓN
  // ==========================================================
  
  // --- Datos iniciales de las canciones (con votos de ejemplo) ---
  var defaultSongs = [
    { id: 1, title: 'Perfect', artist: 'Ed Sheeran', votes: 12 },
    { id: 2, title: 'Fly Me To The Moon', artist: 'Frank Sinatra', votes: 9 },
    { id: 3, title: "Can't Help Falling In Love", artist: 'Elvis Presley', votes: 7 },
    { id: 4, title: 'All of Me', artist: 'John Legend', votes: 6 },
    { id: 5, title: 'La Vie En Rose', artist: 'Édith Piaf', votes: 5 }
  ];
  
  // --- Cargar canciones desde localStorage o usar las default ---
  function loadSongs() {
    var saved = getStorage('music_songs');
    if (saved && Array.isArray(saved) && saved.length > 0) {
      return saved;
    } else {
      setStorage('music_songs', defaultSongs);
      return defaultSongs;
    }
  }
  
  // --- Guardar canciones en localStorage ---
  function saveSongs(songs) {
    setStorage('music_songs', songs);
  }
  
  // --- Renderizar la lista de votación ---
  function renderVoteList(songs) {
    var container = document.getElementById('voteList');
    if (!container) return;
    
    var sorted = songs.slice().sort(function(a, b) { return b.votes - a.votes; });
    
    var html = '';
    sorted.forEach(function(song, index) {
      var rank = index + 1;
      var isTop = rank <= 3;
      html += '<div class="vote-item" data-id="' + song.id + '">';
      html += '<div class="vote-rank ' + (isTop ? 'top' : '') + '">#' + rank + '</div>';
      html += '<div class="vote-info"><span class="vote-title">' + song.title + '</span><span class="vote-artist">' + song.artist + '</span></div>';
      html += '<div class="vote-actions"><span class="vote-count">' + song.votes + ' votos</span>';
      html += '<button class="btn btn-sm btn-vote" data-id="' + song.id + '"><i class="fas fa-heart"></i> Votar</button></div></div>';
    });
    
    container.innerHTML = html;
    
    var totalVotes = songs.reduce(function(sum, s) { return sum + s.votes; }, 0);
    var counter = document.getElementById('musicCounter');
    if (counter) {
      counter.textContent = totalVotes;
      counter.classList.remove('pop');
      void counter.offsetWidth;
      counter.classList.add('pop');
    }
    
    saveSongs(songs);
  }
  
  // --- Manejar el voto ---
  function handleVote(songId) {
    var songs = loadSongs();
    var song = songs.find(function(s) { return s.id === songId; });
    if (!song) return;
    
    song.votes++;
    renderVoteList(songs);
    
    var message = document.getElementById('voteMessage');
    if (message) {
      message.style.display = 'block';
      setTimeout(function() {
        message.style.display = 'none';
      }, 3000);
    }
  }
  
  // --- Inicializar la votación ---
  function initMusicVoting() {
    var songs = loadSongs();
    renderVoteList(songs);
    
    var container = document.getElementById('voteList');
    if (container) {
      container.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-vote');
        if (btn) {
          e.preventDefault();
          var id = parseInt(btn.dataset.id);
          handleVote(id);
        }
      });
    }
  }
  
  initMusicVoting();

  // ==========================================================
  //  CONTADOR DE CUENTA REGRESIVA EN EL HERO
  // ==========================================================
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

  // ==========================================================
  //  31. FAQ: BUSCADOR EN VIVO
  // ==========================================================
  var faqSearch = document.getElementById('faqSearch');
  var faqItems = document.querySelectorAll('.faq-item');
  var faqNoResults = document.getElementById('faqNoResults');
  var searchHint = document.getElementById('searchHint');
  var faqTotalCount = document.getElementById('faqTotalCount');

  if (faqTotalCount) {
    faqTotalCount.textContent = faqItems.length;
  }

  function filterFaqItems(query, tag) {
    tag = tag || 'all';
    var hasResults = false;
    var visibleCount = 0;
    
    faqItems.forEach(function(item) {
      var question = item.querySelector('.faq-question h4')?.textContent?.toLowerCase() || '';
      var answer = item.querySelector('.faq-answer p')?.textContent?.toLowerCase() || '';
      var tags = item.dataset.tags || '';
      var category = item.dataset.category || '';
      
      var matchQuery = !query || question.includes(query) || answer.includes(query) || tags.includes(query);
      var matchTag = tag === 'all' || category === tag;
      
      var match = matchQuery && matchTag;
      
      if (match) {
        item.classList.remove('hidden');
        hasResults = true;
        visibleCount++;
      } else {
        item.classList.add('hidden');
        if (item.classList.contains('active')) {
          item.classList.remove('active');
          var toggle = item.querySelector('.faq-toggle i');
          if (toggle) toggle.className = 'fas fa-plus';
          var answerEl = item.querySelector('.faq-answer');
          if (answerEl) answerEl.style.maxHeight = '0';
        }
      }
    });
    
    if (faqNoResults) {
      if (!hasResults && (query.length > 0 || tag !== 'all')) {
        faqNoResults.classList.add('show');
      } else {
        faqNoResults.classList.remove('show');
      }
    }
    
    if (searchHint) {
      if (query.length > 0 || tag !== 'all') {
        var total = faqItems.length;
        var hidden = document.querySelectorAll('.faq-item.hidden').length;
        var visible = total - hidden;
        if (visible > 0) {
          searchHint.innerHTML = visible + ' resultados encontrados';
        } else {
          searchHint.innerHTML = 'No hay resultados';
        }
        searchHint.classList.add('active');
      } else {
        searchHint.textContent = 'Escribe para filtrar preguntas';
        searchHint.classList.remove('active');
      }
    }
    
    return visibleCount;
  }

  if (faqSearch && faqItems.length) {
    faqSearch.addEventListener('input', function() {
      var query = this.value.toLowerCase().trim();
      var activeTag = document.querySelector('.faq-tags .tag-btn.active');
      var tag = activeTag ? activeTag.dataset.tag : 'all';
      filterFaqItems(query, tag);
    });
  }

  // ==========================================================
  //  32. FAQ: TAGS/CATEGORÍAS
  // ==========================================================
  var tagBtns = document.querySelectorAll('.faq-tags .tag-btn');

  tagBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      tagBtns.forEach(function(b) { b.classList.remove('active'); });
      this.classList.add('active');
      
      var tag = this.dataset.tag;
      var query = faqSearch ? faqSearch.value.toLowerCase().trim() : '';
      filterFaqItems(query, tag);
    });
  });

  // ==========================================================
  //  33. FAQ: ACORDEÓN MEJORADO
  // ==========================================================
  faqItems.forEach(function(item) {
    var question = item.querySelector('.faq-question');
    if (!question) return;
    
    question.addEventListener('click', function() {
      var parent = this.closest('.faq-item');
      var isActive = parent.classList.contains('active');
      
      faqItems.forEach(function(other) {
        if (other !== parent && other.classList.contains('active')) {
          other.classList.remove('active');
          var otherToggle = other.querySelector('.faq-toggle i');
          if (otherToggle) otherToggle.className = 'fas fa-plus';
          var otherAnswer = other.querySelector('.faq-answer');
          if (otherAnswer) otherAnswer.style.maxHeight = '0';
        }
      });
      
      parent.classList.toggle('active');
      var toggle = parent.querySelector('.faq-toggle i');
      var answer = parent.querySelector('.faq-answer');
      
      if (parent.classList.contains('active')) {
        if (toggle) toggle.className = 'fas fa-minus';
        if (answer) {
          answer.style.maxHeight = answer.scrollHeight + 'px';
          setTimeout(function() {
            if (answer) answer.style.maxHeight = answer.scrollHeight + 'px';
          }, 10);
        }
      } else {
        if (toggle) toggle.className = 'fas fa-plus';
        if (answer) answer.style.maxHeight = '0';
      }
    });
    
    question.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
    });
  });

  // ==========================================================
  //  34. FAQ: BOTÓN DE DESCARGA PDF
  // ==========================================================
  var faqDownloadBtn = document.getElementById('faqDownloadBtn');
  if (faqDownloadBtn) {
    faqDownloadBtn.addEventListener('click', function(e) {
      e.preventDefault();
      this.style.transform = 'scale(0.95)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      showToast('📄 Descargando la guía completa del invitado en PDF... (Próximamente disponible)', 'info');
    });
  }

  // ==========================================================
  //  35. HASHTAG: COPIAR AL PORTAPAPELES
  // ==========================================================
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
        setTimeout(function() {
          copyFeedback.classList.remove('show');
        }, 2000);
      }
    }
  }

  // ==========================================================
  //  36. HASHTAG: FILTRO AR Y GALERÍA (BOTONES)
  // ==========================================================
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

  // ==========================================================
  //  37. HASHTAG: GALERÍA PLACEHOLDER - ANIMACIÓN DE CARGA
  // ==========================================================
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

  // ==========================================================
  //  38. THANKS: CORAZÓN INTERACTIVO (LIKE)
  // ==========================================================
  var thanksHeart = document.getElementById('thanksHeart');
  if (thanksHeart) {
    var isLiked = getStorage('thanksLiked', false);
    
    if (isLiked) {
      thanksHeart.classList.add('liked');
    }
    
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

  // ==========================================================
  //  39. THANKS: BOTÓN DE COMPARTIR (COMPARTIR NATIVO)
  // ==========================================================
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
        }).catch(function() {
          fallbackShare();
        });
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

  // ==========================================================
  //  40. THANKS: PARTÍCULAS (CREACIÓN DINÁMICA) - OPTIMIZADO
  // ==========================================================
  var particlesContainer = document.getElementById('thanksParticles');
  if (particlesContainer) {
    // Reducido de 16 a 8 partículas
    for (var i = 0; i < 8; i++) {
      var particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = Math.random() * 100 + '%';
      particle.style.top = Math.random() * 100 + '%';
      particle.style.width = (Math.random() * 3 + 1) + 'px';
      particle.style.height = particle.style.width;
      // Aumentada duración: de 8-18s a 15-25s
      particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
      particle.style.animationDelay = (Math.random() * 8) + 's';
      particle.style.opacity = Math.random() * 0.3 + 0.05;
      particlesContainer.appendChild(particle);
    }
  }

  // ==========================================================
  //  41. FOOTER: BOTÓN VOLVER ARRIBA
  // ==========================================================
  var backTopBtn = document.querySelector('.footer-backtop');
  if (backTopBtn) {
    backTopBtn.addEventListener('click', function(e) {
      e.preventDefault();
      this.style.transform = 'scale(0.95)';
      setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
      
      var hero = document.getElementById('hero');
      if (hero) {
        hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  }

  // ==========================================================
  //  42. OPTIMIZACIÓN: PAUSAR VÍDEO DEL HERO CUANDO NO ESTÁ VISIBLE
  // ==========================================================
  var heroVideoElement = document.querySelector('.hero-video');
  if (heroVideoElement) {
    var videoObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          heroVideoElement.play();
        } else {
          heroVideoElement.pause();
        }
      });
    }, { threshold: 0.1 });
    videoObserver.observe(heroVideoElement);
  }

  // ==========================================================
  //  LIBRO DE FIRMAS DIGITAL (con localStorage) - VERSIÓN SIMPLIFICADA Y SEGURA
  // ==========================================================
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
    if (firmasCount) {
      firmasCount.textContent = '(' + firmas.length + ')';
    }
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

  // ==========================================================
  //  COMPARTIR EN REDES SOCIALES (VERSIÓN SIMPLIFICADA Y SEGURA)
  // ==========================================================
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
          default:
            return;
        }
        if (url) {
          window.open(url, '_blank', 'width=600,height=400');
        }
      });
    });
  }

  function fallbackCopyUrl(text) {
    var textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    textarea.style.pointerEvents = 'none';
    document.body.appendChild(textarea);
    textarea.select();
    try {
      document.execCommand('copy');
      showToast('📋 Enlace copiado.', 'success');
    } catch (e) {
      showToast('No se pudo copiar el enlace.', 'error');
    }
    document.body.removeChild(textarea);
  }

}); // fin DOMContentLoaded