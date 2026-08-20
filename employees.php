<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

// Departments for the dropdowns are rendered server-side once; the table
// itself is populated client-side via the REST API (assets/js/employees.js).
$pdo = getDbConnection();
// FIXED: Use correct column names (id and name) with aliases
$departments = $pdo->query("SELECT id as department_id, name as department_name FROM departments ORDER BY name")->fetchAll();

$pageTitle = 'Employees';
$activeNav = 'employees';
$pageScript = 'employees.js';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="page-content">
  <div class="page-header-row">
    <div>
      <h1 class="page-title">Employees</h1>
      <p class="page-subtitle">Manage employee records and their department assignment.</p>
    </div>
    <button class="btn btn-primary" id="openAddEmployee">+ Add Employee</button>
  </div>

  <section class="toolbar">
    <input type="text" id="searchInput" class="input" placeholder="Search by name, email or position...">
    <select id="departmentFilter" class="input">
      <option value="">All Departments</option>
      <?php foreach ($departments as $dept): ?>
        <option value="<?= (int) $dept['department_id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </section>

  <section class="panel">
    <div id="tableMessage" class="table-message" hidden></div>
    <table class="data-table" id="employeeTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Position</th>
          <th>Department</th>
          <th class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody id="employeeTableBody">
        <!-- populated by assets/js/employees.js -->
      </tbody>
    </table>
  </section>
</main>

<!-- Add / Edit Employee Modal -->
<div class="modal-overlay" id="employeeModal" hidden>
  <div class="modal">
    <div class="modal-header">
      <h2 id="employeeModalTitle">Add Employee</h2>
      <button class="modal-close" data-close-modal="employeeModal">&times;</button>
    </div>
    <form id="employeeForm" class="modal-body">
      <input type="hidden" id="employeeId" name="employee_id">

      <label for="empName">Full Name</label>
      <input type="text" id="empName" name="name" required>

      <label for="empEmail">Email</label>
      <input type="email" id="empEmail" name="email" required>

      <label for="empPosition">Position</label>
      <input type="text" id="empPosition" name="position" required>

      <label for="empDepartment">Department</label>
      <select id="empDepartment" name="department_id" required>
        <option value="">Select department...</option>
        <?php foreach ($departments as $dept): ?>
          <option value="<?= (int) $dept['department_id'] ?>"><?= htmlspecialchars($dept['department_name']) ?></option>
        <?php endforeach; ?>
      </select>

      <div class="form-error" id="employeeFormError" hidden></div>

      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close-modal="employeeModal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="employeeSubmitBtn">Save Employee</button>
      </div>
    </form>
  </div>
</div>

<!-- View Employee Modal -->
<div class="modal-overlay" id="viewModal" hidden>
  <div class="modal">
    <div class="modal-header">
      <h2>Employee Details</h2>
      <button class="modal-close" data-close-modal="viewModal">&times;</button>
    </div>
    <div class="modal-body" id="viewModalBody">
      <!-- populated by assets/js/employees.js -->
    </div>
  </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal-overlay" id="deleteModal" hidden>
  <div class="modal modal-sm">
    <div class="modal-header">
      <h2>Delete Employee</h2>
      <button class="modal-close" data-close-modal="deleteModal">&times;</button>
    </div>
    <div class="modal-body">
      <p id="deleteModalText">Are you sure you want to delete this employee?</p>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close-modal="deleteModal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>