(function () {
  const API_URL = 'api/departments.php';

  const tableBody = document.getElementById('departmentTableBody');
  const tableMessage = document.getElementById('deptTableMessage');

  const modal = document.getElementById('departmentModal');
  const form = document.getElementById('departmentForm');
  const modalTitle = document.getElementById('departmentModalTitle');
  const formError = document.getElementById('departmentFormError');
  const idField = document.getElementById('departmentId');

  const deleteModal = document.getElementById('deleteDeptModal');
  const deleteModalText = document.getElementById('deleteDeptModalText');
  const confirmDeleteBtn = document.getElementById('confirmDeleteDeptBtn');
  let pendingDeleteId = null;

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
  function hideMessage() { tableMessage.hidden = true; }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  async function fetchDepartments() {
    tableBody.innerHTML = '<tr><td colspan="4">Loading...</td></tr>';
    hideMessage();
    try {
      const res = await fetch(API_URL);
      const json = await res.json();
      if (!res.ok) { showMessage(json.error || 'Failed to load departments.', 'error'); tableBody.innerHTML = ''; return; }
      renderTable(json.data);
    } catch (err) {
      showMessage('Network error while loading departments.', 'error');
      tableBody.innerHTML = '';
    }
  }

  function renderTable(departments) {
    if (!departments.length) {
      tableBody.innerHTML = '<tr><td colspan="4">No departments found.</td></tr>';
      return;
    }
    tableBody.innerHTML = departments.map(function (d) {
      return (
        '<tr>' +
        '<td data-label="Name">' + escapeHtml(d.department_name) + '</td>' +
        '<td data-label="Description">' + escapeHtml(d.description || '—') + '</td>' +
        '<td data-label="Employees"><span class="badge">' + d.employee_count + '</span></td>' +
        '<td data-label="Actions" class="col-actions">' +
        '<button class="btn-link" data-edit=\'' + JSON.stringify(d).replace(/'/g, '&#39;') + '\'>Edit</button>' +
        '<button class="btn-link danger" data-delete="' + d.department_id + '" data-name="' + escapeHtml(d.department_name) + '" data-count="' + d.employee_count + '">Delete</button>' +
        '</td>' +
        '</tr>'
      );
    }).join('');
  }

  tableBody.addEventListener('click', function (e) {
    if (e.target.hasAttribute('data-edit')) {
      const dept = JSON.parse(e.target.getAttribute('data-edit'));
      openEditModal(dept);
    }
    if (e.target.hasAttribute('data-delete')) {
      openDeleteModal(
        e.target.getAttribute('data-delete'),
        e.target.getAttribute('data-name'),
        parseInt(e.target.getAttribute('data-count'), 10)
      );
    }
  });

  document.getElementById('openAddDepartment').addEventListener('click', function () {
    form.reset();
    idField.value = '';
    modalTitle.textContent = 'Add Department';
    formError.hidden = true;
    openModal(modal);
  });

  function openEditModal(dept) {
    form.reset();
    formError.hidden = true;
    idField.value = dept.department_id;
    document.getElementById('deptName').value = dept.department_name;
    document.getElementById('deptDescription').value = dept.description || '';
    modalTitle.textContent = 'Edit Department';
    openModal(modal);
  }

  function openDeleteModal(id, name, count) {
    pendingDeleteId = id;
    if (count > 0) {
      deleteModalText.textContent = '"' + name + '" has ' + count + ' employee(s) assigned and cannot be deleted until they are reassigned or removed.';
      confirmDeleteBtn.hidden = true;
    } else {
      deleteModalText.textContent = 'Are you sure you want to delete "' + name + '"?';
      confirmDeleteBtn.hidden = false;
    }
    openModal(deleteModal);
  }

  confirmDeleteBtn.addEventListener('click', async function () {
    if (!pendingDeleteId) return;
    try {
      const res = await fetch(API_URL + '?id=' + pendingDeleteId, { method: 'DELETE' });
      const json = await res.json();
      closeModal(deleteModal);
      if (!res.ok) { showMessage(json.error || 'Could not delete department.', 'error'); return; }
      showMessage(json.message || 'Department deleted.', 'success');
      fetchDepartments();
    } catch (err) {
      closeModal(deleteModal);
      showMessage('Network error while deleting department.', 'error');
    }
    pendingDeleteId = null;
  });

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    formError.hidden = true;

    const payload = {
      department_name: document.getElementById('deptName').value.trim(),
      description: document.getElementById('deptDescription').value.trim(),
    };

    const id = idField.value;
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
        formError.textContent = json.error || 'Something went wrong.';
        formError.hidden = false;
        return;
      }

      closeModal(modal);
      showMessage(json.message || 'Saved.', 'success');
      fetchDepartments();
    } catch (err) {
      formError.textContent = 'Network error while saving department.';
      formError.hidden = false;
    }
  });

  fetchDepartments();
})();
