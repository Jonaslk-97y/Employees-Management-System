<?php
require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Departments';
$activeNav = 'departments';
$pageScript = 'departments.js';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="page-content">
  <div class="page-header-row">
    <div>
      <h1 class="page-title">Departments</h1>
      <p class="page-subtitle">Manage the departments employees can be assigned to.</p>
    </div>
    <button class="btn btn-primary" id="openAddDepartment">+ Add Department</button>
  </div>

  <section class="panel">
    <div id="deptTableMessage" class="table-message" hidden></div>
    <table class="data-table" id="departmentTable">
      <thead>
        <tr>
          <th>Department Name</th>
          <th>Description</th>
          <th>Employees</th>
          <th class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody id="departmentTableBody">
        <!-- populated by assets/js/departments.js -->
      </tbody>
    </table>
  </section>
</main>

<!-- Add / Edit Department Modal -->
<div class="modal-overlay" id="departmentModal" hidden>
  <div class="modal">
    <div class="modal-header">
      <h2 id="departmentModalTitle">Add Department</h2>
      <button class="modal-close" data-close-modal="departmentModal">&times;</button>
    </div>
    <form id="departmentForm" class="modal-body">
      <input type="hidden" id="departmentId" name="department_id">

      <label for="deptName">Department Name</label>
      <input type="text" id="deptName" name="department_name" required>

      <label for="deptDescription">Description</label>
      <textarea id="deptDescription" name="description" rows="3"></textarea>

      <div class="form-error" id="departmentFormError" hidden></div>

      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close-modal="departmentModal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Department</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal-overlay" id="deleteDeptModal" hidden>
  <div class="modal modal-sm">
    <div class="modal-header">
      <h2>Delete Department</h2>
      <button class="modal-close" data-close-modal="deleteDeptModal">&times;</button>
    </div>
    <div class="modal-body">
      <p id="deleteDeptModalText">Are you sure you want to delete this department?</p>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close-modal="deleteDeptModal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteDeptBtn">Delete</button>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
