<?php
// reports.php
?>
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">📊 Reports Dashboard</h2>

    <!-- Summary Cards -->
    <div id="reports-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Dynamic report cards injected here -->
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap gap-4 mb-4">
        <input type="date" id="filter_from" class="border rounded p-2" placeholder="From Date">
        <input type="date" id="filter_to" class="border rounded p-2" placeholder="To Date">
        <select id="filter_type" class="border rounded p-2">
            <option value="">All Types</option>
            <option value="stock_in">Stock In</option>
            <option value="stock_out">Stock Out</option>
        </select>
        <button id="applyFilters" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Apply</button>
        <button id="exportCSV" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Export CSV</button>
    </div>

    <!-- Detailed Transactions Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Date</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Product</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Quantity</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Cost / Sold</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Total</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Supplier / Customer</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Handled By</th>
                </tr>
            </thead>
            <tbody id="transactionsBody">
                <!-- Rows populated dynamically -->
            </tbody>
        </table>
    </div>
</div>

<script>
let currentTransactions = []; // store latest fetched transactions

async function fetchReports() {
    try {
        const response = await fetch("../actions/get_reports.php");
        const data = await response.json();
        const container = document.getElementById("reports-container");
        container.innerHTML = "";

        if (data.success) {
            const reports = data.reports;
            for (const key in reports) {
                const value = reports[key];
                const card = document.createElement("div");
                card.className = "bg-white shadow-md rounded-lg p-4 text-center";
                card.innerHTML = `
                    <h3 class="text-lg font-semibold mb-2">${key.replace(/_/g, " ")}</h3>
                    <p class="text-2xl font-bold text-blue-600">${value}</p>
                `;
                container.appendChild(card);
            }
        } else {
            container.innerHTML = `<p class="text-red-500">${data.message}</p>`;
        }
    } catch (error) {
        console.error("Error fetching reports:", error);
        document.getElementById("reports-container").innerHTML =
            `<p class="text-red-500">⚠️ Failed to load reports.</p>`;
    }
}

async function fetchTransactions(filters = {}) {
    try {
        const params = {
            from: filters.from || '',
            to: filters.to || '',
            type: filters.type || ''
        };
        const query = new URLSearchParams(params).toString();
        const response = await fetch(`../actions/get_transactions.php?${query}`);
        const data = await response.json();

        currentTransactions = data.transactions || [];

        const tbody = document.getElementById("transactionsBody");
        tbody.innerHTML = "";

        if (data.success && currentTransactions.length > 0) {
            currentTransactions.forEach(row => {
                const tr = document.createElement("tr");
                tr.className = "border-b border-gray-200";
                tr.innerHTML = `
                    <td class="px-4 py-2 text-sm text-gray-700">${row.date}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">${row.product_name}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">${row.type}</td>
                    <td class="px-4 py-2 text-sm text-gray-700 text-right">${row.quantity}</td>
                    <td class="px-4 py-2 text-sm text-gray-700 text-right">${parseFloat(row.unit_price).toFixed(2)}</td>
                    <td class="px-4 py-2 text-sm text-gray-700 text-right">${(row.quantity * row.unit_price).toFixed(2)}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">${row.party}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">${row.handled_by}</td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4 text-gray-500">No transactions found</td></tr>`;
        }
    } catch (error) {
        console.error("Error fetching transactions:", error);
        document.getElementById("transactionsBody").innerHTML =
            `<tr><td colspan="8" class="text-center py-4 text-red-500">Failed to load transactions</td></tr>`;
    }
}

// Filter button
document.getElementById("applyFilters").addEventListener("click", () => {
    const filters = {
        from: document.getElementById("filter_from").value,
        to: document.getElementById("filter_to").value,
        type: document.getElementById("filter_type").value
    };
    fetchTransactions(filters);
});

// Export XLSX
document.getElementById("exportCSV").addEventListener("click", () => {
    if (!currentTransactions.length) return alert("No transactions to export.");

    const worksheetData = [
        ["Date", "Product", "Type", "Quantity", "Cost/Sold", "Total", "Supplier/Customer", "Handled By"]
    ];

    currentTransactions.forEach(row => {
        worksheetData.push([
            row.date,
            row.product_name,
            row.type,
            row.quantity,
            parseFloat(row.unit_price).toFixed(2),
            (row.quantity * row.unit_price).toFixed(2),
            row.party,
            row.handled_by
        ]);
    });

    const ws = XLSX.utils.aoa_to_sheet(worksheetData);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Transactions");
    XLSX.writeFile(wb, "transactions_report.xlsx");
});

// Load on page load
document.addEventListener("DOMContentLoaded", () => {
    fetchReports();
    fetchTransactions();
});
</script>