<section class="section-padding section-program" id="programa">
  <div class="program-bg">
    <div class="program-pattern"></div>
  </div>
  
  <div class="program-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="program-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $PROGRAM_TITLE ?></h2>
    <p class="section-subtitle"><?= $PROGRAM_SUBTITLE ?></p>
    
    <div class="program-tabs-wrapper">
      <div class="program-tabs" role="tablist">
        <?php foreach ($PROGRAM_DAYS as $idx => $day): ?>
          <button class="program-tab <?= $idx === 0 ? 'active' : '' ?>" data-day="<?= $day['id'] ?>" role="tab" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="panel-<?= $day['id'] ?>" id="tab-<?= $day['id'] ?>">
            <span class="tab-day"><?= $day['name'] ?></span>
            <span class="tab-sub"><?= $day['date'] ?></span>
          </button>
        <?php endforeach; ?>
        <span class="tab-slider" id="tabSlider"></span>
      </div>
    </div>
    
    <div class="program-panels">
      <?php foreach ($PROGRAM_DAYS as $idx => $day): ?>
        <div class="program-panel <?= $idx === 0 ? 'active' : '' ?>" id="panel-<?= $day['id'] ?>" role="tabpanel" aria-labelledby="tab-<?= $day['id'] ?>">
          <div class="panel-content">
            <div class="panel-header">
              <span class="panel-day"><?= $day['name'] ?> <?= $day['date'] ?></span>
              <span class="panel-theme">· <?= $day['theme'] ?></span>
              <span class="panel-badge <?= isset($day['badge_class']) ? $day['badge_class'] : '' ?>"><?= $day['badge'] ?></span>
            </div>
            <div class="panel-schedule">
              <?php foreach ($day['schedule'] as $item): ?>
                <div class="schedule-item <?= isset($item['highlight']) && $item['highlight'] ? 'highlight' : '' ?>">
                  <span class="schedule-dot" style="background: <?= $item['dot_color'] === 'gold' ? COLOR_GOLD : COLOR_TEXT_MUTED ?>; <?= isset($item['highlight']) && $item['highlight'] ? 'box-shadow: 0 0 15px '.COLOR_GOLD_GLOW.';' : '' ?>"></span>
                  <span class="schedule-time"><?= $item['time'] ?></span>
                  <span class="schedule-event"><?= $item['event'] ?></span>
                  <span class="schedule-location"><i class="fas fa-map-pin gold"></i> <?= $item['location'] ?></span>
                </div>
              <?php endforeach; ?>
            </div>
            
            <?php if ($idx === 1): ?>
              <div class="panel-menu" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid <?= COLOR_BORDER_SUBTLE ?>;">
                <h4 style="font-family: '<?= FONT_PRIMARY ?>', <?= FONT_PRIMARY_FALLBACK ?>; font-size: 1.3rem; font-weight: 400; color: <?= COLOR_GOLD ?>; margin-bottom: 1.2rem; text-align: center;">
                  <i class="fas fa-utensils gold"></i> <?= $PROGRAM_MENU_TITLE ?>
                </h4>
                <div class="menu-grid">
                  <?php foreach ($MENU as $categoria => $platos): ?>
                    <div class="menu-category">
                      <h3 class="menu-category-title"><i class="fas fa-utensils gold"></i> <?= htmlspecialchars($categoria) ?></h3>
                      <ul class="menu-platos">
                        <?php foreach ($platos as $plato): ?>
                          <li><?= htmlspecialchars($plato) ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
            
            <div class="panel-footer">
              <span class="panel-dresscode"><span class="dresscode-badge"><?= $day['dresscode'] ?></span></span>
            </div>
            <div class="panel-actions">
              <button class="btn btn-sm btn-panel-download"><i class="fas fa-download"></i> <?= $PROGRAM_BTN_DESCARGAR ?></button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="program-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>