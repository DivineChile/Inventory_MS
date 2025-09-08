<?php
include "../config/db.php";
?>

<div class="p-6">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">Categories</h1>
    <button onclick="openCategoryModal()" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
      + Add Category
    </button>
  </div>

  <!-- Search -->
  <div class="mb-4">
    <input type="text" id="searchCategory" 
           placeholder="Search categories..." 
           class="w-full sm:w-64 rounded-md border-gray-300 shadow-sm sm:text-sm px-3 py-2">
  </div>

  <!-- Table -->
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200">
      <thead class="bg-gray-100 border-b border-gray-200">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Category Name</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Description</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Created At</th>
          <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">Actions</th>
        </tr>
      </thead>
      <tbody id="categoryBody">
        <!-- Populated via JS -->
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="flex justify-between items-center mt-4" id="paginationContainer">
    <button id="prevPage" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">Prev</button>
    <span id="pageInfo" class="text-sm text-gray-600">Page 1</span>
    <button id="nextPage" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">Next</button>
  </div>
</div>

<?php include "../includes/modal_category.php"; ?>

<script>
let categoriesData = [];
let currentPage = 1;
const rowsPerPage = 5;

// Fetch categories
async function loadCategories() {
  const res = await fetch('../actions/get_categories.php');
  const data = await res.json();
  categoriesData = data;
  renderCategories();
}

// Render table with pagination
function renderCategories() {
  const tbody = document.getElementById('categoryBody');
  tbody.innerHTML = '';

  const searchVal = document.getElementById('searchCategory').value.toLowerCase();
  const filtered = categoriesData.filter(cat =>
    cat.category_name.toLowerCase().includes(searchVal) ||
    (cat.description && cat.description.toLowerCase().includes(searchVal))
  );

  const start = (currentPage - 1) * rowsPerPage;
  const paginated = filtered.slice(start, start + rowsPerPage);

  if (paginated.length === 0) {
    tbody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-500">No categories found</td></tr>`;
  } else {
    paginated.forEach(cat => {
      const tr = document.createElement('tr');
      tr.classList.add('border-b', 'border-gray-200');
      tr.innerHTML = `
        <td class="px-4 py-2 text-sm text-gray-700">${cat.category_name}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${cat.description || ''}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${cat.created_at}</td>
        <td class="px-4 py-2 text-sm text-gray-700 text-center">
          <button onclick='editCategory(${JSON.stringify(cat)})' 
                  class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded mr-2">Edit</button>
          <button onclick='deleteCategory(${cat.category_id})' 
                  class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Delete</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  document.getElementById('pageInfo').innerText = `Page ${currentPage} of ${Math.ceil(filtered.length / rowsPerPage)}`;
  document.getElementById('prevPage').disabled = currentPage === 1;
  document.getElementById('nextPage').disabled = currentPage === Math.ceil(filtered.length / rowsPerPage);
}

// Pagination controls
document.getElementById('prevPage').addEventListener('click', () => {
  if (currentPage > 1) {
    currentPage--;
    renderCategories();
  }
});
document.getElementById('nextPage').addEventListener('click', () => {
  const totalPages = Math.ceil(categoriesData.length / rowsPerPage);
  if (currentPage < totalPages) {
    currentPage++;
    renderCategories();
  }
});

// Search
document.getElementById('searchCategory').addEventListener('input', () => {
  currentPage = 1;
  renderCategories();
});

// Edit
function editCategory(cat) {
  openCategoryModal(cat);
}

// Delete
async function deleteCategory(id) {
  if (!confirm("Are you sure you want to delete this category?")) return;

  const res = await fetch(`../actions/delete_category.php?id=${id}`, { method: 'GET' });
  const data = await res.json();

  if (data.status === 'success') {
    showToast(data.message, "success");
    loadCategories();
  } else {
    showToast(data.message, "error");
  }
}

document.addEventListener('DOMContentLoaded', loadCategories);
</script>
