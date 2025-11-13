(function () {
  function getStickyOffset() {
    var value = getComputedStyle(document.documentElement).getPropertyValue('--bd-sticky-offset');
    var parsed = parseInt(value, 10);
    return isNaN(parsed) ? 0 : parsed;
  }

  function updateProgress() {
    var bar = document.querySelector('#bdProgress .bd-article__progress-bar');
    if (!bar) {
      return;
    }

    var label = document.getElementById('bdProgressLabel');
    var content = document.querySelector('.bd-article__content');
    if (!content) {
      return;
    }

    var offset = getStickyOffset();
    var total = content.scrollHeight - window.innerHeight + offset;

    if (total <= 0) {
      bar.style.width = '100%';
      bar.parentElement.setAttribute('aria-valuenow', '100');
      if (label) {
        label.textContent = 'Article progress: 100 percent';
      }
      return;
    }

    var scrolled = Math.max(0, window.scrollY - (content.offsetTop - offset));
    var pct = Math.max(0, Math.min(100, (scrolled / total) * 100));
    var rounded = Math.round(pct);

    bar.style.width = pct + '%';
    bar.parentElement.setAttribute('aria-valuenow', String(rounded));
    if (label) {
      label.textContent = 'Article progress: ' + rounded + ' percent';
    }
  }

  function handleTocClick(event) {
    var link = event.target.closest('.bd-article__toc a');
    if (!link) {
      return;
    }

    var id = link.getAttribute('href') || '';
    if (id.charAt(0) !== '#') {
      return;
    }

    var target = document.getElementById(id.slice(1));
    if (!target) {
      return;
    }

    event.preventDefault();

    var offset = getStickyOffset() + 10;
    var targetTop = target.getBoundingClientRect().top + window.scrollY - offset;

    window.scrollTo({
      top: targetTop,
      behavior: 'smooth'
    });

    history.pushState(null, '', id);
  }

  window.addEventListener('scroll', updateProgress, { passive: true });
  window.addEventListener('resize', updateProgress);
  document.addEventListener('DOMContentLoaded', updateProgress);
  document.addEventListener('click', handleTocClick);
})();

