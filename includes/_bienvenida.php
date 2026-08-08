<section class="section-padding section-welcome" id="bienvenida">
  <div class="welcome-bg">
    <div class="welcome-pattern"></div>
    <div class="welcome-glow"></div>
  </div>
  
  <div class="welcome-flower">
    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
      <circle cx="60" cy="60" r="25" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>" class="petal petal1"/>
      <circle cx="60" cy="60" r="18" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>" class="petal petal2"/>
      <circle cx="60" cy="60" r="11" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>" class="petal petal3"/>
      <circle cx="60" cy="60" r="6" fill="<?= COLOR_GOLD ?>" opacity="0.25" class="petal petal4"/>
    </svg>
  </div>
  
  <div class="container fade-up">
    <div class="welcome-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <div class="welcome-subtitle"><?= $WELCOME_SUBTITLE ?></div>
    
    <h2 class="welcome-title"><?= $WELCOME_TITLE ?></h2>
    
    <div class="welcome-quote">
      <span class="quote-line"></span>
      <p><?= $WELCOME_QUOTE ?></p>
      <span class="quote-line"></span>
    </div>
    
    <div class="welcome-text">
      <p><?= $WELCOME_TEXT ?></p>
    </div>
    
    <div class="welcome-divider"></div>
    
    <a href="#fechas" class="btn btn-luxury">
      <span class="btn-text"><?= $WELCOME_BTN_TEXT ?></span>
      <span class="btn-icon">
        <i class="fas fa-arrow-right"></i>
        <i class="fas fa-rose" style="display: none;"></i>
      </span>
    </a>
  </div>
</section>