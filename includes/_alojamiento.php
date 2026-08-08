<section class="section-padding section-lodging" id="alojamiento">
  <div class="lodging-bg">
    <div class="lodging-pattern"></div>
  </div>
  
  <div class="lodging-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    
    <h2 class="section-title"><?= $LODGING_TITLE ?></h2>
    <p class="section-subtitle"><?= $LODGING_SUBTITLE ?></p>
    
    <div class="lodging-grid">
      <?php foreach ($HOTEL_DATA as $hotel): 
        // --- Procesar galería y portada ---
        $galeria = isset($hotel['galeria']) ? json_decode($hotel['galeria'], true) : [];
        $portada_idx = $hotel['portada'] ?? 0;
        $portada_url = isset($galeria[$portada_idx]) ? $galeria[$portada_idx] : null;
        $desc_larga = $hotel['descripcion_larga'] ?? $hotel['descripcion'] ?? '';
        
        // --- PROCESAR SERVICIOS ---
        $servicios_array = [];
        if (isset($hotel['servicios']) && !empty($hotel['servicios'])) {
            $decodificado = json_decode($hotel['servicios'], true);
            if (is_array($decodificado)) {
                $servicios_array = $decodificado;
            } else {
                $servicios_array = array_map('trim', explode(',', $hotel['servicios']));
                $servicios_array = array_filter($servicios_array);
            }
        }
      ?>
        <div class="lodging-card fade-up" data-hotel="<?= $hotel['id'] ?>" style="animation-delay: <?= 0.2 + (($hotel['id']-1)*0.2) ?>s;">
          <div class="card-visual" style="background: linear-gradient(135deg, <?= $GRADIENTES[$hotel['gradient']][0] ?>, <?= $GRADIENTES[$hotel['gradient']][1] ?>);">
            <?php if ($portada_url): ?>
              <img src="<?= htmlspecialchars($portada_url) ?>" alt="<?= htmlspecialchars($hotel['name']) ?>" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">
            <?php else: ?>
              <div class="card-icon" style="position:relative; z-index:1;">
                <i class="fas <?= $hotel['icon'] ?>"></i>
              </div>
            <?php endif; ?>
            <div class="card-badge <?= $hotel['badge_class'] ?>"><?= $hotel['badge'] ?></div>
            <div class="card-availability"><?= $hotel['availability'] ?></div>
          </div>
          <div class="card-content">
            <h3><?= $hotel['name'] ?></h3>
            <p class="card-location"><i class="fas fa-map-pin gold"></i> <?= $hotel['location'] ?></p>
            <p class="card-description"><?= $hotel['desc'] ?></p>
            
            <!-- SERVICIOS: mostrados como etiquetas (tags) -->
            <?php if (!empty($servicios_array)): ?>
              <div class="hotel-servicios" style="display:flex; flex-wrap:wrap; gap:0.4rem; margin:0.5rem 0 0.8rem 0;">
                <?php foreach ($servicios_array as $servicio): ?>
                  <span style="background:rgba(212,175,55,0.08); padding:0.1rem 0.8rem; border-radius:50px; font-size:0.65rem; color:#c8c2bc; border:1px solid rgba(212,175,55,0.08);"><?= htmlspecialchars($servicio) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            
            <div class="card-meta">
              <span class="card-price"><i class="fas fa-tag gold"></i> <?= $hotel['price'] ?></span>
              <span class="card-rating"><?= $hotel['rating'] ?></span>
            </div>
            <button class="btn btn-sm btn-hotel-detail" data-hotel="<?= $hotel['id'] ?>"><?= $LODGING_BTN_VER_OPCIONES ?></button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <!-- Servicios (transfer, concierge) -->
    <div class="lodging-services fade-up" style="animation-delay: 0.8s;">
      <?php foreach ($LODGING_SERVICES as $service): ?>
        <div class="service-card">
          <div class="service-icon-wrapper">
            <i class="fas <?= $service['icon'] ?>"></i>
            <span class="service-glow"></span>
          </div>
          <h4><?= $service['title'] ?></h4>
          <p><?= $service['desc'] ?></p>
          <div class="service-contact">
            <i class="fas <?= $service['contact_icon'] ?> gold"></i>
            <span><?= $service['contact_text'] ?></span>
          </div>
          <button class="btn btn-sm btn-service <?= $service['btn_class'] ?>"><?= $service['btn_text'] ?></button>
        </div>
      <?php endforeach; ?>
    </div>
    
  </div>
</section>

<!-- ============================================================ -->
<!-- MODAL DINÁMICO DE HOTEL (inyectado por JS) -->
<!-- ============================================================ -->
<div id="hotelDetailModal" class="hotel-modal" style="display:none;">
  <div class="modal-overlay" onclick="closeHotelDetail()"></div>
  <div class="modal-content">
    <button class="modal-close" onclick="closeHotelDetail()">&times;</button>
    <div class="modal-body" id="hotelDetailBody">
      <!-- Contenido generado por JS -->
    </div>
  </div>
</div>

<script>
// ============================================================
// DATOS DE HOTELES EMBEBIDOS (para el modal)
// ============================================================
window.HOTEL_DATA = <?= json_encode($HOTEL_DATA) ?>;

// ============================================================
// FUNCIONES PARA EL MODAL DE HOTEL
// ============================================================
function openHotelDetail(hotelId) {
    const modal = document.getElementById('hotelDetailModal');
    const body = document.getElementById('hotelDetailBody');
    const hotel = window.HOTEL_DATA.find(h => h.id == hotelId);
    if (!hotel) {
        showToast('Hotel no encontrado', 'error');
        return;
    }
    
    // Procesar galería
    let galeria = [];
    try {
        if (hotel.galeria) galeria = JSON.parse(hotel.galeria);
    } catch(e) { galeria = []; }
    const portadaIdx = hotel.portada || 0;
    const portada = galeria[portadaIdx] || null;
    
    // Procesar servicios (decodificar JSON)
    let servicios = [];
    if (hotel.servicios) {
        try {
            const parsed = JSON.parse(hotel.servicios);
            if (Array.isArray(parsed)) servicios = parsed;
            else if (typeof parsed === 'string') servicios = parsed.split(',').map(s => s.trim()).filter(s => s);
        } catch(e) {
            servicios = hotel.servicios.split(',').map(s => s.trim()).filter(s => s);
        }
    }
    
    // Construir HTML del modal
    let html = `
        <h3>${hotel.name}</h3>
        <div class="modal-location"><i class="fas fa-map-pin"></i> ${hotel.direccion || hotel.location || 'Ubicación no especificada'}</div>
        <span class="modal-price">${hotel.price}</span>
        ${portada ? `<div style="margin:1rem 0; border-radius:12px; overflow:hidden;"><img src="${portada}" alt="${hotel.name}" style="width:100%; max-height:300px; object-fit:cover;"></div>` : ''}
        <p>${hotel.descripcion_larga || hotel.descripcion || 'Descripción no disponible'}</p>
    `;
    
    // Servicios como etiquetas
    if (servicios.length > 0) {
        html += `<div style="margin:1rem 0;">
            <strong style="color:#d4af37;">Servicios:</strong>
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.3rem;">
                ${servicios.map(s => `<span style="background:rgba(212,175,55,0.08); padding:0.2rem 0.8rem; border-radius:50px; font-size:0.8rem; color:#c8c2bc; border:1px solid rgba(212,175,55,0.1);">${s}</span>`).join('')}
            </div>
        </div>`;
    }
    
    // Contacto
    if (hotel.telefono || hotel.email) {
        html += `<div style="margin:1rem 0; display:flex; gap:1.5rem; flex-wrap:wrap; font-size:0.9rem; color:#b5ada6;">
            ${hotel.telefono ? `<span><i class="fas fa-phone gold"></i> ${hotel.telefono}</span>` : ''}
            ${hotel.email ? `<span><i class="fas fa-envelope gold"></i> ${hotel.email}</span>` : ''}
        </div>`;
    }
    
    // Mapa (si hay coordenadas)
    if (hotel.coordenadas) {
        const coords = hotel.coordenadas.split(',').map(c => c.trim());
        if (coords.length === 2) {
            html += `<div style="margin:1rem 0; border-radius:12px; overflow:hidden;">
                <iframe src="https://maps.google.com/maps?q=${coords[0]},${coords[1]}&output=embed" width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
            </div>`;
        }
    } else if (hotel.direccion) {
        html += `<div style="margin:1rem 0; border-radius:12px; overflow:hidden;">
            <iframe src="https://maps.google.com/maps?q=${encodeURIComponent(hotel.direccion)}&output=embed" width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
        </div>`;
    }
    
    // Botón de acción
    html += `<div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
        <button class="btn btn-gold" onclick="closeHotelDetail()" style="flex:1; min-width:120px; justify-content:center;">Cerrar</button>
        <a href="#" class="btn" style="flex:1; min-width:120px; justify-content:center; border-color:rgba(255,255,255,0.1); color:#b5ada6;" onclick="showToast('📍 Abriendo Google Maps...', 'info')"><i class="fas fa-map-marked-alt"></i> Ver en mapa</a>
    </div>`;
    
    body.innerHTML = html;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeHotelDetail() {
    document.getElementById('hotelDetailModal').style.display = 'none';
    document.body.style.overflow = '';
}

function changeHotelPortrait(hotelId, idx) {
    const hotel = window.HOTEL_DATA.find(h => h.id == hotelId);
    if (!hotel) return;
    hotel.portada = idx;
    openHotelDetail(hotelId);
}

// Asignar eventos a los botones "Ver opciones"
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-hotel-detail').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const hotelId = this.dataset.hotel;
            openHotelDetail(hotelId);
        });
    });
});
</script>

<style>
/* Estilos para el modal de hotel en el frontend (similar al admin) */
.hotel-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    animation: modalFadeIn 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}
.hotel-modal.open { display: flex; }
@keyframes modalFadeIn {
    0% { opacity: 0; transform: scale(0.95); }
    100% { opacity: 1; transform: scale(1); }
}
.hotel-modal .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: -1;
}
.hotel-modal .modal-content {
    background: #1a1a1a;
    border-radius: 20px;
    max-width: 600px;
    width: 100%;
    padding: 2.5rem;
    position: relative;
    border: 1px solid rgba(212, 175, 55, 0.1);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
    max-height: 90vh;
    overflow-y: auto;
}
.hotel-modal .modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    color: #b5ada6;
    font-size: 1.2rem;
    cursor: pointer;
    transition: color 0.3s ease;
    padding: 0.5rem;
}
.hotel-modal .modal-close:hover { color: #d4af37; }
.hotel-modal .modal-body h3 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #f0ece6;
    margin-bottom: 0.3rem;
}
.hotel-modal .modal-body .modal-location {
    color: #b5ada6;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}
.hotel-modal .modal-body .modal-location i {
    color: #d4af37;
    margin-right: 0.3rem;
}
.hotel-modal .modal-body .modal-price {
    display: inline-block;
    padding: 0.3rem 1.2rem;
    border: 1px solid rgba(212, 175, 55, 0.15);
    border-radius: 50px;
    color: #d4af37;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}
.hotel-modal .modal-body p {
    color: #b5ada6;
    line-height: 1.8;
    margin-bottom: 1rem;
}
@media (max-width: 768px) {
    .hotel-modal .modal-content { padding: 1.5rem; margin: 1rem; }
    .hotel-modal .modal-body h3 { font-size: 1.6rem; }
}
</style>