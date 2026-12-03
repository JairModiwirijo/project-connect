/* ================================================
   PROJECT CONNECT — STATIC DEMO LAYER
   Stands in for the Laravel back end on the static
   (GitHub Pages) version of the site: it answers the
   /login and /api/* requests made by the page scripts
   and keeps changes in this browser's localStorage.
   Built into docs/ by tools/build-static-demo.php.
   ================================================ */
(function () {
  'use strict';

  var KEY  = 'project-connect-demo-v1';
  var SEED = window.PC_DEMO_DATA;

  /* ---------- state ---------- */
  function clone(o) { return JSON.parse(JSON.stringify(o)); }

  function load() {
    try {
      var saved = localStorage.getItem(KEY);
      if (saved) return JSON.parse(saved);
    } catch (e) { /* storage unavailable: use the sample data */ }
    return clone(SEED);
  }

  var state = load();

  function save() {
    try { localStorage.setItem(KEY, JSON.stringify(state)); } catch (e) { /* ignore */ }
  }

  function nextId(list) {
    return list.reduce(function (max, x) { return Math.max(max, x.id); }, 0) + 1;
  }

  function initials(name) {
    var parts = String(name).trim().split(/\s+/);
    var first = parts[0] || '';
    var last  = parts.length > 1 ? parts[parts.length - 1] : '';
    return (first.charAt(0) + last.charAt(0)).toUpperCase() || '?';
  }

  /* ---------- fake server ---------- */
  function respond(body, status) {
    return new Promise(function (resolve) {
      setTimeout(function () {
        resolve(new Response(JSON.stringify(body), {
          status: status || 200,
          headers: { 'Content-Type': 'application/json' }
        }));
      }, 350);
    });
  }

  function field(body, name) {
    return body && typeof body.get === 'function' ? (body.get(name) || '') : '';
  }

  var routes = {
    'login': function (body) {
      var ok = field(body, 'email').toLowerCase() === SEED.login.email && field(body, 'password') === SEED.login.password;
      return ok
        ? respond({ success: true, redirect: 'dashboard.html' })
        : respond({ success: false, error: 'Invalid email or password. Use the demo login shown above.' }, 401);
    },

    'api/get-applicants': function (body, url) {
      var id = Number(url.searchParams.get('assignment_id'));
      var list = state.applicants
        .filter(function (a) { return a.assignment_id === id; })
        .sort(function (a, b) { return b.date.localeCompare(a.date); })
        .map(function (a) {
          return { id: a.id, name: a.name, initials: initials(a.name), motivation: a.motivation, status: a.status, date: a.date };
        });
      return respond({ success: true, data: list });
    },

    'api/update-applicant-status': function (body) {
      var ap = state.applicants.find(function (a) { return a.id === Number(field(body, 'id')); });
      if (ap) { ap.status = field(body, 'status'); save(); }
      return respond({ success: !!ap });
    },

    'api/create-assignment': function (body) {
      var a = { id: nextId(state.assignments), title: field(body, 'title'), desc: field(body, 'desc'), status: field(body, 'status') || 'Draft' };
      state.assignments.unshift(a);
      save();
      return respond({ success: true, id: a.id });
    },

    'api/update-assignment': function (body) {
      var a = state.assignments.find(function (x) { return x.id === Number(field(body, 'id')); });
      if (a) {
        a.title  = field(body, 'title');
        a.desc   = field(body, 'desc');
        a.status = field(body, 'status');
        save();
      }
      return respond({ success: !!a });
    },

    'api/delete-assignment': function (body) {
      var id = Number(field(body, 'id'));
      state.assignments = state.assignments.filter(function (x) { return x.id !== id; });
      state.applicants  = state.applicants.filter(function (x) { return x.assignment_id !== id; });
      save();
      return respond({ success: true });
    },

    'api/save-profile': function (body) {
      var c = state.company;
      c.company_name = field(body, 'name');
      c.description  = field(body, 'description');
      c.email        = field(body, 'email');
      c.phone        = field(body, 'phone');
      c.website      = field(body, 'website');
      c.city         = field(body, 'location');
      save();
      return respond({ success: true });
    },

    // Images are previewed in the page; the demo does not store them.
    'api/upload-logo':    function () { return respond({ success: true }); },
    'api/upload-gallery': function () { return respond({ success: true, images: [] }); },

    'api/register': function () {
      return respond({ success: true, redirect: 'pending.html' });
    }
  };

  var realFetch = window.fetch ? window.fetch.bind(window) : null;

  window.fetch = function (input, init) {
    var url   = new URL(typeof input === 'string' ? input : input.url, location.href);
    var match = url.pathname.match(/\/(login|api\/[a-z-]+)$/);
    if (match && routes[match[1]]) {
      return routes[match[1]](init && init.body, url);
    }
    return realFetch ? realFetch(input, init) : Promise.reject(new Error('fetch unavailable'));
  };

  /* ---------- page hydration (runs before the page scripts) ---------- */
  function setText(node, text) { if (node) node.textContent = text; }

  function hydrateDashboard() {
    var c = state.company;
    setText(document.querySelector('.topbar-user span'), c.company_name);

    var nameEl = document.querySelector('.company-name');
    if (nameEl && nameEl.firstChild && nameEl.firstChild.nodeType === 3) {
      nameEl.firstChild.textContent = c.company_name + ' ';
    }

    var desc = c.description || '';
    setText(document.querySelector('.company-name + div'), desc.length > 80 ? desc.slice(0, 80) + '...' : desc);
    setText(document.querySelector('.company-info'), desc);

    var fields = document.querySelectorAll('.details-grid > div:not(.gallery-section) .field');
    [c.contact_name, c.email, c.phone, c.city].forEach(function (v, i) { setText(fields[i], v || ''); });
  }

  function hydrateProfile() {
    var c = state.company;
    var map = { 'f-name': c.company_name, 'f-desc': c.description, 'f-email': c.email, 'f-phone': c.phone, 'f-website': c.website, 'f-location': c.city };
    Object.keys(map).forEach(function (id) {
      var input = document.getElementById(id);
      if (input) input.value = map[id] || '';
    });
  }

  function addLoginHint() {
    var anchor = document.getElementById('loginError');
    if (!anchor) return;
    var hint = document.createElement('div');
    hint.className = 'pc-demo-login';
    hint.innerHTML =
      '<div><strong>Demo login</strong><span>' + SEED.login.email + ' &middot; ' + SEED.login.password + '</span></div>' +
      '<button type="button">Fill in</button>';
    hint.querySelector('button').addEventListener('click', function () {
      document.getElementById('email').value    = SEED.login.email;
      document.getElementById('password').value = SEED.login.password;
    });
    anchor.parentNode.insertBefore(hint, anchor);
  }

  function addDemoBadge() {
    var badge = document.createElement('div');
    badge.className = 'pc-demo-badge';
    badge.innerHTML = '<span class="pc-demo-dot"></span><span>Demo &middot; changes stay in your browser</span><button type="button">Reset</button>';
    badge.querySelector('button').addEventListener('click', function () {
      try { localStorage.removeItem(KEY); } catch (e) { /* ignore */ }
      location.reload();
    });
    document.body.appendChild(badge);
  }

  function addStyles() {
    var css =
      '.pc-demo-badge{position:fixed;left:16px;bottom:16px;z-index:9999;display:flex;align-items:center;gap:8px;' +
      'padding:7px 8px 7px 12px;border-radius:999px;background:rgba(17,17,27,.88);color:#fff;font:500 12px/1 Inter,system-ui,sans-serif;' +
      'box-shadow:0 4px 16px rgba(0,0,0,.18);backdrop-filter:blur(6px)}' +
      '.pc-demo-dot{width:7px;height:7px;border-radius:50%;background:#6c5ce7;box-shadow:0 0 0 3px rgba(108,92,231,.35)}' +
      '.pc-demo-badge button{border:0;border-radius:999px;padding:5px 10px;background:rgba(255,255,255,.14);color:#fff;font:inherit;cursor:pointer}' +
      '.pc-demo-badge button:hover{background:rgba(255,255,255,.26)}' +
      '.pc-demo-login{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;padding:12px 14px;' +
      'border-radius:10px;background:#f3f0ff;border:1px solid #ddd6fe;font:13px/1.4 Inter,system-ui,sans-serif;color:#3b2f8f}' +
      '.pc-demo-login strong{display:block;font-weight:600;margin-bottom:2px}' +
      '.pc-demo-login span{color:#5b4fc4}' +
      '.pc-demo-login button{flex:none;border:0;border-radius:7px;padding:7px 12px;background:#6c5ce7;color:#fff;font:600 12px Inter,system-ui,sans-serif;cursor:pointer}' +
      '.pc-demo-login button:hover{background:#5a4bd1}' +
      '@media (max-width:480px){.pc-demo-badge{left:50%;transform:translateX(-50%);white-space:nowrap}}';
    var style = document.createElement('style');
    style.textContent = css;
    document.head.appendChild(style);
  }

  /* ---------- public API used by the built pages ---------- */
  window.PCDemo = {
    assignments: function () {
      return state.assignments.map(function (a) {
        return {
          id: a.id,
          title: a.title,
          desc: a.desc,
          status: a.status,
          applicants: state.applicants.filter(function (x) { return x.assignment_id === a.id; }).length
        };
      });
    },

    hydrate: function () {
      var body = document.body;
      if (body.classList.contains('pg-dashboard')) hydrateDashboard();
      if (body.classList.contains('pg-profile'))   hydrateProfile();
      if (document.getElementById('loginBtn'))     addLoginHint();
      addStyles();
      addDemoBadge();
    }
  };
})();
