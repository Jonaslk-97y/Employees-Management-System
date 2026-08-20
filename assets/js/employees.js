(function () {
  const API_URL = 'api/employees.php';

  const tableBody = document.getElementById('employeeTableBody');
  const tableMessage = document.getElementById('tableMessage');
  const searchInput = document.getElementById('searchInput');
  const departmentFilter = document.getElementById('departmentFilter');

  const employeeModal = document.getElementById('employeeModal');
  const employeeForm = document.getElementById('employeeForm');
  const employeeModalTitle = document.getElementById('employeeModalTitle');
  const employeeFormError = document.getElementById('employeeFormError');
  const employeeIdField = document.getElementById('employeeId');

  const viewModal = document.getElementById('viewModal');
  const viewModalBody = document.getElementById('viewModalBody');

  const deleteModal = document.getElementById('deleteModal');
  const deleteModalText = document.getElementById('deleteModalText');
  const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
  let pendingDeleteId = null;

  let debounceTimer = null;

  function openModal(el) { el.hidden = false; }
  function closeModal(el) { el.hidden = true; }

  document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      closeModal(document.getElementById(btn.dataset.closeModal));
    });
  });
  document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal(overlay);
    });
  });

  function showMessage(text, type) {
    tableMessage.textContent = text;
    tableMessage.className = 'table-message alert alert-' + (type || 'error');
    tableMessage.hidden = false;
  }
  function hideMessage() {
    tableMessage.hidden = true;
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  async function fetchEmployees() {
    const params = new URLSearchParams();
    if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
    if (departmentFilter.value) params.set('department_id', departmentFilter.value);

    tableBody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';
    hideMessage();

    try {
      const res = await fetch(API_URL + '?' + params.toString());
      const json = await res.json();

      if (!res.ok) {
        showMessage(json.error || 'Failed to load employees.', 'error');
        tableBody.innerHTML = '';
        return;
      }

      renderTable(json.data);
    } catch (err) {
      showMessage('Network error while loading employees.', 'error');
      tableBody.innerHTML = '';
    }
  }

  function renderTable(employees) {
    if (!employees.length) {
      tableBody.innerHTML = '<tr><td colspan="5">No employees found.</td></tr>';
      return;
    }

    tableBody.innerHTML = employees.map(function (emp) {
      return (
        '<tr>' +
        '<td data-label="Name">' + escapeHtml(emp.name) + '</td>' +
        '<td data-label="Email">' + escapeHtml(emp.email) + '</td>' +
        '<td data-label="Position">' + escapeHtml(emp.position) + '</td>' +
        '<td data-label="Department"><span class="badge">' + escapeHtml(emp.department_name) + '</span></td>' +
        '<td data-label="Actions" class="col-actions">' +
        '<button class="btn-link" data-view="' + emp.employee_id + '">View</button>' +
        '<button class="btn-link" data-edit="' + emp.employee_id + '">Edit</button>' +
        '<button class="btn-link danger" data-delete="' + emp.employee_id + '" data-name="' + escapeHtml(emp.name) + '">Delete</button>' +
        '</td>' +
        '</tr>'
      );
    }).join('');
  }

  tableBody.addEventListener('click', function (e) {
    const view = e.target.getAttribute('data-view');
    const edit = e.target.getAttribute('data-edit');
    const del = e.target.getAttribute('data-delete');

    if (view) openViewModal(view);
    if (edit) openEditModal(edit);
    if (del) openDeleteModal(del, e.target.getAttribute('data-name'));
  });

  // ---------- Search / Filter ----------
  searchInput.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchEmployees, 300);
  });
  departmentFilter.addEventListener('change', fetchEmployees);

  // ---------- Add ----------
  document.getElementById('openAddEmployee').addEventListener('click', function () {
    employeeForm.reset();
    employeeIdField.value = '';
    employeeModalTitle.textContent = 'Add Employee';
    employeeFormError.hidden = true;
    openModal(employeeModal);
  });

  // ---------- Edit ----------
  async function openEditModal(id) {
    try {
      const res = await fetch(API_URL + '?id=' + id);
      const json = await res.json();
      if (!res.ok) { showMessage(json.error || 'Could not load employee.', 'error'); return; }

      const emp = json.data;
      employeeForm.reset();
      employeeFormError.hidden = true;
      employeeIdField.value = emp.employee_id;
      document.getElementById('empName').value = emp.name;
      document.getElementById('empEmail').value = emp.email;
      document.getElementById('empPosition').value = emp.position;
      document.getElementById('empDepartment').value = emp.department.department_id;
      employeeModalTitle.textContent = 'Edit Employee';
      openModal(employeeModal);
    } catch (err) {
      showMessage('Network error while loading employee.', 'error');
    }
  }

  // ---------- View ----------
  async function openViewModal(id) {
    viewModalBody.innerHTML = '<p>Loading...</p>';
    openModal(viewModal);
    try {
      const res = await fetch(API_URL + '?id=' + id);
      const json = await res.json();
      if (!res.ok) { viewModalBody.innerHTML = '<p>' + escapeHtml(json.error || 'Not found.') + '</p>'; return; }

      const emp = json.data;
      viewModalBody.innerHTML =
        '<div class="detail-row"><span>Full Name</span><strong>' + escapeHtml(emp.name) + '</strong></div>' +
        '<div class="detail-row"><span>Email</span><strong>' + escapeHtml(emp.email) + '</strong></div>' +
        '<div class="detail-row"><span>Position</span><strong>' + escapeHtml(emp.position) + '</strong></div>' +
        '<div class="detail-row"><span>Joined</span><strong>' + escapeHtml(emp.created_at) + '</strong></div>' +
        '<p class="detail-section-title">Linked Department</p>' +
        '<div class="detail-row"><span>Name</span><strong>' + escapeHtml(emp.department.department_name) + '</strong></div>' +
        '<div class="detail-row"><span>Description</span><strong>' + escapeHtml(emp.department.description || '—') + '</strong></div>';
    } catch (err) {
      viewModalBody.innerHTML = '<p>Network error while loading employee.</p>';
    }
  }

  // ---------- Delete ----------
  function openDeleteModal(id, name) {
    pendingDeleteId = id;
    deleteModalText.textContent = 'Are you sure you want to delete "' + name + '"? This cannot be undone.';
    openModal(deleteModal);
  }

  confirmDeleteBtn.addEventListener('click', async function () {
    if (!pendingDeleteId) return;
    try {
      const res = await fetch(API_URL + '?id=' + pendingDeleteId, { method: 'DELETE' });
      const json = await res.json();
      closeModal(deleteModal);
      if (!res.ok) { showMessage(json.error || 'Could not delete employee.', 'error'); return; }
      showMessage(json.message || 'Employee deleted.', 'success');
      fetchEmployees();
    } catch (err) {
      closeModal(deleteModal);
      showMessage('Network error while deleting employee.', 'error');
    }
    pendingDeleteId = null;
  });

  // ---------- Create / Update submit ----------
  employeeForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    employeeFormError.hidden = true;

    const payload = {
      name: document.getElementById('empName').value.trim(),
      email: document.getElementById('empEmail').value.trim(),
      position: document.getElementById('empPosition').value.trim(),
      department_id: document.getElementById('empDepartment').value,
    };

    const id = employeeIdField.value;
    const isEdit = !!id;
    const url = isEdit ? API_URL + '?id=' + id : API_URL;
    const method = isEdit ? 'PUT' : 'POST';

    try {
      const res = await fetch(url, {
        method: method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const json = await res.json();

      if (!res.ok) {
        employeeFormError.textContent = json.error || 'Something went wrong.';
        employeeFormError.hidden = false;
        return;
      }

      closeModal(employeeModal);
      showMessage(json.message || 'Saved.', 'success');
      fetchEmployees();
    } catch (err) {
      employeeFormError.textContent = 'Network error while saving employee.';
      employeeFormError.hidden = false;
    }
  });

  // Initial load
  fetchEmployees();
})();
