<section class="section-padding section-hashtag" id="hashtag">
  <div class="hashtag-bg">
    <div class="hashtag-pattern"></div>
  </div>
  
  <div class="hashtag-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="hashtag-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $HASHTAG_TITLE ?></h2>
    <p class="section-subtitle"><?= $HASHTAG_SUBTITLE ?></p>
    
    <div class="hashtag-display fade-up" style="animation-delay: 0.2s;">
      <span class="hashtag-symbol">#</span>
      <span class="hashtag-text" id="hashtagText"><?= $HASHTAG ?></span>
      <div class="hashtag-actions-group">
        <button class="btn btn-sm btn-copy" id="copyHashtag" aria-label="Copiar hashtag">
          <i class="fas fa-copy"></i> <?= $HASHTAG_BTN_COPIAR ?>
        </button>
        <span class="copy-feedback" id="copyFeedback"><?= $HASHTAG_COPY_FEEDBACK ?></span>
      </div>
    </div>
    
    <div class="hashtag-steps fade-up" style="animation-delay: 0.4s;">
      <?php foreach ($HASHTAG_STEPS as $step): ?>
        <div class="step-item">
          <div class="step-icon-wrapper">
            <span class="step-number"><?= $step['number'] ?></span>
            <i class="fas <?= $step['icon'] ?>"></i>
          </div>
          <span class="step-text"><?= $step['text'] ?></span>
          <span class="step-desc"><?= $step['desc'] ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="hashtag-actions fade-up" style="animation-delay: 0.6s;">
      <?php foreach ($HASHTAG_BUTTONS as $btn): ?>
        <a href="#" class="btn btn-hashtag <?= $btn['class'] ?>" id="<?= $btn['id'] ?>">
          <i class="fas <?= $btn['icon'] ?>"></i>
          <span><?= $btn['text'] ?></span>
          <span class="btn-sub"><?= $btn['sub'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    
    <div class="hashtag-share fade-up" style="animation-delay: 0.7s;">
      <div class="share-divider">
        <span class="line"></span>
        <span class="diamond">◆</span>
        <span class="line"></span>
      </div>
      <p class="share-title"><?= $HASHTAG_SHARE_TITLE ?></p>
      <div class="compartir-buttons">
        <button class="btn social-btn facebook" data-social="facebook"><i class="fab fa-facebook-f"></i> Facebook</button>
        <button class="btn social-btn whatsapp" data-social="whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
        <button class="btn social-btn twitter" data-social="twitter"><i class="fab fa-x-twitter"></i> X</button>
        <button class="btn social-btn instagram" data-social="instagram"><i class="fab fa-instagram"></i> Instagram</button>
      </div>
    </div>
    
    <div class="hashtag-gallery fade-up" style="animation-delay: 0.9s;">
      <div class="gallery-grid" id="galleryGrid">
        <div id="ftwip2qme" style="width:100%; min-height:300px; grid-column: 1 / -1;"></div>
      </div>
      <p class="gallery-hint"><?= $HASHTAG_GALLERY_HINT ?></p>
    </div>
    
    <div class="hashtag-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>

<script>
  (function() {
    var container = document.getElementById('ftwip2qme');
    if (!container) return;
    if (container.hasChildNodes()) return;
    var newScript = document.createElement('script');
    newScript.src = 'https://wdg.fouita.com/widgets/0x4f3213.js';
    newScript.async = true;
    container.appendChild(newScript);
  })();
</script>