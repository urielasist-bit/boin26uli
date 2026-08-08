<section class="section-padding section-rincon" id="rincon">
  <div class="rincon-bg"><div class="rincon-pattern"></div></div>
  <div class="container">
    <div class="rincon-ornament">
      <span class="line"></span><span class="diamond">◆</span><span class="line"></span>
    </div>
    <h2 class="section-title"><?= $RINCON_TITLE ?></h2>
    <p class="section-subtitle"><?= $RINCON_SUBTITLE ?></p>
    
    <div class="rincon-wrapper fade-up" style="animation-delay: 0.2s;">
      <div class="rincon-historia">
        <div class="story-content">
          <?php 
            $primeraLetra = mb_substr($HISTORIA_PAREJA, 0, 1, 'UTF-8');
            $restoHistoria = mb_substr($HISTORIA_PAREJA, 1, null, 'UTF-8');
          ?>
          <p>
            <span class="drop-cap-inline"><?= htmlspecialchars($primeraLetra) ?></span>
            <?= htmlspecialchars($restoHistoria) ?>
          </p>
          
          <blockquote class="rincon-pullquote">
            <i class="fas fa-quote-left"></i>
            <span><?= $RINCON_PULLQUOTE ?></span>
            <i class="fas fa-quote-right"></i>
          </blockquote>
          
          <p style="margin-top: 1rem; color: <?= COLOR_TEXT_MUTED ?>; font-style: italic; font-size: 0.9rem;">
            <i class="fas fa-feather-alt gold"></i> 
            <?= $RINCON_FOOTER ?>
          </p>
        </div>
      </div>
      
      <div class="rincon-divider-horizontal" aria-hidden="true">
        <span class="line"></span>
        <span class="diamond">◆</span>
        <span class="line"></span>
      </div>
      
      <div class="rincon-curiosidades">
        <h4><i class="fas fa-star gold"></i> <?= $RINCON_CURIOSIDADES_TITLE ?></h4>
        <ul>
          <?php 
            $iconos = ['fa-utensils', 'fa-sun', 'fa-plane', 'fa-music', 'fa-dice', 'fa-shoe-prints'];
            $i = 0;
            foreach ($CURIOSIDADES as $curiosidad): 
              $icono = $iconos[$i % count($iconos)];
              $i++;
          ?>
            <li class="curiosity-item">
              <span class="curiosity-icon"><i class="fas <?= $icono ?> gold"></i></span>
              <span class="curiosity-text"><?= htmlspecialchars($curiosidad) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        
        <div class="rincon-seal">
          <span class="seal-line"></span>
          <span class="seal-text"><?= $RINCON_SEAL_TEXT ?></span>
          <span class="seal-line"></span>
        </div>
      </div>
    </div>
    
    <div class="rincon-ornament bottom">
      <span class="line"></span><span class="diamond">◆</span><span class="line"></span>
    </div>
  </div>
</section>