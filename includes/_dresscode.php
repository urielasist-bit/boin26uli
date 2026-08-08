<section class="section-padding section-dresscode" id="dresscode">
  <div class="dresscode-bg">
    <div class="dresscode-pattern"></div>
  </div>
  
  <div class="dresscode-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="dresscode-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $DRESS_TITLE ?></h2>
    <p class="section-subtitle"><?= $DRESS_SUBTITLE ?></p>
    
    <div class="dresscode-grid">
      <?php foreach ($DRESS_LOOKS as $look): ?>
        <div class="dresscode-card fade-up" data-look="<?= $look['id'] ?>" style="animation-delay: <?= 0.2 + (($look['id']-1)*0.2) ?>s;">
          <div class="card-visual" style="background: linear-gradient(135deg, <?= $GRADIENTES[$look['gradient']][0] ?>, <?= $GRADIENTES[$look['gradient']][1] ?>);">
            <div class="card-overlay">
              <span class="card-badge"><?= $look['badge'] ?></span>
            </div>
            <div class="card-icon">
              <i class="fas <?= $look['icon'] ?>"></i>
            </div>
          </div>
          <div class="card-content">
            <h3><?= $look['title'] ?></h3>
            <p><?= $look['desc'] ?></p>
            <div class="card-palette">
              <?php foreach ($look['palette'] as $color): ?>
                <span class="color-dot" style="background: <?= $color ?>;" title="<?= $color ?>"></span>
              <?php endforeach; ?>
            </div>
            <div class="card-formality">
              <span class="formality-label"><?= $look['formality'] ?></span>
              <div class="formality-bar">
                <span class="bar-fill" style="width: <?= $look['formality_width'] ?>%;"></span>
              </div>
            </div>
            <button class="btn btn-sm btn-detail" data-look="<?= $look['id'] ?>"><?= $DRESS_BTN_VER_DETALLES ?></button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="dresscode-tips fade-up" style="animation-delay: 1.0s;">
      <h4><?= $DRESS_TIPS_TITLE ?></h4>
      <div class="tips-grid">
        <?php foreach ($DRESS_TIPS as $tip): ?>
          <div class="tip-item">
            <i class="fas <?= $tip['icon'] ?>"></i>
            <span><?= $tip['text'] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div class="dresscode-action fade-up" style="animation-delay: 1.2s;">
      <a href="#" class="btn btn-gold"><?= $DRESS_BTN_MOODBOARD ?></a>
    </div>
    
    <div class="dresscode-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>