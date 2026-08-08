<section class="section-padding section-story" id="historia">
  <div class="story-bg">
    <div class="story-pattern"></div>
  </div>
  
  <div class="story-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="story-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $STORY_TITLE ?></h2>
    <p class="section-subtitle"><?= $STORY_SUBTITLE ?></p>
    
    <div class="story-timeline" role="list">
      <?php foreach ($STORY_MOMENTS as $idx => $moment): ?>
        <div class="story-moment fade-up" data-moment="<?= $idx+1 ?>" style="animation-delay: <?= 0.2 + ($idx*0.2) ?>s;" role="listitem">
          <div class="moment-marker">
            <span class="moment-year"><?= $moment['year'] ?></span>
            <span class="moment-dot" aria-hidden="true"></span>
            <span class="moment-connector"></span>
          </div>
          <div class="moment-content">
            <div class="moment-icon">
              <i class="fas <?= $moment['icon'] ?>"></i>
            </div>
            <div class="moment-text">
              <h4><?= $moment['title'] ?></h4>
              <p><?= $moment['desc'] ?></p>
              <span class="moment-tooltip"><?= $moment['tooltip'] ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="story-video-wrapper fade-up" style="animation-delay: 1.0s;">
      <div class="story-video-placeholder" id="storyVideo" role="button" tabindex="0" aria-label="Reproducir tráiler cinematográfico">
        <div class="video-frame">
          <div class="video-overlay">
            <div class="video-play-btn">
              <i class="fas fa-play"></i>
            </div>
            <span class="video-label"><?= $STORY_VIDEO_LABEL ?></span>
            <span class="video-duration"><?= $STORY_VIDEO_DURATION ?></span>
          </div>
          <div class="video-glow"></div>
          <div class="video-film-lines"></div>
        </div>
      </div>
    </div>
    
    <div class="story-quote fade-up" style="animation-delay: 1.2s;">
      <i class="fas fa-quote-left"></i>
      <p id="typewriterText"><?= $STORY_QUOTE_TEXT ?></p>
      <span class="quote-author"><?= $STORY_QUOTE_AUTHOR ?></span>
    </div>
    
    <div class="story-action fade-up" style="animation-delay: 1.4s;">
      <a href="#" class="btn btn-gold" id="storyGalleryBtn">
        <i class="fas fa-images"></i> <?= $STORY_BTN_GALERIA ?>
      </a>
    </div>
    
    <div class="story-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>