(function () {
  const STORAGE_KEY = 'ems-theme';
  const toggleBtn = document.getElementById('themeToggle');
  const icon = document.getElementById('themeIcon');

  function currentTheme() {
    return document.documentElement.getAttribute('data-theme') || 'light';
  }

  function applyIcon() {
    if (!icon) return;
    icon.textContent = currentTheme() === 'dark' ? '☀️' : '🌙';
  }

  applyIcon();

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const next = currentTheme() === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      localStorage.setItem(STORAGE_KEY, next);
      applyIcon();
    });
  }
})();
