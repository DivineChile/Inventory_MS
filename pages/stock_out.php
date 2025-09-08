<?php
include "../config/db.php";
?>

<div class="p-6">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">Stock Out</h1>
    <button onclick="openStockOutModal()" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
      + Add Stock Out
    </button>
  </div>

  <!-- Search -->
  <div class="mb-4">
    <input type="text" id="searchInput" placeholder="Search by product or customer..."
      class="w-full sm:w-1/3 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:border-blue-300">
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200" id="stockOutTable">
      <thead class="bg-gray-100 border-b border-gray-200">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Date Sold</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Product</th>
          <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Quantity</th>
          <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Sold Price</th>
          <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Total</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Customer</th>
          <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Sold By</th>
        </tr>
      </thead>
      <tbody id="stockOutBody">
        <!-- Rows populated via JS -->
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="flex justify-between items-center mt-4" id="paginationControls">
    <button id="prevPage" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300" disabled>Prev</button>
    <span id="pageInfo" class="text-sm text-gray-600">Page 1</span>
    <button id="nextPage" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">Next</button>
  </div>
</div>

<?php include "../includes/modal_stock_out.php"; ?>

<script>
let stockOutData = [];
let currentPage = 1;
const rowsPerPage = 5;

async function loadStockOutTable() {
  const res = await fetch('../actions/get_stock_out.php');
  const data = await res.json();
  stockOutData = data;
  renderTable();
}

function renderTable() {
  const tbody = document.getElementById('stockOutBody');
  tbody.innerHTML = '';

  // Filter
  const searchTerm = document.getElementById('searchInput').value.toLowerCase();
  const filteredData = stockOutData.filter(row =>
    row.product_name.toLowerCase().includes(searchTerm) ||
    row.customer_name.toLowerCase().includes(searchTerm)
  );

  // Pagination logic
  const start = (currentPage - 1) * rowsPerPage;
  const paginatedData = filteredData.slice(start, start + rowsPerPage);

  if (paginatedData.length === 0) {
    tbody.innerHTML = `<tr>
      <td colspan="7" class="text-center py-4 text-gray-500">No stock out records found</td>
    </tr>`;
  } else {
    paginatedData.forEach(row => {
      const tr = document.createElement('tr');
      tr.classList.add('border-b', 'border-gray-200');

      tr.innerHTML = `
        <td class="px-4 py-2 text-sm text-gray-700">${row.date_sold}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.product_name}</td>
        <td class="px-4 py-2 text-sm text-gray-700 text-right">${row.quantity}</td>
        <td class="px-4 py-2 text-sm text-gray-700 text-right">${parseFloat(row.sold_price).toFixed(2)}</td>
        <td class="px-4 py-2 text-sm text-gray-700 text-right">${(row.quantity * row.sold_price).toFixed(2)}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.customer_name}</td>
        <td class="px-4 py-2 text-sm text-gray-700">${row.sold_by_name}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  updatePaginationControls(filteredData.length);
}

function updatePaginationControls(totalFiltered) {
  const totalPages = Math.ceil(totalFiltered / rowsPerPage);
  document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages || 1}`;
  document.getElementById('prevPage').disabled = currentPage === 1;
  document.getElementById('nextPage').disabled = currentPage === totalPages || totalPages === 0;
}

document.getElementById('searchInput').addEventListener('input', () => {
  currentPage = 1; 
  renderTable();
});

document.getElementById('prevPage').addEventListener('click', () => {
  if (currentPage > 1) {
    currentPage--;
    renderTable();
  }
});

document.getElementById('nextPage').addEventListener('click', () => {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase();
  const filteredData = stockOutData.filter(row =>
    row.product_name.toLowerCase().includes(searchTerm) ||
    row.customer_name.toLowerCase().includes(searchTerm)
  );
  const totalPages = Math.ceil(filteredData.length / rowsPerPage);
  if (currentPage < totalPages) {
    currentPage++;
    renderTable();
  }
});

document.addEventListener('DOMContentLoaded', loadStockOutTable);
</script>
