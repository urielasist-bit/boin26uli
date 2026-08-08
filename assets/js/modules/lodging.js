// ============================================================
//  LODGING - Hotel modal, mapa placeholder, servicios
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var hotelData = {
      1: { title: 'Resort [Nombre]', location: '[Ciudad]', price: 'Desde [precio] por noche', description: 'Un resort de lujo con todas las comodidades para una estancia inolvidable. Disfruta de piscinas, spa y gastronomía de primer nivel.', details: { 'Habitaciones': 'Suite Deluxe, Junior Suite, Suite Presidencial', 'Servicios': 'Spa, piscina, restaurante 5*, gimnasio', 'Distancia': '5 min del evento en transporte privado', 'Tarifa especial': '10% de descuento para invitados' } },
      2: { title: 'Hotel Boutique [Nombre]', location: '[Ciudad]', price: 'Desde [precio] por noche', description: 'Un hotel de encanto con atención personalizada y un ambiente íntimo. Perfecto para quienes buscan exclusividad y tranquilidad.', details: { 'Habitaciones': 'Suite Junior, Suite Superior', 'Servicios': 'Terraza, desayuno incluido, concierge', 'Distancia': '10 min del evento', 'Tarifa especial': 'Desayuno gratuito para invitados' } },
      3: { title: 'Apartamentos [Nombre]', location: '[Ciudad]', price: 'Desde [precio] por noche', description: 'Amplios apartamentos totalmente equipados, ideales para familias o grupos que buscan espacio y privacidad.', details: { 'Habitaciones': '2 y 3 habitaciones', 'Servicios': 'Cocina, lavandería, estacionamiento', 'Distancia': '15 min del evento', 'Tarifa especial': 'Descuento por estancia prolongada' } }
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
      if (reserveBtn) reserveBtn.addEventListener('click', function() { showToast('🔗 Serás redirigido a la página de reserva del hotel.', 'info'); });
      var mapsBtn = body.querySelector('#hotelMapsBtn');
      if (mapsBtn) mapsBtn.addEventListener('click', function() { showToast('🗺️ Abriendo Google Maps con la ubicación del hotel.', 'info'); });
      var closeBtn = body.querySelector('#hotelModalCloseBtn');
      if (closeBtn) closeBtn.addEventListener('click', closeHotelModal);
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
      if (e.key === 'Escape') closeHotelModal();
    });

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
  });
})();