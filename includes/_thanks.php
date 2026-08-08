<section class="section-padding section-thanks" id="thanks">
  <div class="thanks-bg">
    <div class="thanks-particles" id="thanksParticles"></div>
  </div>
  
  <div class="thanks-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="thanks-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <div class="thanks-content fade-up" style="animation-delay: 0.2s;">
      <div class="thanks-heart" id="thanksHeart">
        <i class="fas fa-heart"></i>
        <span class="heart-pulse"></span>
      </div>
      
      <h2 class="thanks-quote"><?= $THANKS_QUOTE ?></h2>
      
      <div class="thanks-divider">
        <span class="line"></span>
        <span class="diamond">◆</span>
        <span class="line"></span>
      </div>
      
      <p class="thanks-message"><?= $THANKS_MESSAGE ?></p>
      <p class="thanks-couple">
        <span class="name"><?= $NOVIA ?></span>
        <span class="ampersand">&amp;</span>
        <span class="name"><?= $NOVIO ?></span>
      </p>
      
      <div class="thanks-detail">
        <i class="fas fa-camera"></i>
        <span><?= $THANKS_DETAIL_TEXT ?></span>
      </div>
      
      <div class="thanks-download" style="margin: 1.5rem 0 1.5rem 0;">
        <a href="<?= $URL_PDF_INVITACION ?>" download class="btn btn-gold" style="padding: 0.7rem 2.5rem; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.6rem;">
          <i class="fas fa-file-pdf"></i> <?= $THANKS_BTN_DESCARGAR ?>
        </a>
        <p style="font-size: 0.7rem; color: <?= COLOR_TEXT_PLACEHOLDER ?>; margin-top: 0.5rem; letter-spacing: 0.05em;"><?= $THANKS_DOWNLOAD_SUBTEXT ?></p>
      </div>
    </div>
    
    <div class="thanks-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>