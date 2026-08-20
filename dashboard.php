<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$pdo = getDbConnection();
$employeeCount  = (int) $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$departmentCount = (int) $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();

// FIXED: Correct column names
$byDept = $pdo->query(
  "SELECT d.name as department_name, COUNT(e.id) as total
     FROM departments d
     LEFT JOIN employees e ON e.department_id = d.id
     GROUP BY d.id, d.name
     ORDER BY total DESC"
)->fetchAll();

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="page-content">
  <h1 class="page-title">Dashboard</h1>
  <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>.</p>

  <section class="stat-grid">
    <div class="stat-card">
      <span class="stat-value"><?= $employeeCount ?></span>
      <span class="stat-label">Total Employees</span>
    </div>
    <div class="stat-card stat-card-accent">
      <span class="stat-value"><?= $departmentCount ?></span>
      <span class="stat-label">Departments</span>
    </div>
  </section>

  <section class="panel">
    <h2 class="panel-title">Employees per Department</h2>
    <table class="data-table">
      <thead>
        <tr>
          <th>Department</th>
          <th>Employees</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($byDept as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['department_name']) ?></td>
            <td><?= (int) $row['total'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section class="quick-links">
    <a href="employees.php" class="btn btn-primary">Manage Employees</a>
    <a href="departments.php" class="btn btn-secondary">Manage Departments</a>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>