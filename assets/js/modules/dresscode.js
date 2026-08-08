// ============================================================
//  DRESSCODE - Modal de looks y moodboard
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var detailButtons = document.querySelectorAll('.btn-detail');
    var modalHTML = '<div class="dresscode-modal" id="dresscodeModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle"><div class="modal-overlay" id="modalOverlay"></div><div class="modal-content"><button class="modal-close" id="modalClose" aria-label="Cerrar detalles"><i class="fas fa-times"></i></button><div class="modal-body" id="modalBody"></div></div></div>';
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    var modalStyles = document.createElement('style');
    modalStyles.textContent = '.dresscode-modal{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:2rem;animation:modalFadeIn 0.4s cubic-bezier(0.22,1,0.36,1);}.dresscode-modal.open{display:flex;}@keyframes modalFadeIn{0%{opacity:0;transform:scale(0.95);}100%{opacity:1;transform:scale(1);}}.dresscode-modal .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);z-index:-1;}.dresscode-modal .modal-content{background:#1a1a1a;border-radius:20px;max-width:600px;width:100%;padding:2.5rem;position:relative;border:1px solid rgba(212,175,55,0.1);box-shadow:0 30px 80px rgba(0,0,0,0.5);max-height:90vh;overflow-y:auto;}.dresscode-modal .modal-close{position:absolute;top:1rem;right:1rem;background:none;border:none;color:#b5ada6;font-size:1.2rem;cursor:pointer;transition:color 0.3s ease;padding:0.5rem;}.dresscode-modal .modal-close:hover{color:#d4af37;}.dresscode-modal .modal-body h3{font-family:"Playfair Display",serif;font-size:2rem;color:#f0ece6;margin-bottom:0.5rem;}.dresscode-modal .modal-body .modal-subtitle{color:#d4af37;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:1.5rem;display:block;}.dresscode-modal .modal-body p{color:#b5ada6;line-height:1.8;margin-bottom:1.5rem;}.dresscode-modal .modal-body .modal-details{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;}.dresscode-modal .modal-body .modal-details .detail-item{background:rgba(255,255,255,0.02);padding:1rem;border-radius:12px;border:1px solid rgba(212,175,55,0.05);}.dresscode-modal .modal-body .modal-details .detail-item .label{font-size:0.6rem;text-transform:uppercase;letter-spacing:0.1em;color:#5a554f;display:block;margin-bottom:0.2rem;}.dresscode-modal .modal-body .modal-details .detail-item .value{color:#f0ece6;font-size:0.9rem;}.dresscode-modal .modal-body .modal-details .detail-item .value i{color:#d4af37;margin-right:0.4rem;}@media(max-width:768px){.dresscode-modal .modal-content{padding:1.5rem;margin:1rem;}.dresscode-modal .modal-body .modal-details{grid-template-columns:1fr;}.dresscode-modal .modal-body h3{font-size:1.6rem;}}@media(prefers-reduced-motion:reduce){.dresscode-modal{animation:none;}}';
    document.head.appendChild(modalStyles);

    var lookData = {
      1: { title: 'Chic Playero', subtitle: 'Viernes · Cóctel de bienvenida', description: 'Un estilo relajado pero sofisticado, perfecto para la brisa marina. Los tonos arena, beige y marfil se combinan con toques dorados para un look cálido y elegante.', details: { 'Para ella': 'Vestido midi fluido, sandalias planas o de cuña, joyería dorada sencilla.', 'Para él': 'Pantalón de lino, camisa blanca o beige, mocasines o alpargatas.', 'Accesorios': 'Sombrero de ala ancha, gafas de sol, bolso de mimbre.', 'Color clave': 'Arena y dorado' } },
      2: { title: 'Black Tie Opcional', subtitle: 'Sábado · Ceremonia y Recepción', description: 'La máxima elegancia para la noche más importante. El negro, el gris oscuro y el oro crean un look atemporal y sofisticado que hará brillar la ocasión.', details: { 'Para ella': 'Vestido de gala largo o midi, tacón, joyería dorada o perlas.', 'Para él': 'Traje oscuro o esmoquin, camisa blanca, pajarita o corbata.', 'Accesorios': 'Clutch, gemelos, pañuelo de bolsillo.', 'Color clave': 'Negro y oro' } },
      3: { title: 'Blanco Total', subtitle: 'Domingo · Brunch de Despedida', description: 'Pureza y luminosidad en un look completamente blanco. Ideal para un brunch elegante, con texturas y capas que aportan profundidad al conjunto.', details: { 'Para ella': 'Vestido o conjunto blanco, sandalias doradas, accesorios en tonos marfil.', 'Para él': 'Traje o pantalón blanco, camisa clara, mocasines o zapatos náuticos.', 'Accesorios': 'Sombrero de paja, gafas de sol, bolso de rafia.', 'Color clave': 'Blanco total con toques dorados' } },
      4: { title: 'Cocktail Elegante', subtitle: 'Sábado · Recepción y Baile', description: 'Un estilo sofisticado y festivo para la celebración. Los tonos oscuros se combinan con detalles dorados y burdeos para un look con carácter.', details: { 'Para ella': 'Vestido cocktail, tacón, joyería dorada statement.', 'Para él': 'Traje oscuro, camisa, corbata o pajarita.', 'Accesorios': 'Clutch metalizado, gemelos, reloj elegante.', 'Color clave': 'Negro, burdeos y oro' } }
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
      if (e.key === 'Escape') closeModal();
    });

    var moodboardBtn = document.querySelector('.dresscode-action .btn-gold');
    if (moodboardBtn) {
      moodboardBtn.addEventListener('click', function(e) {
        e.preventDefault();
        showToast('✨ Próximamente: Moodboard de estilo con referencias de moda para cada look.', 'info');
      });
    }
  });
})();