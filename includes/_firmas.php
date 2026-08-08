<section class="section-padding section-firmas" id="firmas">
  <div class="firmas-bg"><div class="firmas-pattern"></div></div>
  <div class="container">
    <div class="firmas-ornament">
      <span class="line"></span><span class="diamond">◆</span><span class="line"></span>
    </div>
    <h2 class="section-title"><?= $FIRMAS_TITLE ?></h2>
    <p class="section-subtitle"><?= $FIRMAS_SUBTITLE ?></p>
    <div class="firmas-form-wrapper">
      <form id="firmaForm" class="firma-form">
        <div class="form-group">
          <label for="firmaNombre"><?= $FIRMAS_LABEL_NOMBRE ?></label>
          <input type="text" id="firmaNombre" placeholder="<?= $FIRMAS_PLACEHOLDER_NOMBRE ?>" required>
        </div>
        <div class="form-group">
          <label for="firmaMensaje"><?= $FIRMAS_LABEL_MENSAJE ?></label>
          <textarea id="firmaMensaje" rows="3" placeholder="<?= $FIRMAS_PLACEHOLDER_MENSAJE ?>" required></textarea>
        </div>
        <button type="submit" class="btn btn-gold btn-sm"><?= $FIRMAS_BTN_ENVIAR ?></button>
      </form>
    </div>
    <div class="firmas-list-wrapper">
      <h4><?= $FIRMAS_LIST_TITLE ?> <span id="firmasCount">(0)</span></h4>
      <div id="firmasList" class="firmas-list"></div>
    </div>
    <div class="firmas-ornament bottom">
      <span class="line"></span><span class="diamond">◆</span><span class="line"></span>
    </div>
  </div>
</section>