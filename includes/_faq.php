<section class="section-padding section-faq" id="faq">
  <div class="faq-bg">
    <div class="faq-pattern"></div>
  </div>
  
  <div class="faq-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="faq-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $FAQ_TITLE ?></h2>
    <p class="section-subtitle"><?= $FAQ_SUBTITLE ?></p>
    
    <div class="faq-noticias fade-up" style="animation-delay: 0.1s;">
      <div class="noticias-header">
        <span class="noticias-badge"><i class="fas fa-bullhorn gold"></i> <?= $FAQ_NOTICIAS_BADGE ?></span>
        <h4><?= $FAQ_NOTICIAS_TITLE ?></h4>
        <div class="noticias-ornament">
          <span class="line"></span>
          <span class="diamond">◆</span>
          <span class="line"></span>
        </div>
      </div>
      <div class="noticias-timeline">
        <?php if (empty($NOTICIAS)): ?>
          <p class="noticias-empty"><?= $FAQ_NOTICIAS_EMPTY ?></p>
        <?php else: ?>
          <?php foreach ($NOTICIAS as $noticia): 
            $esReciente = (strtotime($noticia['fecha']) > strtotime('-7 days'));
            $timestamp = strtotime($noticia['fecha']);
            $fechaFormateada = date('j', $timestamp) . ' de ' . ucfirst(strftime('%B', $timestamp));
            $iconos = ['fa-calendar-alt', 'fa-clock', 'fa-utensils', 'fa-music', 'fa-map-pin', 'fa-camera'];
            $icono = $iconos[array_rand($iconos)];
          ?>
            <div class="noticia-item <?= $esReciente ? 'reciente' : '' ?>">
              <div class="noticia-marker">
                <span class="noticia-dot"></span>
                <?php if ($esReciente): ?>
                  <span class="noticia-new-badge">Nuevo</span>
                <?php endif; ?>
              </div>
              <div class="noticia-content">
                <div class="noticia-meta">
                  <span class="noticia-fecha"><i class="fas <?= $icono ?>"></i> <?= $fechaFormateada ?></span>
                </div>
                <p class="noticia-texto"><?= htmlspecialchars($noticia['texto']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    
    <div class="faq-search-wrapper fade-up" style="animation-delay: 0.2s;">
      <div class="faq-search">
        <i class="fas fa-search"></i>
        <input type="text" id="faqSearch" placeholder="<?= $FAQ_SEARCH_PLACEHOLDER ?>" aria-label="Buscar preguntas frecuentes">
        <button class="btn btn-sm btn-search" id="faqSearchBtn" aria-label="Buscar">
          <i class="fas fa-arrow-right"></i>
        </button>
      </div>
      <span class="search-hint" id="searchHint"><?= $FAQ_SEARCH_HINT ?></span>
    </div>
    
    <div class="faq-tags fade-up" style="animation-delay: 0.3s;">
      <span class="tag-label">Filtrar por:</span>
      <?php foreach ($FAQ_TAGS as $tag): ?>
        <button class="tag-btn <?= $tag['tag'] === 'all' ? 'active' : '' ?>" data-tag="<?= $tag['tag'] ?>"><?= $tag['label'] ?></button>
      <?php endforeach; ?>
    </div>
    
    <div class="faq-list" id="faqList">
      <?php foreach ($FAQ_ITEMS as $item): ?>
        <div class="faq-item fade-up" data-tags="<?= $item['tags'] ?>" data-category="<?= $item['category'] ?>">
          <div class="faq-question" role="button" tabindex="0" aria-expanded="false">
            <span class="faq-icon"><i class="fas fa-chevron-right"></i></span>
            <h4><?= $item['q'] ?></h4>
            <span class="faq-toggle"><i class="fas fa-plus"></i></span>
          </div>
          <div class="faq-answer">
            <p><?= $item['a'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="faq-no-results" id="faqNoResults">
      <i class="fas fa-search"></i>
      <p><?= $FAQ_NO_RESULTS_TITLE ?></p>
      <span><?= $FAQ_NO_RESULTS_HINT ?></span>
    </div>
    
    <div class="faq-action fade-up" style="animation-delay: 1.2s;">
      <a href="#" class="btn btn-gold" id="faqDownloadBtn">
        <i class="fas fa-file-pdf"></i> <?= $FAQ_BTN_DESCARGAR ?>
      </a>
    </div>
    
    <div class="faq-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>