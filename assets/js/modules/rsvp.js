// ============================================================
//  RSVP - Formulario, validación, contador social, pasos
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var rsvpForm = document.getElementById('rsvpForm');
    var formError = document.getElementById('rsvpFormError');
    var rsvpFormSuccess = document.getElementById('rsvpFormSuccess');
    var submitBtn = document.getElementById('rsvpSubmitBtn');
    var counterElement = document.getElementById('rsvpCounter');

    // ===== CAMPOS CONDICIONALES CON TRANSICIÓN =====
    var alergiasSelect = document.getElementById('rsvpAlergias');
    var alergiasDetalleContainer = document.getElementById('alergiasDetalleContainer');
    var alergiasDetalle = document.getElementById('rsvpAlergiasDetalle');
    if (alergiasSelect && alergiasDetalleContainer) {
      alergiasSelect.addEventListener('change', function() {
        if (this.value === 'Otra (especificar)') {
          alergiasDetalleContainer.classList.add('open');
          alergiasDetalle.required = true;
          setTimeout(function() { alergiasDetalle.focus(); }, 300);
        } else {
          alergiasDetalleContainer.classList.remove('open');
          alergiasDetalle.required = false;
          alergiasDetalle.value = '';
        }
      });
    }

    var niniosCheck = document.getElementById('rsvpNiniosCheck');
    var niniosCountContainer = document.getElementById('niniosCountContainer');
    if (niniosCheck && niniosCountContainer) {
      niniosCheck.addEventListener('change', function() {
        if (this.checked) {
          niniosCountContainer.classList.add('open');
        } else {
          niniosCountContainer.classList.remove('open');
        }
      });
    }

    // ===== PASOS DE PROGRESO =====
    var steps = document.querySelectorAll('#rsvpSteps .step-dot');
    var progressFill = document.getElementById('rsvpProgressFill');
    var formBlocks = document.querySelectorAll('.form-block');

    function updateSteps(activeIndex) {
      // Actualizar dots
      steps.forEach(function(dot, index) {
        dot.classList.remove('active', 'completed');
        if (index < activeIndex) {
          dot.classList.add('completed');
        } else if (index === activeIndex) {
          dot.classList.add('active');
        }
      });
      // Actualizar barra
      if (progressFill) {
        var percent = (activeIndex / (steps.length - 1)) * 100;
        progressFill.style.width = percent + '%';
      }
    }

    // Observar cambios en los bloques para actualizar pasos
    if (formBlocks.length > 0 && steps.length > 0) {
      // Inicialmente paso 1 activo
      updateSteps(0);

      // Escuchar cambios en campos para avanzar pasos (solo orientativo)
      var firstBlockInputs = formBlocks[0].querySelectorAll('input, select, textarea');
      var secondBlockInputs = formBlocks[1] ? formBlocks[1].querySelectorAll('input[type="checkbox"]') : [];
      var thirdBlockInputs = formBlocks[2] ? formBlocks[2].querySelectorAll('input, select, textarea') : [];

      function checkStep1Complete() {
        var nombre = document.getElementById('rsvpNombre');
        var email = document.getElementById('rsvpEmail');
        if (nombre && email && nombre.value.trim() !== '' && email.value.trim() !== '') {
          updateSteps(1);
          return true;
        }
        return false;
      }

      function checkStep2Complete() {
        var checkboxes = document.querySelectorAll('#eventCheckboxes input[type="checkbox"]:checked');
        if (checkboxes.length > 0) {
          updateSteps(2);
          return true;
        }
        return false;
      }

      // Eventos para paso 1
      if (document.getElementById('rsvpNombre') && document.getElementById('rsvpEmail')) {
        document.getElementById('rsvpNombre').addEventListener('input', function() {
          if (checkStep1Complete()) {
            // Si paso 1 completo, revisar paso 2
            if (document.querySelectorAll('#eventCheckboxes input[type="checkbox"]:checked').length > 0) {
              updateSteps(2);
            }
          } else {
            updateSteps(0);
          }
        });
        document.getElementById('rsvpEmail').addEventListener('input', function() {
          if (checkStep1Complete()) {
            if (document.querySelectorAll('#eventCheckboxes input[type="checkbox"]:checked').length > 0) {
              updateSteps(2);
            }
          } else {
            updateSteps(0);
          }
        });
      }

      // Eventos para paso 2 (checkboxes)
      document.querySelectorAll('#eventCheckboxes input[type="checkbox"]').forEach(function(cb) {
        cb.addEventListener('change', function() {
          if (checkStep1Complete() && checkStep2Complete()) {
            updateSteps(2);
          } else if (checkStep1Complete()) {
            updateSteps(1);
          } else {
            updateSteps(0);
          }
        });
      });
    }

    // ===== ENVÍO DEL FORMULARIO =====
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

        // Estado de carga
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;

        setStorage('rsvp_confirmado', formData);

        setTimeout(function() {
          var currentCount = parseInt(counterElement.textContent) || 120;
          currentCount++;
          counterElement.textContent = currentCount;
          setStorage('rsvp_count', currentCount);
          counterElement.classList.remove('pop');
          void counterElement.offsetWidth;
          counterElement.classList.add('pop');

          // Mostrar éxito
          rsvpFormSuccess.style.display = 'block';
          var successText = document.getElementById('rsvpSuccessText');
          if (successText) successText.textContent = '¡Gracias por confirmar! Te esperamos con los brazos abiertos.';

          // Ocultar bloques del formulario
          rsvpForm.querySelectorAll('.form-block, .form-actions').forEach(function(el) {
            el.style.display = 'none';
          });

          // Cambiar estado del botón
          submitBtn.classList.remove('loading');
          submitBtn.classList.add('success');
          submitBtn.querySelector('.btn-text').textContent = '¡Confirmado!';
          submitBtn.querySelector('.btn-icon i').className = 'fas fa-check-circle';

          confettiEffect();

          submitBtn.disabled = false;
        }, 1500);
      });
    }

    // ===== CARGAR ESTADO GUARDADO =====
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
        submitBtn.classList.add('success');
        submitBtn.querySelector('.btn-text').textContent = '¡Confirmado!';
        submitBtn.querySelector('.btn-icon i').className = 'fas fa-check-circle';
        submitBtn.disabled = true;
      }
    }
    loadRsvpState();

    // ===== CONTADOR SOCIAL CON ANIMACIÓN =====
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
          else {
            counterElement.textContent = target;
            counterElement.classList.add('pop');
          }
        }
        requestAnimationFrame(animateCounter);
      }
    }
  });
})();