<div class="p-6 max-w-7xl mx-auto">
  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold">Stock List</h1>
    <button 
      onclick="openStockModal('Add Stock', null)"
      class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow"
    >
      + Add Stock
    </button>
  </div>

  <!-- Search -->
  <div class="mb-4">
    <input 
      type="text" 
      id="searchInput" 
      placeholder="Search stocks..."
      class="w-full md:w-1/3 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
      oninput="filterStocks()"
    >
  </div>

  <!-- Stock Table -->
  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="w-full border-collapse">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Name</th>
          <th class="px-4 py-3 text-left">Category</th>
          <th class="px-4 py-3 text-left">Supplier</th>
          <th class="px-4 py-3 text-left">Quantity</th>
          <th class="px-4 py-3 text-left">Actions</th>
        </tr>
      </thead>
      <tbody id="stockTable">
        
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="flex items-center justify-between mt-4">
    <button 
      id="prevPage" 
      onclick="changePage(-1)"
      class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
    >
      Prev
    </button>
    <span id="pageIndicator">Page 1</span>
    <button 
      id="nextPage" 
      onclick="changePage(1)"
      class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300"
    >
      Next
    </button>
  </div>
</div>

<?php include '../includes/modal_stock.php'; ?>

<script>
    let stocks = [];       // All data loaded once
  let currentPage = 1;
  const rowsPerPage = 5; // Change this to control items per page
  let searchTerm = '';

  async function loadAllStocks() {
    const res = await fetch(`../actions/get_stock.php`);
    stocks = await res.json();
    renderTable();
  }

  function renderTable() {
    const table = document.getElementById('stockTable');
    table.innerHTML = '';

    // Filter by search
    let filteredStocks = stocks.filter(stock =>
      Object.values(stock).some(val =>
        String(val).toLowerCase().includes(searchTerm.toLowerCase())
      )
    );

    // Pagination slice
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = filteredStocks.slice(start, end);

    // Render rows
    pageData.forEach(stock => {
      table.innerHTML += `
        <tr class="border-b">
          <td class="px-4 py-3">${stock.id}</td>
          <td class="px-4 py-3">${stock.name}</td>
          <td class="px-4 py-3">${stock.category}</td>
          <td class="px-4 py-3">${stock.supplier}</td>
          <td class="px-4 py-3">${stock.quantity}</td>
          <td class="px-4 py-3 flex gap-2">
            <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded"
              onclick='openStockModal("Edit Stock", ${JSON.stringify(stock)})'>Edit</button>
            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded"
              onclick='deleteStock(${stock.id})'>Delete</button>
          </td>
        </tr>
      `;
    });

    // Update page indicator
    document.getElementById('pageIndicator').innerText = `Page ${currentPage} of ${Math.ceil(filteredStocks.length / rowsPerPage)}`;
  }

  document.getElementById('searchInput').addEventListener('input', function () {
    searchTerm = this.value;
    currentPage = 1; // reset to first page on search
    renderTable();
  });

  function changePage(dir) {
    const filteredLength = stocks.filter(stock =>
      Object.values(stock).some(val =>
        String(val).toLowerCase().includes(searchTerm.toLowerCase())
      )
    ).length;

    const totalPages = Math.ceil(filteredLength / rowsPerPage);

    currentPage += dir;
    if (currentPage < 1) currentPage = 1;
    if (currentPage > totalPages) currentPage = totalPages;

    renderTable();
  }

  async function deleteStock(id) {
    if (!confirm('Are you sure you want to delete this stock?')) return;
    const res = await fetch(`../actions/delete_stock.php?id=${id}`, { method: 'DELETE' });
    const data = await res.json();
    if (data.success) {
      stocks = stocks.filter(s => s.id !== id); // remove from array
      renderTable();
    } else {
      alert(data.message);
    }
  }

  // Load data once on page load
  loadAllStocks();
</script>
