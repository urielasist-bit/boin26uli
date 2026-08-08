// ============================================================
//  GIFTS - Filtros, modal y contador de regalos
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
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

    var giftData = {
      1: { title: 'Luna de miel', category: 'experiencias', price: 'Desde $100', description: 'Contribuye a nuestra aventura soñada. Cada dólar nos acerca más a explorar nuevos horizontes juntos.', details: { 'Destino': '🌴 Caribe o Europa', 'Duración': '10 días', 'Incluye': 'Vuelos, hotel y experiencias', 'Estado': '✨ Disponible' } },
      2: { title: 'Cava de autor', category: 'objetos', price: '$50', description: 'Botellas seleccionadas de la mejor cosecha para brindar en nuestra boda y atesorar para siempre.', details: { 'Tipo': '🥂 Cava brut nature', 'Añada': '2018', 'Botellas': '6 unidades', 'Estado': '🍾 Disponible' } },
      3: { title: 'Álbum de lujo', category: 'objetos', price: '$80', description: 'Un álbum de edición limitada con las mejores fotografías de nuestra boda. Arte para recordar cada instante.', details: { 'Formato': '📖 30x30 cm', 'Páginas': '120 páginas', 'Acabado': 'Tapa dura con foil dorado', 'Estado': '📸 Disponible' } },
      4: { title: 'Vajilla de diseño', category: 'objetos', price: '$60', description: 'Piezas únicas de cerámica artesanal para nuestra mesa. Cada plato cuenta una historia.', details: { 'Material': '🏺 Cerámica esmaltada', 'Piezas': 'Servicio para 12', 'Diseño': 'Minimalista con detalles dorados', 'Estado': '🍽️ Disponible' } },
      5: { title: 'Cena romántica', category: 'experiencias', price: '$120', description: 'Una velada íntima en un restaurante con estrella Michelin para celebrar nuestro amor.', details: { 'Restaurante': '🌟 2 estrellas Michelin', 'Menú': 'Degustación con maridaje', 'Incluye': 'Transporte privado', 'Estado': '🌹 Disponible' } },
      6: { title: 'Fondo común', category: 'contribuciones', price: 'Desde $1', description: 'Contribuye con la cantidad que desees para ayudarnos a construir nuestro futuro juntos.', details: { 'Flexibilidad': '💫 Total', 'Destino': 'Nuestro hogar y proyectos', 'Mínimo': '$1', 'Estado': '🎁 Siempre disponible' } }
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
            if (reserveContainer) reserveContainer.appendChild(successMsg);
            showToast('¡Regalo reservado con éxito! Muchas gracias.', 'success');
          }.bind(this), 500);
        });
      }
      var closeBtn = body.querySelector('#giftModalCloseBtn');
      if (closeBtn) closeBtn.addEventListener('click', closeGiftModal);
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
      if (e.key === 'Escape') closeGiftModal();
    });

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
          if (getStorage('gift_' + i + '_reserved') === true) totalReserved++;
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

    var mainGiftButton = document.getElementById('giftsMainButton');
    if (mainGiftButton) {
      mainGiftButton.addEventListener('click', function(e) {
        e.preventDefault();
        showToast('✨ Próximamente: Lista de bodas completa con todas las opciones de regalos.', 'info');
      });
    }
  });
})();