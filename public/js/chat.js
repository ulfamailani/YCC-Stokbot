(function () {
  'use strict';
  var cfg = window.STOKBOT; if (!cfg) return;
  var log = document.getElementById('chat-log'), quick = document.getElementById('chat-quick'), form = document.getElementById('chat-form'), input = document.getElementById('chat-input');
  var csrf = document.querySelector('meta[name=csrf-token]').content, KEY = 'stokbot.chat.v1', history = [];
  try { history = JSON.parse(sessionStorage.getItem(KEY) || '[]'); } catch (e) { history = []; }

  function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; }
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify(history.slice(-30))); } catch (e) {} }
  function scroll() { log.scrollTop = log.scrollHeight; }
  function bubble(role, text) { var m = el('div', 'msg ' + role); m.appendChild(el('span', 'bub', text)); return m; }
  function tone(s) { return ({aman: 'ok', menipis: 'warn', kritis: 'bad', habis: 'bad'})[s] || 'plain'; }

  function render(msg) {
    var m = el('div', 'msg bot');
    if (msg.type === 'text') { m.appendChild(el('span', 'bub', msg.text)); }
    else if (msg.type === 'stock') {
      msg.items.forEach(function (it) {
        var c = el('div', 'mcard scard'), top = el('div', 'top2'), l = el('div');
        l.appendChild(el('div', 'nm', it.name)); l.appendChild(el('div', 'meta', it.sku + ' | rak ' + (it.rack || '-')));
        var r = el('div', 'right'), q = el('div', 'qty', String(it.stock)); q.appendChild(el('small', null, ' ' + it.unit)); r.appendChild(q);
        top.appendChild(l); top.appendChild(r); c.appendChild(top);
        var pct = it.min > 0 ? Math.min(100, Math.round(it.stock / (it.min * 2) * 100)) : 100;
        var bar = el('div', 'bar ' + (tone(it.status) === 'ok' ? '' : tone(it.status))), i = el('i'); i.style.width = pct + '%'; bar.appendChild(i); c.appendChild(bar);
        var foot = el('div', 'top2'); foot.appendChild(el('span', 'badge ' + tone(it.status), it.status_label + ' (min ' + it.min + ')'));
        foot.appendChild(el('span', 'small muted', it.expiry ? 'ED terdekat ' + it.expiry + (it.days != null ? ' (' + (it.days < 0 ? 'lewat ' + Math.abs(it.days) : it.days) + ' hr)' : '') : 'tanpa ED')); c.appendChild(foot);
        var a = el('a', 'btn sm ghost', 'Detail'); a.href = it.url; a.style.alignSelf = 'flex-start'; c.appendChild(a);
        m.appendChild(c);
      });
    } else if (msg.type === 'list') {
      var c2 = el('div', 'mcard'); c2.appendChild(el('h4', null, msg.title));
      msg.rows.forEach(function (r) { var row = el('div', 'mrow ' + (r.tone || '')); row.appendChild(el('span', 'a', r.a)); row.appendChild(el('span', 'b', r.b)); c2.appendChild(row); });
      m.appendChild(c2);
    } else if (msg.type === 'confirm') {
      var c3 = el('div', 'mcard'); c3.appendChild(el('h4', null, msg.title));
      msg.lines.forEach(function (r) { var row = el('div', 'mrow'); row.appendChild(el('span', 'a', r[0])); row.appendChild(el('span', 'b', r[1])); c3.appendChild(row); });
      var act = el('div', 'mact'), ok = el('button', 'btn sm pri', msg.ok), no = el('button', 'btn sm ghost', 'Batal'); ok.type = no.type = 'button';
      function lock() { ok.disabled = no.disabled = true; }
      ok.addEventListener('click', function () { lock(); post(cfg.confirm, {id: msg.id}); });
      no.addEventListener('click', function () { lock(); post(cfg.cancel, {id: msg.id}); });
      act.appendChild(ok); act.appendChild(no); c3.appendChild(act); m.appendChild(c3);
    } else if (msg.type === 'choices') {
      m.appendChild(el('span', 'bub', msg.text)); var ch = el('div', 'mact');
      msg.options.forEach(function (o) { var b = el('button', 'chip', o.label); b.type = 'button'; b.addEventListener('click', function () { send(o.command, o.label); }); ch.appendChild(b); });
      m.appendChild(ch);
    } else if (msg.type === 'link') {
      m.appendChild(el('span', 'bub', msg.text)); var a2 = el('a', 'btn sm', msg.label); a2.href = msg.url; var w = el('div', 'mact'); w.appendChild(a2); m.appendChild(w);
    }
    return m;
  }

  function setQuick(list) {
    quick.textContent = '';
    (list || []).forEach(function (q) { var b = el('button', 'chip', q); b.type = 'button'; b.addEventListener('click', function () { if (q === 'cek') { input.value = 'cek '; input.focus(); } else send(q); }); quick.appendChild(b); });
  }
  function typing() { var t = el('div', 'msg bot'), b = el('span', 'bub typing'); b.appendChild(el('i')); b.appendChild(el('i')); b.appendChild(el('i')); t.appendChild(b); log.appendChild(t); scroll(); return t; }

  function show(reply, animate) {
    var i = 0;
    (function next() {
      if (i >= reply.messages.length) { setQuick(reply.quick); return; }
      log.appendChild(render(reply.messages[i++])); scroll();
      if (animate) setTimeout(next, 260); else next();
    })();
  }

  function post(url, body) {
    var t = typing();
    return fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest'}, body: JSON.stringify(body)})
      .then(function (r) { if (!r.ok) throw new Error(String(r.status)); return r.json(); })
      .then(function (reply) { setTimeout(function () { t.remove(); history.push({reply: reply}); save(); show(reply, true); }, 380); })
      .catch(function (err) {
        t.remove();
        var msg = err.message === '419' ? 'Sesi habis. Muat ulang halaman lalu coba lagi.' : (err.message === '422' ? 'Perintahnya kosong atau terlalu panjang.' : 'Maaf, terjadi gangguan. Coba lagi sebentar.');
        log.appendChild(bubble('bot', msg)); scroll();
      });
  }

  function send(text, label) {
    text = (text || '').trim(); if (!text) return;
    log.appendChild(bubble('me', label || text)); history.push({me: label || text}); save(); scroll();
    post(cfg.ask, {text: text});
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); var v = input.value; input.value = ''; send(v); });

  if (history.length) {
    history.forEach(function (h) {
      if (h.me) log.appendChild(bubble('me', h.me));
      else if (h.reply) h.reply.messages.filter(function (mm) { return mm.type !== 'confirm'; }).forEach(function (mm) { log.appendChild(render(mm)); });
    });
    var last = history.slice().reverse().find(function (h) { return h.reply; }); setQuick(last ? last.reply.quick : cfg.greeting.quick); scroll();
  } else { show(cfg.greeting, true); history.push({reply: cfg.greeting}); save(); }
})();
