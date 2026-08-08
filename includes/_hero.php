<!-- HERO - CON TODOS LOS TEXTOS CENTRALIZADOS -->
<section class="hero" id="hero" style="position: relative; min-height: 100vh; width: 100%; overflow: hidden; background: <?= COLOR_BG_ALT ?>;">

  <video autoplay muted loop playsinline webkit-playsinline preload="metadata" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
    <source src="<?= URL_VIDEO_HERO ?>" type="video/webm">
    Tu navegador no soporta videos.
  </video>

  <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: <?= COLOR_SHADOW_DARK ?>; z-index: 50; pointer-events: none;"></div>

  <div style="position: relative; z-index: 100; text-align: center; color: <?= COLOR_TEXT_PRIMARY ?>; padding: 0 2rem; max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh;">
    
    <p style="font-size: <?= FONT_SIZE_HERO_SUB ?>; font-weight: 200; letter-spacing: 0.4em; color: <?= HERO_TEXT_SUB ?>; text-shadow: 0 2px 20px rgba(0,0,0,0.8); margin-bottom: 1.2rem;">
      <?= $FECHA_INICIO ?> · <?= $FECHA_FIN ?> de <?= $MES ?> · <?= $CIUDAD ?>, <?= $PAIS ?>
    </p>

    <h1 style="font-family: '<?= FONT_PRIMARY ?>', <?= FONT_PRIMARY_FALLBACK ?>; font-weight: 300; font-size: <?= FONT_SIZE_H1 ?>; line-height: 1.2; letter-spacing: 0.04em; display: flex; flex-wrap: wrap; justify-content: center; align-items: baseline; gap: 0.3rem 1rem; text-shadow: 0 4px 40px rgba(0,0,0,0.9); margin: 0;">
      <span style="font-weight: 100; color: <?= COLOR_TEXT_PRIMARY ?>; letter-spacing: 0.02em;"><?= $NOVIA ?></span>
      <span style="font-weight: 700; color: <?= HERO_AMPERSAND ?>; font-size: 6rem; line-height: 1; text-shadow: 0 0 80px <?= COLOR_GOLD_GLOW ?>;">&amp;</span>
      <span style="font-weight: 100; color: <?= COLOR_TEXT_PRIMARY ?>; letter-spacing: 0.02em;"><?= $NOVIO ?></span>
    </h1>

    <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-top: 1.8rem;">
      <span style="width: 60px; height: 1px; background: linear-gradient(90deg, transparent, <?= COLOR_GOLD_GLOW ?>, transparent);"></span>
      <span style="color: <?= COLOR_GOLD ?>; font-size: 0.6rem; opacity: 0.8;">◆</span>
      <span style="width: 60px; height: 1px; background: linear-gradient(90deg, transparent, <?= COLOR_GOLD_GLOW ?>, transparent);"></span>
    </div>

    <!-- CONTADOR -->
    <div class="hero-countdown" id="countdown">
      <div class="countdown-item">
        <span class="countdown-number" id="days">00</span>
        <span class="countdown-label"><?= $HERO_COUNTDOWN_DAYS ?></span>
      </div>
      <div class="countdown-item">
        <span class="countdown-number" id="hours">00</span>
        <span class="countdown-label"><?= $HERO_COUNTDOWN_HOURS ?></span>
      </div>
      <div class="countdown-item">
        <span class="countdown-number" id="minutes">00</span>
        <span class="countdown-label"><?= $HERO_COUNTDOWN_MINUTES ?></span>
      </div>
      <div class="countdown-item">
        <span class="countdown-number" id="seconds">00</span>
        <span class="countdown-label"><?= $HERO_COUNTDOWN_SECONDS ?></span>
      </div>
    </div>

    <!-- BOTONES -->
    <div class="hero-actions" style="display: flex; gap: 1.5rem; margin-top: 2.5rem; flex-wrap: wrap; justify-content: center;">
      <button class="btn hero-btn" id="heroCalendarBtn" style="background: transparent; border-color: <?= HERO_BTN_BORDER ?>; color: <?= COLOR_GOLD ?>; padding: 0.8rem 2.5rem; font-size: <?= FONT_SIZE_BTN ?>;">
        <i class="fas fa-calendar-plus" style="margin-right: 0.5rem;"></i> <?= $HERO_BTN_CALENDARIO ?>
      </button>
      <a href="#rsvp" class="btn hero-btn btn-gold" style="padding: 0.8rem 2.5rem; font-size: <?= FONT_SIZE_BTN ?>; text-decoration: none; display: inline-flex; align-items: center; background: <?= COLOR_GOLD ?>; color: <?= COLOR_BG_CARD ?>; border-color: <?= COLOR_GOLD ?>;">
        <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> <?= $HERO_BTN_CONFIRMAR ?>
      </a>
    </div>

  </div>

  <div id="heroCurtain" style="position: fixed; inset: 0; z-index: 9999; background: <?= COLOR_BG_ALT ?>; opacity: 0; pointer-events: none; transition: opacity 0.9s cubic-bezier(0.77, 0, 0.18, 1);"></div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      var curtain = document.getElementById('heroCurtain');
      if (curtain) curtain.style.opacity = '0';
    }, 100);
  });

  document.addEventListener('DOMContentLoaded', function() {
    const calendarBtn = document.getElementById('heroCalendarBtn');
    if (!calendarBtn) return;
    calendarBtn.addEventListener('click', function(e) {
      e.preventDefault();
      const weddingDate = new Date(window.WEDDING_DATE || '2026-06-13');
      const year = weddingDate.getFullYear();
      const month = String(weddingDate.getMonth() + 1).padStart(2, '0');
      const day = String(weddingDate.getDate()).padStart(2, '0');
      const startTime = '17:00';
      const endTime = '02:00';
      const startDateTime = `${year}${month}${day}T${startTime.replace(':', '')}00`;
      let endDate = new Date(weddingDate);
      if (endTime < startTime) endDate.setDate(endDate.getDate() + 1);
      const endYear = endDate.getFullYear();
      const endMonth = String(endDate.getMonth() + 1).padStart(2, '0');
      const endDay = String(endDate.getDate()).padStart(2, '0');
      const endDateTime = `${endYear}${endMonth}${endDay}T${endTime.replace(':', '')}00`;
      const novia = window.NOVIA || 'María';
      const novio = window.NOVIO || 'José';
      const ciudad = window.CIUDAD || 'Tu Ciudad';
      const icsContent = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//Boda Maria Jose//ES',
        'BEGIN:VEVENT',
        `DTSTART:${startDateTime}`,
        `DTEND:${endDateTime}`,
        `SUMMARY:Boda de ${novia} y ${novio}`,
        `LOCATION:${ciudad}`,
        `DESCRIPTION:Ceremonia y recepción de ${novia} y ${novio}. Consulta todos los detalles en nuestra invitación digital.`,
        'END:VEVENT',
        'END:VCALENDAR'
      ].join('\r\n');
      const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = `boda-${novia}-${novio}.ics`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
      if (typeof showToast === 'function') {
        showToast('📅 Evento agregado a tu calendario', 'success');
      }
    });
  });
</script>