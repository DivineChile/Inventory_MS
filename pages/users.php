<?php

require_once "../config/db.php";

// (Optional) Access control: redirect non-admin users
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>

<div class="p-6">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">Manage Clerks</h1>
    <button onclick="openUserModal()" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
      + Add Clerk
    </button>
  </div>

  <!-- Search Bar -->
  <div class="mb-4">
    <input type="text" id="searchInput" placeholder="Search clerks..." 
      class="w-full sm:w-1/3 px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-500">
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200" id="usersTable">
      <thead class="bg-gray-100 border-b border-gray-200">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Full Name</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Created</th>
          <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">Actions</th>
        </tr>
      </thead>
      <tbody id="usersBody">
        <!-- Rows via AJAX -->
      </tbody>
    </table>
  </div>

  <!-- Pagination Controls -->
  <div class="flex justify-center mt-4 gap-2" id="pagination">
    <!-- Pagination buttons dynamically injected -->
  </div>
</div>

<?php include "../includes/modal_user.php"; ?>

<script>
let usersData = [];
let currentPage = 1;
const rowsPerPage = 5;

async function loadUsersTable() {
  const res = await fetch('../actions/get_users.php');
  const data = await res.json();
  usersData = data;
  currentPage = 1;
  renderTable();
}

function renderTable() {
  const tbody = document.getElementById('usersBody');
  tbody.innerHTML = '';

  const searchQuery = document.getElementById('searchInput').value.toLowerCase();
  const filtered = usersData.filter(user =>
    user.full_name.toLowerCase().includes(searchQuery) ||
    (user.email && user.email.toLowerCase().includes(searchQuery))
  );

  const start = (currentPage - 1) * rowsPerPage;
  const paginated = filtered.slice(start, start + rowsPerPage);

  if (paginated.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-gray-500">No clerks found</td></tr>`;
    renderPagination(filtered.length);
    return;
  }

  paginated.forEach(user => {
    const tr = document.createElement('tr');
    tr.classList.add('border-b', 'border-gray-200');

    tr.innerHTML = `
      <td class="px-4 py-2 text-sm text-gray-700">${user.full_name}</td>
      <td class="px-4 py-2 text-sm text-gray-700">${user.email ?? ''}</td>
      <td class="px-4 py-2 text-sm text-gray-700">${user.created_at}</td>
      <td class="px-4 py-2 text-sm text-gray-700 text-center">
        <button onclick='editUser(${JSON.stringify(user)})' 
          class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded mr-2">Edit</button>
        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded" onclick="deleteUser(${user.id})" 
          class="text-red-600 hover:underline">Delete</button>
      </td>
    `;

    tbody.appendChild(tr);
  });

  renderPagination(filtered.length);
}

function renderPagination(totalRows) {
  const totalPages = Math.ceil(totalRows / rowsPerPage);
  const pagination = document.getElementById('pagination');
  pagination.innerHTML = '';

  for (let i = 1; i <= totalPages; i++) {
    const btn = document.createElement('button');
    btn.innerText = i;
    btn.className = `px-3 py-1 border rounded ${i === currentPage ? 'bg-blue-600 text-white' : 'bg-white text-gray-700'}`;
    btn.onclick = () => { currentPage = i; renderTable(); };
    pagination.appendChild(btn);
  }
}

document.getElementById('searchInput').addEventListener('input', renderTable);

document.addEventListener('DOMContentLoaded', loadUsersTable);

function editUser(user) {
  openUserModal(user);
}

async function deleteUser(id) {
  if (!confirm("Are you sure you want to delete this clerk?")) return;

  const res = await fetch('../actions/delete_user.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${id}`
  });
  const data = await res.json();

  if (data.status === 'success') {
    showToast(data.message, 'success');
    loadUsersTable();
  } else {
    showToast(data.message, 'error');
  }
}
</script>
