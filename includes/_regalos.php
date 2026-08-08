<section class="section-padding section-gifts" id="regalos">
  <div class="gifts-bg">
    <div class="gifts-pattern"></div>
  </div>
  
  <div class="gifts-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    
    <h2 class="section-title"><?= $GIFTS_TITLE ?></h2>
    <p class="section-subtitle"><?= $GIFTS_SUBTITLE ?></p>
    
    <div class="gifts-counter">
      <div class="counter-wrapper">
        <i class="fas fa-gift gold"></i>
        <span class="counter-number" id="giftsCounter">0</span>
      </div>
      <span class="counter-label"><?= $GIFTS_COUNTER_LABEL ?></span>
    </div>
    
    <div class="gifts-tabs" role="tablist">
      <?php foreach ($GIFTS_TABS as $tab): ?>
        <button class="gifts-tab <?= $tab['category'] === 'all' ? 'active' : '' ?>" data-category="<?= $tab['category'] ?>" role="tab" aria-selected="<?= $tab['category'] === 'all' ? 'true' : 'false' ?>"><?= $tab['label'] ?></button>
      <?php endforeach; ?>
    </div>
    
    <div class="gifts-grid" id="giftsGrid">
      <?php foreach ($GIFTS_DATA as $gift): 
        // Decodificar servicios
        $servicios_array = [];
        if (isset($gift['servicios']) && !empty($gift['servicios'])) {
            $decodificado = json_decode($gift['servicios'], true);
            if (is_array($decodificado)) {
                $servicios_array = $decodificado;
            } else {
                $servicios_array = array_map('trim', explode(',', $gift['servicios']));
                $servicios_array = array_filter($servicios_array);
            }
        }
      ?>
        <div class="gift-card fade-up" data-category="<?= $gift['category'] ?>" data-gift="<?= $gift['id'] ?>" style="animation-delay: <?= 0.2 + (($gift['id']-1)*0.2) ?>s;">
          <div class="gift-visual" style="background: linear-gradient(135deg, <?= $GRADIENTES[$gift['gradient']][0] ?>, <?= $GRADIENTES[$gift['gradient']][1] ?>);">
            <?php if (!empty($gift['imagen'])): ?>
              <img src="<?= htmlspecialchars($gift['imagen']) ?>" alt="<?= htmlspecialchars($gift['title']) ?>" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">
            <?php endif; ?>
            <div class="gift-icon" style="position:relative; z-index:1;">
              <i class="fas <?= $gift['icon'] ?>"></i>
            </div>
            <div class="gift-badge <?= $gift['badge_class'] ?>"><?= $gift['badge'] ?></div>
            <div class="gift-tooltip" aria-label="Información sobre reservas">
              <i class="fas fa-info-circle"></i>
              <span class="tooltip-text">Reserva este regalo y contribuye a nuestra aventura</span>
            </div>
          </div>
          <div class="gift-content">
            <div class="gift-header">
              <h3><?= $gift['title'] ?></h3>
              <span class="gift-category"><?= ucfirst($gift['category']) ?></span>
            </div>
            <p class="gift-description"><?= $gift['desc'] ?></p>
            
            <!-- SERVICIOS COMO TAGS -->
            <?php if (!empty($servicios_array)): ?>
              <div class="gift-servicios" style="display:flex; flex-wrap:wrap; gap:0.4rem; margin:0.5rem 0 0.8rem 0;">
                <?php foreach ($servicios_array as $servicio): ?>
                  <span style="background:rgba(212,175,55,0.08); padding:0.1rem 0.8rem; border-radius:50px; font-size:0.6rem; color:#c8c2bc; border:1px solid rgba(212,175,55,0.08);"><?= htmlspecialchars($servicio) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            
            <div class="gift-meta">
              <span class="gift-price"><?= $gift['price'] ?></span>
              <span class="gift-reserved" data-reserved="0">0 <?= $gift['reserved_label'] ?></span>
            </div>
            <button class="btn btn-sm btn-gift-detail" data-gift="<?= $gift['id'] ?>">Ver detalles</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="gifts-thanks fade-up" style="animation-delay: 1.4s;">
      <i class="fas fa-heart gold"></i>
      <p><?= $GIFTS_THANKS_TEXT ?></p>
      <span class="thanks-signature"><?= $GIFTS_THANKS_SIGNATURE ?></span>
    </div>
    
    <div class="gifts-action fade-up" style="animation-delay: 1.6s;">
      <a href="#" class="btn btn-gold" id="giftsMainButton">
        <i class="fas fa-gift"></i> <?= $GIFTS_BTN_PRINCIPAL ?>
      </a>
    </div>
    
  </div>
</section>

<!-- ============================================================ -->
<!-- MODAL DINÁMICO DE REGALO (mejorado) -->
<!-- ============================================================ -->
<div id="giftDetailModal" class="gift-modal" style="display:none;">
  <div class="modal-overlay" onclick="closeGiftDetail()"></div>
  <div class="modal-content">
    <button class="modal-close" onclick="closeGiftDetail()">&times;</button>
    <div class="modal-body" id="giftDetailBody">
      <!-- Contenido generado por JS -->
    </div>
  </div>
</div>

<script>
// ============================================================
// DATOS DE REGALOS EMBEBIDOS (para el modal)
// ============================================================
window.GIFT_DATA = <?= json_encode($GIFTS_DATA) ?>;

// ============================================================
// FUNCIONES PARA EL MODAL DE REGALO (mejorado)
// ============================================================
function openGiftDetail(giftId) {
    const modal = document.getElementById('giftDetailModal');
    const body = document.getElementById('giftDetailBody');
    const gift = window.GIFT_DATA.find(g => g.id == giftId);
    if (!gift) {
        showToast('Regalo no encontrado', 'error');
        return;
    }
    
    // Procesar servicios
    let servicios = [];
    if (gift.servicios) {
        try {
            const parsed = JSON.parse(gift.servicios);
            if (Array.isArray(parsed)) servicios = parsed;
            else if (typeof parsed === 'string') servicios = parsed.split(',').map(s => s.trim()).filter(s => s);
        } catch(e) {
            servicios = gift.servicios.split(',').map(s => s.trim()).filter(s => s);
        }
    }
    
    // Construir HTML del modal
    let html = `
        <h3>${gift.title}</h3>
        <span class="modal-subtitle">${gift.category.charAt(0).toUpperCase() + gift.category.slice(1)}</span>
        <span class="modal-price">${gift.price}</span>
        ${gift.imagen ? `<div style="margin:1rem 0; border-radius:12px; overflow:hidden;"><img src="${gift.imagen}" alt="${gift.title}" style="width:100%; max-height:300px; object-fit:cover;"></div>` : ''}
        <p>${gift.descripcion_larga || gift.desc || 'Descripción no disponible'}</p>
    `;
    
    // Servicios como etiquetas
    if (servicios.length > 0) {
        html += `<div style="margin:1rem 0;">
            <strong style="color:#d4af37;">Servicios incluidos:</strong>
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.3rem;">
                ${servicios.map(s => `<span style="background:rgba(212,175,55,0.08); padding:0.2rem 0.8rem; border-radius:50px; font-size:0.8rem; color:#c8c2bc; border:1px solid rgba(212,175,55,0.1);">${s}</span>`).join('')}
            </div>
        </div>`;
    }
    
    // Contacto
    if (gift.telefono || gift.email) {
        html += `<div style="margin:1rem 0; display:flex; gap:1.5rem; flex-wrap:wrap; font-size:0.9rem; color:#b5ada6;">
            ${gift.telefono ? `<span><i class="fas fa-phone gold"></i> ${gift.telefono}</span>` : ''}
            ${gift.email ? `<span><i class="fas fa-envelope gold"></i> ${gift.email}</span>` : ''}
        </div>`;
    }
    
    // Dirección / Mapa
    if (gift.direccion) {
        html += `<div style="margin:1rem 0; font-size:0.9rem; color:#b5ada6;">
            <i class="fas fa-map-pin gold"></i> ${gift.direccion}
        </div>`;
        if (gift.coordenadas) {
            const coords = gift.coordenadas.split(',').map(c => c.trim());
            if (coords.length === 2) {
                html += `<div style="margin:1rem 0; border-radius:12px; overflow:hidden;">
                    <iframe src="https://maps.google.com/maps?q=${coords[0]},${coords[1]}&output=embed" width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>`;
            }
        }
    }
    
    // Botones de acción
    html += `<div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
        <button class="btn btn-gold" onclick="closeGiftDetail()" style="flex:1; min-width:120px; justify-content:center;">Cerrar</button>
        <button class="btn" style="flex:1; min-width:120px; justify-content:center; border-color:rgba(255,255,255,0.1); color:#b5ada6;" onclick="showToast('🔗 Redirigiendo a la página de reserva...', 'info')">
            <i class="fas fa-gift"></i> Reservar ahora
        </button>
    </div>`;
    
    body.innerHTML = html;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeGiftDetail() {
    document.getElementById('giftDetailModal').style.display = 'none';
    document.body.style.overflow = '';
}

// Asignar eventos a los botones "Ver detalles"
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-gift-detail').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const giftId = this.dataset.gift;
            openGiftDetail(giftId);
        });
    });
});
</script>

<style>
/* ============================================================
   ESTILOS MEJORADOS PARA LA TARJETA DE REGALOS (frontend)
   ============================================================ */
.gift-card {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.04);
    overflow: hidden;
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.4s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.3s ease;
    position: relative;
    opacity: 0;
    transform: translateY(30px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}
.gift-card.visible {
    opacity: 1;
    transform: translateY(0);
}
.gift-card:hover {
    transform: translateY(-6px) scale(1.005);
    border-color: rgba(212, 175, 55, 0.12);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.25);
}
.gift-card:hover .gift-visual {
    transform: scale(1.02);
}
.gift-card:hover .gift-icon i {
    color: rgba(255, 255, 255, 0.15);
    transform: scale(1.05) rotate(-3deg);
}

.gift-card .gift-visual {
    position: relative;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
}
.gift-card .gift-visual::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 40%, rgba(0, 0, 0, 0.4));
    pointer-events: none;
    z-index: 1;
}
.gift-card .gift-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    inset: 0;
}
.gift-card .gift-visual .gift-icon {
    font-size: 3.5rem;
    color: rgba(255, 255, 255, 0.08);
    transition: all 0.4s ease;
    z-index: 2;
    position: relative;
}
.gift-card .gift-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    font-size: 0.5rem;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 0.2rem 0.8rem;
    border-radius: 50px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    z-index: 3;
    background: rgba(212, 175, 55, 0.15);
    border: 1px solid rgba(212, 175, 55, 0.15);
    color: #d4af37;
    backdrop-filter: blur(4px);
}
.gift-card .gift-badge.popular { background: rgba(212, 175, 55, 0.2); color: #d4af37; border-color: rgba(212, 175, 55, 0.25); }
.gift-card .gift-badge.limited { background: rgba(192, 57, 43, 0.2); color: #e74c3c; border-color: rgba(192, 57, 43, 0.25); }
.gift-card .gift-badge.unique { background: rgba(142, 68, 173, 0.2); color: #b07cd4; border-color: rgba(142, 68, 173, 0.25); }
.gift-card .gift-badge.new { background: rgba(39, 174, 96, 0.2); color: #27ae60; border-color: rgba(39, 174, 96, 0.25); }
.gift-card .gift-badge.romantic { background: rgba(231, 76, 60, 0.2); color: #e74c3c; border-color: rgba(231, 76, 60, 0.25); }
.gift-card .gift-badge.flexible { background: rgba(41, 128, 185, 0.2); color: #6ab0e6; border-color: rgba(41, 128, 185, 0.25); }

.gift-card .gift-tooltip {
    position: absolute;
    bottom: 1rem;
    left: 1rem;
    z-index: 3;
    cursor: help;
    color: rgba(255, 255, 255, 0.2);
    transition: color 0.3s ease;
}
.gift-card .gift-tooltip:hover {
    color: rgba(255, 255, 255, 0.4);
}
.gift-card .gift-tooltip .tooltip-text {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 50%;
    transform: translateX(-50%);
    background: rgba(10, 10, 10, 0.95);
    backdrop-filter: blur(10px);
    color: #d4af37;
    font-size: 0.55rem;
    font-weight: 300;
    padding: 0.4rem 1rem;
    border-radius: 8px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
    border: 1px solid rgba(212, 175, 55, 0.1);
    font-family: 'Montserrat', sans-serif;
    text-transform: none;
    letter-spacing: 0.02em;
}
.gift-card .gift-tooltip .tooltip-text::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 4px solid transparent;
    border-top-color: rgba(10, 10, 10, 0.95);
}
.gift-card .gift-tooltip:hover .tooltip-text {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

.gift-card .gift-content {
    padding: 1.5rem 1.8rem 1.8rem 1.8rem;
    background: #1a1a1a;
}
.gift-card .gift-content .gift-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.5rem;
    margin-bottom: 0.2rem;
}
.gift-card .gift-content h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 400;
    color: #f0ece6;
    margin: 0;
    letter-spacing: 0.02em;
}
.gift-card .gift-content .gift-category {
    font-size: 0.55rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #8a8580;
    background: rgba(255, 255, 255, 0.03);
    padding: 0.1rem 0.6rem;
    border-radius: 50px;
    border: 1px solid rgba(255, 255, 255, 0.03);
    white-space: nowrap;
    flex-shrink: 0;
}
.gift-card .gift-content .gift-description {
    font-size: 0.85rem;
    color: #b5ada6;
    line-height: 1.5;
    margin-bottom: 1rem;
    font-weight: 300;
}
.gift-card .gift-content .gift-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.gift-card .gift-content .gift-price {
    font-size: 1rem;
    font-weight: 500;
    color: #d4af37;
}
.gift-card .gift-content .gift-reserved {
    font-size: 0.65rem;
    color: #b5ada6;
    font-weight: 300;
    letter-spacing: 0.02em;
    transition: color 0.3s ease;
}
.gift-card .gift-content .gift-reserved.reserved {
    color: #d4af37;
}
.gift-card .gift-content .gift-reserved.reserved::before {
    content: '✓ ';
    font-weight: 700;
}

.gift-card .btn-gift-detail {
    width: 100%;
    justify-content: center;
    padding: 0.5rem 1.8rem;
    font-size: 0.6rem;
    border-color: rgba(212, 175, 55, 0.12);
    color: #d4af37;
    background: transparent;
    transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
    border-radius: 50px;
    font-weight: 400;
    letter-spacing: 0.08em;
}
.gift-card .btn-gift-detail:hover {
    background: rgba(212, 175, 55, 0.06);
    border-color: rgba(212, 175, 55, 0.25);
    color: #d4af37;
    transform: translateY(-1px);
    box-shadow: 0 4px 20px rgba(212, 175, 55, 0.03);
}

/* ============================================================
   MODAL DE REGALO
   ============================================================ */
.gift-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    animation: modalFadeIn 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}
.gift-modal.open { display: flex; }
@keyframes modalFadeIn {
    0% { opacity: 0; transform: scale(0.96); }
    100% { opacity: 1; transform: scale(1); }
}
.gift-modal .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    z-index: -1;
}
.gift-modal .modal-content {
    background: #1a1a1a;
    border-radius: 20px;
    max-width: 600px;
    width: 100%;
    padding: 2.5rem;
    position: relative;
    border: 1px solid rgba(212, 175, 55, 0.06);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
    max-height: 90vh;
    overflow-y: auto;
}
.gift-modal .modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    color: #b5ada6;
    font-size: 1.2rem;
    cursor: pointer;
    transition: color 0.25s ease;
    padding: 0.5rem;
}
.gift-modal .modal-close:hover { color: #d4af37; }
.gift-modal .modal-body h3 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #f0ece6;
    margin-bottom: 0.2rem;
    font-weight: 400;
}
.gift-modal .modal-body .modal-subtitle {
    color: #d4af37;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    margin-bottom: 1.2rem;
    display: block;
}
.gift-modal .modal-body .modal-price {
    display: inline-block;
    padding: 0.25rem 1.2rem;
    border: 1px solid rgba(212, 175, 55, 0.1);
    border-radius: 50px;
    color: #d4af37;
    font-size: 0.9rem;
    margin-bottom: 1.2rem;
}
.gift-modal .modal-body p {
    color: #b5ada6;
    line-height: 1.8;
    margin-bottom: 1.2rem;
    font-weight: 300;
}
@media (max-width: 768px) {
    .gift-modal .modal-content { padding: 1.5rem; margin: 1rem; }
    .gift-modal .modal-body h3 { font-size: 1.6rem; }
}
</style>