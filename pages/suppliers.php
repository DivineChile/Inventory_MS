<?php include "../config/db.php"; ?>

<div class="p-6">
  <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
    <h1 class="text-2xl font-semibold text-gray-800">Suppliers</h1>
    <button onclick="openSupplierModal()" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
      + Add Supplier
    </button>
  </div>

  <!-- Search Bar -->
  <div class="mb-4">
    <input type="text" id="supplierSearch" placeholder="Search suppliers..." 
           class="w-full sm:w-1/3 px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
  </div>

  <!-- Table -->
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200" id="supplierTable">
      <thead class="bg-gray-100 border-b border-gray-200">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Supplier Name</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Contact Name</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Phone</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Address</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Created At</th>
          <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">Actions</th>
        </tr>
      </thead>
      <tbody id="supplierBody">
        <!-- Rows via AJAX -->
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="flex justify-center mt-4">
    <button id="prevPage" class="px-3 py-1 border rounded-l-lg bg-gray-200 hover:bg-gray-300">Prev</button>
    <span id="pageInfo" class="px-4 py-1 border-t border-b bg-white"></span>
    <button id="nextPage" class="px-3 py-1 border rounded-r-lg bg-gray-200 hover:bg-gray-300">Next</button>
  </div>
</div>

<?php include "../includes/modal_supplier.php"; ?>

<script>
let suppliersData = [];
let currentPage = 1;
const rowsPerPage = 5;

// Fetch suppliers
async function loadSuppliers() {
  const res = await fetch('../actions/get_suppliers.php');
  suppliersData = await res.json();
  renderTable();
}

// Render table
function renderTable() {
  const tbody = document.getElementById('supplierBody');
  tbody.innerHTML = '';

  const searchQuery = document.getElementById('supplierSearch').value.toLowerCase();
  const filteredData = suppliersData.filter(s => 
    s.supplier_name.toLowerCase().includes(searchQuery) ||
    s.contact_name.toLowerCase().includes(searchQuery) ||
    s.phone.toLowerCase().includes(searchQuery) ||
    s.email.toLowerCase().includes(searchQuery)
  );

  const start = (currentPage - 1) * rowsPerPage;
  const paginatedData = filteredData.slice(start, start + rowsPerPage);

  if (paginatedData.length === 0) {
    tbody.innerHTML = `<tr>
      <td colspan="7" class="text-center py-4 text-gray-500">No suppliers found</td>
    </tr>`;
  } else {
    paginatedData.forEach(row => {
      const tr = document.createElement('tr');
      tr.classList.add('border-b', 'border-gray-200');
      tr.innerHTML = `
        <td class="px-4 py-2 text-sm text-gray-700">${row.supplier_name}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.contact_name || ''}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.phone || ''}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.email || ''}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.address || ''}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.created_at}</td>
        <td class="px-4 py-2 text-sm text-center">
          <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded" onclick="editSupplier(${row.supplier_id})">Edit</button>
          <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 ml-2 rounded" onclick="deleteSupplier(${row.supplier_id})">Delete</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${Math.ceil(filteredData.length / rowsPerPage)}`;
}

// Pagination controls
document.getElementById('prevPage').addEventListener('click', () => {
  if (currentPage > 1) {
    currentPage--;
    renderTable();
  }
});

document.getElementById('nextPage').addEventListener('click', () => {
  const searchQuery = document.getElementById('supplierSearch').value.toLowerCase();
  const filteredData = suppliersData.filter(s => 
    s.supplier_name.toLowerCase().includes(searchQuery) ||
    s.contact_name.toLowerCase().includes(searchQuery) ||
    s.phone.toLowerCase().includes(searchQuery) ||
    s.email.toLowerCase().includes(searchQuery)
  );
  if (currentPage < Math.ceil(filteredData.length / rowsPerPage)) {
    currentPage++;
    renderTable();
  }
});

function editSupplier(id) {
  const supplier = suppliersData.find(s => s.supplier_id == id);
  if (!supplier) {
    showToast("Supplier not found", "error");
    return;
  }
  openSupplierModal(supplier);
}

async function deleteSupplier(id) {
  if (!confirm("Are you sure you want to delete this supplier?")) return;

  const res = await fetch(`../actions/delete_supplier.php`, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `supplier_id=${id}`,
  });

  const data = await res.json();

  if (data.status === "success") {
    showToast(data.message, "success");
    loadSuppliersTable();
  } else {
    showToast(data.message, "error");
  }
}

// Search filter
document.getElementById('supplierSearch').addEventListener('input', () => {
  currentPage = 1;
  renderTable();
});

document.addEventListener('DOMContentLoaded', loadSuppliers);
</script>
