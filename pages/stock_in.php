<div class="p-6 max-w-7xl mx-auto">
  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold">Stock In</h1>
    <button 
      onclick="openStockInModal('Add Stock In', null)"
      class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow"
    >
      + Add Stock In
    </button>
  </div>

  <!-- Filters -->
  <div class="flex flex-col md:flex-row md:items-center gap-4 mb-4">
    <input 
      type="text" 
      id="searchInput" 
      placeholder="Search..."
      class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
    >
    <div class="flex flex-col md:flex-row md:items-center gap-2">
      <input type="date" id="dateFrom" class="border border-gray-300 rounded px-3 py-2">
      <span class="hidden md:block">-</span>
      <input type="date" id="dateTo" class="border border-gray-300 rounded px-3 py-2">
      <button 
        onclick="filterByDate()"
        class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded"
      >
        Filter
      </button>
    </div>
  </div>

  <!-- Stock In Table -->
  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="w-full border-collapse">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Product</th>
          <th class="px-4 py-3 text-left">Quantity</th>
          <th class="px-4 py-3 text-left">Cost Price</th>
          <th class="px-4 py-3 text-left">Received By</th>
          <th class="px-4 py-3 text-left">Date Received</th>
        </tr>
      </thead>
      <tbody id="stockInTable"></tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="flex items-center justify-between mt-4">
    <button 
      onclick="changePage(-1)"
      class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
    >
      Prev
    </button>
    <span id="pageIndicator">Page 1</span>
    <button 
      onclick="changePage(1)"
      class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
    >
      Next
    </button>
  </div>
</div>

<?php include '../includes/modal_stock_in.php'; ?>

<script>
  let stockInData = [];
  let currentPage = 1;
  const rowsPerPage = 5;
  let searchTerm = '';

  async function loadStockIn() {
    const res = await fetch(`../actions/get_stock_in.php`);
    stockInData = await res.json();
    console.log(stockInData)
    renderStockInTable();
  }

  function renderStockInTable() {
    const table = document.getElementById('stockInTable');
    table.innerHTML = '';

    // Search filter
    let filtered = stockInData.filter(row =>
      Object.values(row).some(val =>
        String(val).toLowerCase().includes(searchTerm.toLowerCase())
      )
    );

    // Pagination slice
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filtered.slice(start, end);

    // Render rows
    pageData.forEach(row => {
      table.innerHTML += `
        <tr class="border-b">
          <td class="px-4 py-3">${row.stock_in_id}</td>
          <td class="px-4 py-3">${row.product_name ?? 'N/A'}</td>
          <td class="px-4 py-3">${row.quantity}</td>
          <td class="px-4 py-3">${row.cost_price}</td>
          <td class="px-4 py-3">${row.received_by}</td>
          <td class="px-4 py-3">${row.date_received}</td>
        </tr>
      `;
    });

    document.getElementById('pageIndicator').innerText = 
      `Page ${currentPage} of ${Math.ceil(filtered.length / rowsPerPage)}`;
  }

  document.getElementById('searchInput').addEventListener('input', function () {
    searchTerm = this.value;
    currentPage = 1;
    renderStockInTable();
  });

  function filterByDate() {
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;

    if (!from || !to) return;

    stockInData = stockInData.filter(row => {
      return row.date_received >= from && row.date_received <= to;
    });

    currentPage = 1;
    renderStockInTable();
  }

  function changePage(dir) {
    const totalPages = Math.ceil(
      stockInData.filter(row =>
        Object.values(row).some(val =>
          String(val).toLowerCase().includes(searchTerm.toLowerCase())
        )
      ).length / rowsPerPage
    );

    currentPage += dir;
    if (currentPage < 1) currentPage = 1;
    if (currentPage > totalPages) currentPage = totalPages;

    renderStockInTable();
  }

  async function deleteStockIn(id) {
    if (!confirm('Are you sure you want to delete this record?')) return;
    const res = await fetch(`../actions/delete_stock_in.php?id=${id}`, { method: 'DELETE' });
    const data = await res.json();
    if (data.success) {
      stockInData = stockInData.filter(s => s.stock_in_id !== id);
      renderStockInTable();
    } else {
      alert(data.message);
    }
  }

  loadStockIn();
</script>
