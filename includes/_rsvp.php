<section class="section-padding section-rsvp" id="rsvp">
  <div class="rsvp-bg">
    <div class="rsvp-pattern"></div>
  </div>
  
  <div class="rsvp-flower">
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="20" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_OUTER ?>"/>
      <circle cx="50" cy="50" r="12" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_MID ?>"/>
      <circle cx="50" cy="50" r="6" fill="<?= COLOR_GOLD ?>" opacity="<?= $FLOWER_OPACITY_INNER ?>"/>
    </svg>
  </div>
  
  <div class="container">
    <div class="rsvp-ornament">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
    
    <h2 class="section-title"><?= $RSVP_TITLE ?></h2>
    <p class="section-subtitle" style="max-width: 600px;">
      <?= $RSVP_SUBTITLE ?>
      <span style="display: block; font-size: 0.85rem; color: <?= COLOR_TEXT_MUTED ?>; margin-top: 0.5rem; font-style: italic;">
        Confirma en menos de 2 minutos
      </span>
    </p>
    
    <div class="rsvp-progress fade-up" style="animation-delay: 0.1s;">
      <div class="progress-track">
        <div class="progress-fill" id="rsvpProgressFill"></div>
      </div>
      <ul class="progress-steps" id="rsvpSteps">
        <li class="step-dot active" data-step="1">
          <span class="dot-number">1</span>
          <span class="dot-label">Datos</span>
        </li>
        <li class="step-dot" data-step="2">
          <span class="dot-number">2</span>
          <span class="dot-label">Eventos</span>
        </li>
        <li class="step-dot" data-step="3">
          <span class="dot-number">3</span>
          <span class="dot-label">Extras</span>
        </li>
      </ul>
    </div>
    
    <div class="rsvp-form-wrapper fade-up" style="animation-delay: 0.2s;">
      <form id="rsvpForm" class="rsvp-form" novalidate>
        
        <!-- BLOQUE 1 -->
        <div class="form-block" data-block="1">
          <h4 class="form-block-title"><i class="fas fa-user gold"></i> <?= $RSVP_BLOCK_TITLE_1 ?></h4>
          <div class="form-row">
            <div class="form-group">
              <label for="rsvpNombre"><?= $RSVP_LABEL_NOMBRE ?> <span class="required">*</span></label>
              <input type="text" id="rsvpNombre" name="nombre" placeholder="<?= $RSVP_PLACEHOLDER_NOMBRE ?>" required>
            </div>
            <div class="form-group">
              <label for="rsvpEmail"><?= $RSVP_LABEL_EMAIL ?> <span class="required">*</span></label>
              <input type="email" id="rsvpEmail" name="email" placeholder="<?= $RSVP_PLACEHOLDER_EMAIL ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label for="rsvpTelefono"><?= $RSVP_LABEL_TELEFONO ?></label>
            <input type="tel" id="rsvpTelefono" name="telefono" placeholder="<?= $RSVP_PLACEHOLDER_TELEFONO ?>">
          </div>
        </div>
        
        <!-- BLOQUE 2 -->
        <div class="form-block" data-block="2">
          <h4 class="form-block-title"><i class="fas fa-calendar-check gold"></i> <?= $RSVP_BLOCK_TITLE_2 ?></h4>
          <div class="checkbox-group" id="eventCheckboxes">
            <label class="checkbox-item">
              <input type="checkbox" name="asistencia[]" value="viernes"> <?= $DIAS['viernes']['nombre'] ?> · <?= $DIAS['viernes']['evento'] ?>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" name="asistencia[]" value="sabado"> <?= $DIAS['sabado']['nombre'] ?> · <?= $DIAS['sabado']['evento'] ?>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" name="asistencia[]" value="domingo"> <?= $DIAS['domingo']['nombre'] ?> · <?= $DIAS['domingo']['evento'] ?>
            </label>
          </div>
          <div class="form-group" style="margin-top: 1.2rem;">
            <label for="rsvpAcompanantes"><?= $RSVP_LABEL_ACOMPANANTES ?></label>
            <input type="number" id="rsvpAcompanantes" name="acompanantes" min="1" max="20" value="1">
          </div>
        </div>
        
        <!-- BLOQUE 3 -->
        <div class="form-block" data-block="3">
          <h4 class="form-block-title"><i class="fas fa-sliders-h gold"></i> <?= $RSVP_BLOCK_TITLE_3 ?></h4>
          <div class="form-row">
            <div class="form-group">
              <label for="rsvpAlergias"><?= $RSVP_LABEL_ALERGIAS ?></label>
              <select id="rsvpAlergias" name="alergias">
                <?php foreach ($RSVP_OPCIONES_ALERGIAS as $opcion): ?>
                  <option value="<?= htmlspecialchars($opcion) ?>"><?= htmlspecialchars($opcion) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="conditional-field" id="alergiasDetalleContainer">
                <input type="text" id="rsvpAlergiasDetalle" name="alergias_detalle" placeholder="<?= $RSVP_PLACEHOLDER_ALERGIAS ?>">
              </div>
            </div>
            <div class="form-group">
              <label for="rsvpCancion"><?= $RSVP_LABEL_CANCION ?></label>
              <input type="text" id="rsvpCancion" name="cancion" placeholder="<?= $RSVP_PLACEHOLDER_CANCION ?>">
            </div>
          </div>
          
          <div class="form-row">
            <div class="form-group">
              <label for="rsvpNinios"><?= $RSVP_LABEL_NINOS ?></label>
              <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                <label class="checkbox-item" style="margin:0;">
                  <input type="checkbox" id="rsvpNiniosCheck" name="trae_ninios" value="si"> Sí
                </label>
                <div class="conditional-field" id="niniosCountContainer">
                  <label for="rsvpCuantosNinios" style="font-size:0.8rem; color:<?= COLOR_TEXT_MUTED ?>;"><?= $RSVP_LABEL_CUANTOS_NINOS ?></label>
                  <input type="number" id="rsvpCuantosNinios" name="cuantos_ninios" min="1" max="10" value="1">
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="rsvpTransporte"><?= $RSVP_LABEL_TRANSPORTE ?></label>
              <select id="rsvpTransporte" name="transporte">
                <?php foreach ($RSVP_OPCIONES_TRANSPORTE as $opcion): ?>
                  <option value="<?= htmlspecialchars($opcion) ?>"><?= htmlspecialchars($opcion) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          
          <div class="form-group">
            <label for="rsvpHotel"><?= $RSVP_LABEL_HOTEL ?></label>
            <select id="rsvpHotel" name="hotel">
              <?php foreach ($RSVP_OPCIONES_HOTEL as $hotel): ?>
                <option value="<?= htmlspecialchars($hotel) ?>"><?= htmlspecialchars($hotel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label for="rsvpMensaje"><?= $RSVP_LABEL_MENSAJE ?></label>
            <textarea id="rsvpMensaje" name="mensaje" rows="3" placeholder="<?= $RSVP_PLACEHOLDER_MENSAJE ?>"></textarea>
          </div>
        </div>
        
        <div class="form-actions">
          <button type="submit" class="btn btn-rsvp" id="rsvpSubmitBtn">
            <span class="btn-text"><?= $RSVP_BOTON_ENVIAR ?></span>
            <span class="btn-icon"><i class="fas fa-heart"></i></span>
            <span class="btn-spinner" style="display:none;"><i class="fas fa-spinner fa-pulse"></i></span>
          </button>
        </div>
        
        <div id="rsvpFormError" class="form-message form-message-error" style="display:none;"></div>
        
        <div id="rsvpFormSuccess" class="form-message form-message-success" style="display:none;">
          <i class="fas fa-check-circle"></i>
          <span id="rsvpSuccessText"><?= $RSVP_MENSAJE_EXITO ?></span>
          <small><?= $RSVP_SUB_MENSAJE ?></small>
        </div>
      </form>
    </div>
    
    <div class="rsvp-social" id="rsvpSocialCounter">
      <div class="counter-wrapper">
        <i class="fas fa-users gold"></i>
        <span class="counter" id="rsvpCounter">120</span>
      </div>
      <span class="label">invitados ya han confirmado</span>
      <span class="label-sub">Únete a la comunidad</span>
    </div>
    
    <div class="rsvp-ornament bottom">
      <span class="line"></span>
      <span class="diamond">◆</span>
      <span class="line"></span>
    </div>
  </div>
</section>