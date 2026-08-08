<section class="section-padding section-music" id="musica">
  <div class="music-bg">
    <div class="music-pattern"></div>
    <div class="music-notes">
      <span class="note" style="left: 10%; animation-delay: 0s;">♪</span>
      <span class="note" style="left: 30%; animation-delay: 3s;">♫</span>
      <span class="note" style="left: 55%; animation-delay: 1.5s;">♬</span>
      <span class="note" style="left: 80%; animation-delay: 4.5s;">♪</span>
    </div>
  </div>
  
  <div class="music-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="music-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $MUSIC_TITLE ?></h2>
    <p class="section-subtitle"><?= $MUSIC_SUBTITLE ?></p>
    
    <div class="music-counter">
      <div class="counter-wrapper">
        <i class="fas fa-music gold"></i>
        <span class="counter-number" id="musicCounter">0</span>
      </div>
      <span class="counter-label"><?= $MUSIC_COUNTER_LABEL ?></span>
    </div>
    
    <div class="music-player fade-up" style="animation-delay: 0.2s;">
      <div class="player-placeholder" style="background: transparent; border: none; padding: 0; aspect-ratio: auto; height: auto;">
        <iframe width="100%" height="380" src="<?= $MUSIC_YOUTUBE_URL ?>" title="YouTube playlist de boda" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius:<?= BORDER_RADIUS_IMAGE ?>; border:1px solid <?= COLOR_BORDER_SUBTLE ?>;"></iframe>
      </div>
    </div>
    
    <div class="music-vote-wrapper fade-up" style="animation-delay: 0.4s;">
      <div class="vote-header">
        <i class="fas fa-heart gold"></i>
        <h4><?= $MUSIC_VOTE_TITLE ?></h4>
        <p><?= $MUSIC_VOTE_SUBTITLE ?></p>
      </div>
      <div id="voteList" class="vote-list"></div>
      <div id="voteMessage" class="vote-message" style="display:none;">
        <i class="fas fa-check-circle"></i>
        <span><?= $MUSIC_VOTE_SUCCESS ?></span>
      </div>
    </div>
    
    <div class="music-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>

<script>
  // Inyectamos las canciones desde PHP a JS
  var MUSIC_SONGS = <?= json_encode($MUSIC_SONGS) ?>;
</script>