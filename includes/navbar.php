<header class="topbar">
  <div class="topbar-brand">
    <span class="brand-mark">EMS</span>
    <span class="brand-text">Employee Management System</span>
  </div>

  <nav class="topbar-nav">
    <a href="dashboard.php" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="employees.php" class="<?= ($activeNav ?? '') === 'employees' ? 'active' : '' ?>">Employees</a>
    <a href="departments.php" class="<?= ($activeNav ?? '') === 'departments' ? 'active' : '' ?>">Departments</a>
  </nav>

  <div class="topbar-actions">
    <button id="themeToggle" class="btn-icon" type="button" title="Toggle dark / light theme" aria-label="Toggle theme">
      <span id="themeIcon">🌙</span>
    </button>
    <span class="topbar-user">Hi, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</header>
