// ============================================================
//  UTILS - Funciones auxiliares globales
// ============================================================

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
  closeBtn.addEventListener('click', function() { removeToast(toast); });
  let timer = setTimeout(function() { removeToast(toast); }, duration);
  toast.addEventListener('mouseenter', function() { clearTimeout(timer); });
  toast.addEventListener('mouseleave', function() {
    timer = setTimeout(function() { removeToast(toast); }, duration);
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

function confettiEffect() {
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

// Añadir estilos de confetti si no existen
if (!document.querySelector('#confettiStyles')) {
  var style = document.createElement('style');
  style.id = 'confettiStyles';
  style.textContent = '@keyframes confettiFall { 0% { transform: translateY(0) rotate(0deg); opacity: 1; } 100% { transform: translateY(110vh) rotate(720deg); opacity: 0; } }';
  document.head.appendChild(style);
}

// Objeto App para organización (opcional)
window.App = window.App || {};