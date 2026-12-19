/* PrepPanda UI Interactions — Theme Toggle, Mobile Drawer, Bento Spotlight, Copy Code, Password Toggle */
(function () {
  const THEME_KEY = 'preppanda-theme';

  function applyTheme(theme) {
    const resolved = theme === 'light' ? 'light' : 'dark';
    if (resolved === 'light') {
      document.documentElement.setAttribute('data-theme', 'light');
    } else {
      document.documentElement.removeAttribute('data-theme');
    }
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      const isLight = resolved === 'light';
      btn.setAttribute('aria-label', isLight ? 'Switch to dark theme' : 'Switch to light theme');
      btn.setAttribute('title', isLight ? 'Switch to dark theme' : 'Switch to light theme');
      const sun = btn.querySelector('.icon-sun');
      const moon = btn.querySelector('.icon-moon');
      if (sun) sun.style.display = isLight ? 'none' : 'block';
      if (moon) moon.style.display = isLight ? 'block' : 'none';
    });
  }

  // Initialize theme immediately
  try {
    const saved = localStorage.getItem(THEME_KEY);
    applyTheme(saved || 'dark');
  } catch (e) {
    applyTheme('dark');
  }

  document.addEventListener('click', function (event) {
    // 1. Theme toggle
    const themeBtn = event.target.closest('[data-theme-toggle]');
    if (themeBtn) {
      const current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
      const next = current === 'light' ? 'dark' : 'light';
      try { localStorage.setItem(THEME_KEY, next); } catch (e) {}
      applyTheme(next);
      return;
    }

    // 2. Mobile drawer toggle
    const menuBtn = event.target.closest('[data-mobile-menu-toggle]');
    if (menuBtn) {
      const drawer = document.getElementById('mobileDrawer');
      if (drawer) {
        const isOpen = drawer.classList.toggle('is-open');
        menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      }
      return;
    }

    // 3. Password visibility toggle
    const pwBtn = event.target.closest('[data-toggle-password]');
    if (pwBtn) {
      const field = document.getElementById(pwBtn.getAttribute('data-toggle-password'));
      if (!field) return;
      const show = field.type === 'password';
      field.type = show ? 'text' : 'password';
      pwBtn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      pwBtn.classList.toggle('is-visible', show);
      return;
    }

    // 4. Copy-to-clipboard (Group Code)
    const copyBtn = event.target.closest('[data-copy-text]');
    if (copyBtn) {
      const text = copyBtn.getAttribute('data-copy-text') || '';
      if (!text) return;
      const original = copyBtn.textContent;
      const done = function () {
        copyBtn.textContent = 'Copied!';
        setTimeout(function () { copyBtn.textContent = original; }, 1800);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(done);
      } else {
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        done();
      }
    }
  });

  // Subtle radial spotlight tracking on .bento-card elements (GetLayers feel)
  document.addEventListener('pointermove', function (event) {
    const card = event.target.closest('.bento-card');
    if (!card) return;
    const rect = card.getBoundingClientRect();
    card.style.setProperty('--mouse-x', (event.clientX - rect.left) + 'px');
    card.style.setProperty('--mouse-y', (event.clientY - rect.top) + 'px');
  }, { passive: true });
})();

// Backward-compatible helper for any inline onclick="togglePassword()"
function togglePassword() {
  var field = document.getElementById('password');
  if (!field) return;
  field.type = field.type === 'password' ? 'text' : 'password';
}
