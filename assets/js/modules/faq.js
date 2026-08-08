// ============================================================
//  FAQ - Buscador, tags, acordeón, descarga
// ============================================================

(function() {
  document.addEventListener('DOMContentLoaded', function() {
    var faqSearch = document.getElementById('faqSearch');
    var faqItems = document.querySelectorAll('.faq-item');
    var faqNoResults = document.getElementById('faqNoResults');
    var searchHint = document.getElementById('searchHint');
    var faqTotalCount = document.getElementById('faqTotalCount');
    if (faqTotalCount) faqTotalCount.textContent = faqItems.length;

    function filterFaqItems(query, tag) {
      tag = tag || 'all';
      var hasResults = false;
      var visibleCount = 0;
      faqItems.forEach(function(item) {
        var question = item.querySelector('.faq-question h4')?.textContent?.toLowerCase() || '';
        var answer = item.querySelector('.faq-answer p')?.textContent?.toLowerCase() || '';
        var tags = item.dataset.tags || '';
        var category = item.dataset.category || '';
        var matchQuery = !query || question.includes(query) || answer.includes(query) || tags.includes(query);
        var matchTag = tag === 'all' || category === tag;
        var match = matchQuery && matchTag;
        if (match) {
          item.classList.remove('hidden');
          hasResults = true;
          visibleCount++;
        } else {
          item.classList.add('hidden');
          if (item.classList.contains('active')) {
            item.classList.remove('active');
            var toggle = item.querySelector('.faq-toggle i');
            if (toggle) toggle.className = 'fas fa-plus';
            var answerEl = item.querySelector('.faq-answer');
            if (answerEl) answerEl.style.maxHeight = '0';
          }
        }
      });
      if (faqNoResults) {
        if (!hasResults && (query.length > 0 || tag !== 'all')) {
          faqNoResults.classList.add('show');
        } else {
          faqNoResults.classList.remove('show');
        }
      }
      if (searchHint) {
        if (query.length > 0 || tag !== 'all') {
          var total = faqItems.length;
          var hidden = document.querySelectorAll('.faq-item.hidden').length;
          var visible = total - hidden;
          if (visible > 0) {
            searchHint.innerHTML = visible + ' resultados encontrados';
          } else {
            searchHint.innerHTML = 'No hay resultados';
          }
          searchHint.classList.add('active');
        } else {
          searchHint.textContent = 'Escribe para filtrar preguntas';
          searchHint.classList.remove('active');
        }
      }
      return visibleCount;
    }

    if (faqSearch && faqItems.length) {
      faqSearch.addEventListener('input', function() {
        var query = this.value.toLowerCase().trim();
        var activeTag = document.querySelector('.faq-tags .tag-btn.active');
        var tag = activeTag ? activeTag.dataset.tag : 'all';
        filterFaqItems(query, tag);
      });
    }

    var tagBtns = document.querySelectorAll('.faq-tags .tag-btn');
    tagBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        tagBtns.forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');
        var tag = this.dataset.tag;
        var query = faqSearch ? faqSearch.value.toLowerCase().trim() : '';
        filterFaqItems(query, tag);
      });
    });

    faqItems.forEach(function(item) {
      var question = item.querySelector('.faq-question');
      if (!question) return;
      question.addEventListener('click', function() {
        var parent = this.closest('.faq-item');
        var isActive = parent.classList.contains('active');
        faqItems.forEach(function(other) {
          if (other !== parent && other.classList.contains('active')) {
            other.classList.remove('active');
            var otherToggle = other.querySelector('.faq-toggle i');
            if (otherToggle) otherToggle.className = 'fas fa-plus';
            var otherAnswer = other.querySelector('.faq-answer');
            if (otherAnswer) otherAnswer.style.maxHeight = '0';
          }
        });
        parent.classList.toggle('active');
        var toggle = parent.querySelector('.faq-toggle i');
        var answer = parent.querySelector('.faq-answer');
        if (parent.classList.contains('active')) {
          if (toggle) toggle.className = 'fas fa-minus';
          if (answer) {
            answer.style.maxHeight = answer.scrollHeight + 'px';
            setTimeout(function() {
              if (answer) answer.style.maxHeight = answer.scrollHeight + 'px';
            }, 10);
          }
        } else {
          if (toggle) toggle.className = 'fas fa-plus';
          if (answer) answer.style.maxHeight = '0';
        }
      });
      question.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
      });
    });

    var faqDownloadBtn = document.getElementById('faqDownloadBtn');
    if (faqDownloadBtn) {
      faqDownloadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        this.style.transform = 'scale(0.95)';
        setTimeout(function() { this.style.transform = ''; }.bind(this), 200);
        showToast('📄 Descargando la guía completa del invitado en PDF... (Próximamente disponible)', 'info');
      });
    }
  });
})();