<section class="section-padding section-dates" id="fechas">
  <div class="dates-bg">
    <div class="dates-pattern points"></div>
    <div class="dates-pattern lines"></div>
  </div>
  
  <div class="dates-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="dates-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $FECHAS_TITLE ?></h2>
    <p class="section-subtitle"><?= $FECHAS_SUBTITLE ?></p>
    
    <div class="timeline-wrapper">
      <div class="timeline-rail"></div>
      
      <!-- Evento 1: Viernes -->
      <div class="timeline-item fade-up" data-event="1" style="animation-delay: 0.2s;">
        <div class="timeline-connector"></div>
        <div class="timeline-content-wrapper">
          <div class="timeline-info">
            <div class="timeline-day">
              <span class="day-name"><?= $DIAS['viernes']['nombre'] ?></span>
              <span class="day-number"><?= $DIAS['viernes']['numero'] ?></span>
            </div>
            <div class="timeline-details">
              <h3 class="event-title"><?= $DIAS['viernes']['evento'] ?></h3>
              <div class="event-details">
                <span><i class="fas fa-clock gold"></i> <?= $FECHAS_HORARIO_VIERNES ?></span>
                <span><i class="fas fa-map-pin gold"></i> <?= $LOCACION_1 ?>, <?= $CIUDAD ?></span>
              </div>
              <div class="event-dresscode">
                <span class="badge" data-tooltip="<?= $FECHAS_DRESS_VIERNES_TOOLTIP ?>"><?= $FECHAS_DRESS_VIERNES ?></span>
              </div>
              <button class="btn btn-cal" data-event="1">
                <i class="far fa-calendar-plus"></i> <span><?= $FECHAS_BTN_AGREGAR ?></span>
              </button>
            </div>
          </div>
          <div class="timeline-map">
            <iframe src="https://maps.google.com/maps?q=<?= urlencode($DIRECCION_1) ?>&output=embed" width="100%" height="200" style="border:0; border-radius:<?= BORDER_RADIUS_IMAGE ?>;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
      
      <div class="timeline-separator">
        <span class="diamond">◆</span>
        <span class="line"></span>
        <span class="diamond">◆</span>
      </div>
      
      <!-- Evento 2: Sábado -->
      <div class="timeline-item fade-up" data-event="2" style="animation-delay: 0.5s;">
        <div class="timeline-connector"></div>
        <div class="timeline-content-wrapper">
          <div class="timeline-info">
            <div class="timeline-day">
              <span class="day-name"><?= $DIAS['sabado']['nombre'] ?></span>
              <span class="day-number"><?= $DIAS['sabado']['numero'] ?></span>
              <span class="day-countdown" id="countdownBadge">Faltan 30 días</span>
            </div>
            <div class="timeline-details">
              <h3 class="event-title"><?= $DIAS['sabado']['evento'] ?></h3>
              <div class="event-details">
                <span><i class="fas fa-clock gold"></i> <?= $FECHAS_HORARIO_SABADO ?></span>
                <span><i class="fas fa-map-pin gold"></i> <?= $LOCACION_2 ?>, <?= $CIUDAD ?></span>
              </div>
              <div class="event-dresscode">
                <span class="badge" data-tooltip="<?= $FECHAS_DRESS_SABADO_TOOLTIP ?>"><?= $FECHAS_DRESS_SABADO ?></span>
              </div>
              <button class="btn btn-cal" data-event="2">
                <i class="far fa-calendar-plus"></i> <span><?= $FECHAS_BTN_AGREGAR ?></span>
              </button>
            </div>
          </div>
          <div class="timeline-map">
            <iframe src="https://maps.google.com/maps?q=<?= urlencode($DIRECCION_2) ?>&output=embed" width="100%" height="200" style="border:0; border-radius:<?= BORDER_RADIUS_IMAGE ?>;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
      
      <div class="timeline-separator">
        <span class="diamond">◆</span>
        <span class="line"></span>
        <span class="diamond">◆</span>
      </div>
      
      <!-- Evento 3: Domingo -->
      <div class="timeline-item fade-up" data-event="3" style="animation-delay: 0.8s;">
        <div class="timeline-connector"></div>
        <div class="timeline-content-wrapper">
          <div class="timeline-info">
            <div class="timeline-day">
              <span class="day-name"><?= $DIAS['domingo']['nombre'] ?></span>
              <span class="day-number"><?= $DIAS['domingo']['numero'] ?></span>
            </div>
            <div class="timeline-details">
              <h3 class="event-title"><?= $DIAS['domingo']['evento'] ?></h3>
              <div class="event-details">
                <span><i class="fas fa-clock gold"></i> <?= $FECHAS_HORARIO_DOMINGO ?></span>
                <span><i class="fas fa-map-pin gold"></i> <?= $LOCACION_3 ?>, <?= $CIUDAD ?></span>
              </div>
              <div class="event-dresscode">
                <span class="badge" data-tooltip="<?= $FECHAS_DRESS_DOMINGO_TOOLTIP ?>"><?= $FECHAS_DRESS_DOMINGO ?></span>
              </div>
              <button class="btn btn-cal" data-event="3">
                <i class="far fa-calendar-plus"></i> <span><?= $FECHAS_BTN_AGREGAR ?></span>
              </button>
            </div>
          </div>
          <div class="timeline-map">
            <iframe src="https://maps.google.com/maps?q=<?= urlencode($DIRECCION_3) ?>&output=embed" width="100%" height="200" style="border:0; border-radius:<?= BORDER_RADIUS_IMAGE ?>;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
    
    <div class="dates-map">
      <i class="fas fa-map-marked-alt gold"></i>
      <span><?= $FECHAS_MAPA_TEXT ?></span>
    </div>
    
    <div class="dates-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>