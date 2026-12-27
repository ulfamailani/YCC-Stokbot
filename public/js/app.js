(function () {
  'use strict';
  function syncMove(form) {
    var t = form.elements.type; if (!t || (t.tagName !== 'SELECT' && t.type !== 'hidden')) return;
    form.querySelectorAll('.only-masuk').forEach(function (n) { n.style.display = t.value === 'masuk' ? '' : 'none'; });
  }
  // dialog: buka/tutup, isi otomatis untuk form ubah
  document.addEventListener('click', function (e) {
    var open = e.target.closest('[data-open]');
    if (open) {
      var d = document.querySelector(open.getAttribute('data-open'));
      if (!d) return;
      var form = d.querySelector('form');
      if (form && !open.dataset.fill) form.reset();
      if (form && open.dataset.action) {
        form.action = open.dataset.action;
        var m = form.querySelector('[name=_method]'); if (m) m.value = open.dataset.method || 'PUT';
      }
      if (form && open.dataset.fill) {
        var data = JSON.parse(open.dataset.fill);
        Object.keys(data).forEach(function (k) {
          var f = form.elements[k]; if (!f) return;
          if (f.type === 'checkbox') f.checked = !!data[k]; else f.value = data[k] == null ? '' : data[k];
        });
      }
      if (form) syncMove(form);
      if (typeof d.showModal === 'function') d.showModal();
      var first = d.querySelector('input:not([type=hidden]),select,textarea'); if (first) first.focus();
      return;
    }
    if (e.target.closest('[data-close]')) { var dd = e.target.closest('dialog'); if (dd) dd.close(); return; }
    if (e.target.tagName === 'DIALOG') { e.target.close(); }
  });
  document.addEventListener('change', function (e) { if (e.target.name === 'type' && e.target.form) syncMove(e.target.form); });
  document.addEventListener('submit', function (e) {
    var f = e.target.closest('form[data-confirm]');
    if (f && !window.confirm(f.getAttribute('data-confirm'))) e.preventDefault();
  });
  document.querySelectorAll('[data-dismiss]').forEach(function (el) {
    setTimeout(function () { el.style.transition = 'opacity .5s'; el.style.opacity = '0'; setTimeout(function () { el.remove(); }, 500); }, 6000);
  });
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var to = parseInt(el.getAttribute('data-count'), 10) || 0; if (reduce || to === 0) return;
    var t0 = null; el.textContent = '0';
    function step(t) { if (!t0) t0 = t; var p = Math.min(1, (t - t0) / 900); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  });
  window.toast = function (msg, kind) {
    var box = document.getElementById('toasts'); if (!box) return;
    var t = document.createElement('div'); t.className = 'toast ' + (kind || ''); t.textContent = msg; box.appendChild(t);
    setTimeout(function () { t.style.opacity = '0'; t.style.transition = 'opacity .4s'; setTimeout(function () { t.remove(); }, 400); }, 4200);
  };
})();
