@extends('layouts.app')
@section('title','Admin - Users')
@section('content')
<div class="row mb-3">
   <div class="col-md-6">
    <input type="text" id="search" class="form-control" placeholder="Search name/email/role">
  </div>

  <div class="col-md-6 ">
  
    <button class="btn btn-success" id="createUserBtn">Create User</button>
  </div>

</div>

<table class="table table-striped">
  <thead>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
  </thead>
  <tbody id="usersTbody"></tbody>
</table>

<nav>
  <ul class="pagination" id="pagination"></ul>
</nav>
<!-- Create/Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalTitle">Create User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="userForm">
          <input type="hidden" id="userId">
          <div class="mb-3">
            <label for="userName" class="form-label">Name</label>
            <input type="text" id="userName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="userEmail" class="form-label">Email</label>
            <input type="email" id="userEmail" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="userRole" class="form-label">Role</label>
            <select id="userRole" class="form-select" required>
              <option value="user">User</option>
              <option value="manager">Manager</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="userPassword" class="form-label">Password</label>
             <div class="position-relative">
    <input type="password" id="userPassword" class="form-control pe-5" required>
    <i class="bi bi-eye toggle-password"
       data-target="#userPassword"
       style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer;">
    </i>
  </div>
        
          </div>
          <div class="mb-3">
  <label for="userPasswordConfirm" class="form-label">Confirm Password</label>
   <div class="position-relative">
    <input type="password" id="userPasswordConfirm" name="password_confirmation" class="form-control pe-5" required>
    <i class="bi bi-eye toggle-password"
       data-target="#userPasswordConfirm"
       style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer;">
    </i>
  </div>
</div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="saveUserBtn" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll(".toggle-password").forEach(icon => {
  icon.addEventListener("click", function () {
    const target = document.querySelector(this.getAttribute("data-target"));

    if (target.type === "password") {
      target.type = "text";
      this.classList.replace("bi-eye", "bi-eye-slash");
    } else {
      target.type = "password";
      this.classList.replace("bi-eye-slash", "bi-eye");
    }
  });
});

document.addEventListener('DOMContentLoaded', function() {
  let currentPage = 1;
  const perPage = 20;
  const pageWindow = 5; // how many page numbers to show

  const fetchUsers = async (page = 1, q = '') => {
    try {
      // Build URL with search & pagination
      let url = `${API_BASE}/admin/users?page=${page}`;
if (q && q.length > 0) {
  url = `${API_BASE}/admin/users/search?q=${encodeURIComponent(q)}&page=${page}`;
}
const res = await axios.get(url);

     
      const data = res.data.data ?? res.data; // user array
const meta = {
  current_page: res.data.current_page,
  last_page: res.data.last_page,
  per_page: res.data.per_page,
  total: res.data.total
};

      renderTable(data, meta);

    } catch (err) {
      console.error(err.response);
      const tbody = document.getElementById('usersTbody');
      tbody.innerHTML = '<tr><td colspan="5" class="text-danger">Error fetching users</td></tr>';
    }
  };

  const renderTable = (users, meta) => {
    const tbody = document.getElementById('usersTbody');
    tbody.innerHTML = '';
     users.forEach((u, index) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
 <td>${index + 1}</td>   <!-- Serial Number -->
         <td>${u.name}</td>
        <td>${u.email}</td>
        <td>${u.role}</td>
        <td>
            <button class="btn btn-sm btn-primary btn-edit" data-id="${u.id}">Edit</button>

          <button class="btn btn-sm btn-danger btn-delete" data-id="${u.id}">Delete</button>
        </td>`;
      tbody.appendChild(tr);
    });

    // Pagination
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
     // Previous button
    const prevLi = document.createElement('li');
    prevLi.className = 'page-item' + (meta.current_page === 1 ? ' disabled' : '');
    prevLi.innerHTML = `<a class="page-link" href="#" data-page="${meta.current_page - 1}">Prev</a>`;
    pagination.appendChild(prevLi);

    // Sliding page numbers
    let start = Math.max(1, meta.current_page - Math.floor(pageWindow / 2));
    let end = Math.min(meta.last_page, start + pageWindow - 1);
    start = Math.max(1, end - pageWindow + 1); // adjust start if near end

    for (let p = start; p <= end; p++) {
      const li = document.createElement('li');
      li.className = 'page-item' + (p === meta.current_page ? ' active' : '');
      li.innerHTML = `<a class="page-link" href="#" data-page="${p}">${p}</a>`;
      pagination.appendChild(li);
    }

    // Next button
    const nextLi = document.createElement('li');
    nextLi.className = 'page-item' + (meta.current_page === meta.last_page ? ' disabled' : '');
    nextLi.innerHTML = `<a class="page-link" href="#" data-page="${meta.current_page + 1}">Next</a>`;
    pagination.appendChild(nextLi);
  };

  // initial load
  fetchUsers();
  // Search input
  document.getElementById('search').addEventListener('keyup', function(e) {
    const q = e.target.value;
    if (q.length >= 2 || q.length === 0) {
      fetchUsers(1, q);
    }
  });

  // Pagination click
   document.getElementById('pagination').addEventListener('click', function(e) {
    e.preventDefault();
    const a = e.target.closest('a');
    if (!a) return;
    const p = parseInt(a.dataset.page);
    const q = document.getElementById('search').value;
    if (p >= 1) fetchUsers(p, q);
  });

  // Delete user
  document.getElementById('usersTbody').addEventListener('click', async function(e) {
    if (e.target.classList.contains('btn-delete')) {
      const id = e.target.dataset.id;
      if (!confirm('Delete user?')) return;
      try {
        await axios.delete(`${API_BASE}/admin/users/${id}`);
        fetchUsers(currentPage, document.getElementById('search').value);
      } catch (err) {
        alert(err.response?.data?.message || 'Delete failed');
      }
    }
  });

  // Refresh button
  document.getElementById('refreshBtn').addEventListener('click', () => fetchUsers(currentPage, document.getElementById('search').value));
});
const userModal = new bootstrap.Modal(document.getElementById('userModal'));
const userForm = document.getElementById('userForm');
const saveUserBtn = document.getElementById('saveUserBtn');
const userIdInput = document.getElementById('userId');
const userNameInput = document.getElementById('userName');
const userEmailInput = document.getElementById('userEmail');
const userRoleInput = document.getElementById('userRole');
const userPasswordInput = document.getElementById('userPassword');
const passwordConfirm = document.getElementById('userPasswordConfirm');
//userForm.addEventListener('submit', e => e.preventDefault());

// Open create modal
document.getElementById('createUserBtn').addEventListener('click', () => {
  userForm.reset();
  userIdInput.value = '';
    passwordConfirm.value = '';  // 🔥 ensure confirm password clears

  userModal.show();
  document.getElementById('userModalTitle').textContent = 'Create User';
  userPasswordInput.required = true;
});
userForm.addEventListener('submit', e => e.preventDefault());
userForm.addEventListener('keydown', e => { if (e.key === "Enter") e.preventDefault(); });

saveUserBtn.replaceWith(saveUserBtn.cloneNode(true));
const newSaveBtn = document.getElementById('saveUserBtn');

newSaveBtn.addEventListener('click', async () => {
  const id = userIdInput.value;
  const password = userPasswordInput.value;
  const passwordConfirm1 = passwordConfirm.value;
  const payload = {
    name: userNameInput.value,
    email: userEmailInput.value,
    role: userRoleInput.value,
    
  };
 if (!id) {
    if (!password || !passwordConfirm1) {
        alert("Password & confirm password are required");
        return;
    }
    if (password !== passwordConfirm1) {
        alert("Passwords do not match");
        return;
    }
    payload.password = password;
     payload.password_confirmation = passwordConfirm1; // 🔥 REQUIRED
}
if (id) {
    if (password || passwordConfirm1) {
        if (password !== passwordConfirm1) {
            alert("Passwords do not match");
            return;
        }
        payload.password = password;
                payload.password_confirmation = passwordConfirm1; // 🔥 REQUIRED

    }
}

  try {
    if(id) {
      // Update
      
      await axios.put(`${API_BASE}/admin/users/${id}`, payload);
      alert('User updated successfully');
    } else {
      // Create
      
      await axios.post(`${API_BASE}/admin/users`, payload);
      alert('User created successfully');
    }
    userModal.hide();
   try {
        await fetchUsers(currentPage);
    } catch (e) {
        console.warn("User list refresh failed (ignored)", e);
    }

} catch(err) {
    let msg = err.response?.data?.message || 'Error saving user';
    alert(msg);
}
//  try {
//     if(id) {
//       // Update
//       axios.put(`${API_BASE}/admin/users/${id}`, payload)
//   .then(res => {
//      alert('User updated successfully');
//      userModal.hide();
//      fetchUsers(currentPage);
//   })
//   .catch(err => {
//      alert(err.response?.data?.message || 'Error saving user');
//   });

    
//     } else {
//       // Create
//       axios.post(`${API_BASE}/admin/users`, payload)
//   .then(res => {
//      alert('User created successfully');
//      userModal.hide();
//      fetchUsers(currentPage);
//   })
//   .catch(err => {
//      alert(err.response?.data?.message || 'Error saving user');
//   });

     
//     }
   
//   } catch(err) {
//     alert(err.response?.data?.message || 'Error saving user');
//   }
});

// Edit button click
document.getElementById('usersTbody').addEventListener('click', function(e) {
  if(e.target.classList.contains('btn-edit')) {
    const tr = e.target.closest('tr');
    const id = e.target.dataset.id;
    userIdInput.value = id;
    userNameInput.value = tr.children[1].textContent;
    userEmailInput.value = tr.children[2].textContent;
    userRoleInput.value = tr.children[3].textContent;
    userPasswordInput.value = '';
    userPasswordInput.required = false; // optional for update
    document.getElementById('userModalTitle').textContent = 'Edit User';
    userModal.show();
  }
});

</script>
@endpush
