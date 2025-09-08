<?php
require_once '../config/db.php';
ini_set('error_log', __DIR__ . '../../my-php-error.log');

// Fetch user info
$userId = $_SESSION['user_id'] ?? 0;
$full_name = $_SESSION['user_name'] ?? 'User Name';
$role = $_SESSION['role'] ?? 'Clerk';

// Fetch total products
$stmt = $conn->prepare("SELECT COUNT(*) AS total_products FROM products");
$stmt->execute();
$totalProducts = $stmt->get_result()->fetch_assoc()['total_products'] ?? 0;
$stmt->close();

// Fetch low stock count (example: less than or equal to 10 units)
$lowStockThreshold = 10;
$stmt = $conn->prepare("SELECT COUNT(*) AS low_stock FROM products WHERE quantity <= ?");
$stmt->bind_param("i", $lowStockThreshold);
$stmt->execute();
$lowStock = $stmt->get_result()->fetch_assoc()['low_stock'] ?? 0;
$stmt->close();

// Fetch total suppliers
$stmt = $conn->prepare("SELECT COUNT(*) AS suppliers_count FROM suppliers");
$stmt->execute();
$totalSuppliers = $stmt->get_result()->fetch_assoc()['suppliers_count'] ?? 0;
$stmt->close();

// Fetch stock in today
$stmt = $conn->prepare("SELECT SUM(quantity) AS stock_in_today FROM stock_in WHERE DATE(date_received) = CURDATE()");
$stmt->execute();
$stockInToday = $stmt->get_result()->fetch_assoc()['stock_in_today'] ?? 0;
$stmt->close();

// Fetch stock out today
$stmt = $conn->prepare("SELECT SUM(quantity) AS stock_out_today FROM stock_out WHERE DATE(date_sold) = CURDATE()");
$stmt->execute();
$stockOutToday = $stmt->get_result()->fetch_assoc()['stock_out_today'] ?? 0;
$stmt->close();

?>

<main class="flex-1 p-6">
  <h2 class="text-2xl font-semibold text-gray-800 mb-6">Welcome, <?= htmlspecialchars($full_name) ?> 👋</h2>

  <!-- User Info -->
  <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Full Name</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($full_name) ?></h3>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Role</p>
      <h3 class="text-lg font-medium text-gray-800"><?= htmlspecialchars($role) ?></h3>
    </div>
  </section>

  <!-- Dashboard Summary Cards -->
  <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-blue-100 p-5 rounded shadow hover:bg-blue-200 transition">
      <h4 class="text-sm text-gray-600">Total Products</h4>
      <p class="text-2xl font-bold text-blue-800"><?= $totalProducts ?></p>
    </div>
    <div class="bg-yellow-100 p-5 rounded shadow hover:bg-yellow-200 transition">
      <h4 class="text-sm text-gray-600">Low Stock Items</h4>
      <p class="text-2xl font-bold text-yellow-800"><?= $lowStock ?></p>
    </div>
    <div class="bg-green-100 p-5 rounded shadow hover:bg-green-200 transition">
      <h4 class="text-sm text-gray-600">Suppliers</h4>
      <p class="text-2xl font-bold text-green-800"><?= $totalSuppliers ?></p>
    </div>
    <div class="bg-purple-100 p-5 rounded shadow hover:bg-purple-200 transition">
      <h4 class="text-sm text-gray-600">Stock In Today</h4>
      <p class="text-2xl font-bold text-purple-800"><?= $stockInToday ?></p>
    </div>
  </section>

  <!-- Stock Movement Today -->
  <section class="grid sm:grid-cols-2 gap-6 mb-6">
    <div class="bg-teal-100 p-5 rounded shadow hover:bg-teal-200 transition">
      <h4 class="text-sm text-gray-600">Stock Out Today</h4>
      <p class="text-2xl font-bold text-teal-800"><?= $stockOutToday ?></p>
    </div>
  </section>

  <!-- Placeholder for charts or recent activity -->
  <section class="bg-white p-6 rounded shadow">
    <h3 class="text-lg font-medium text-gray-800 mb-4">Recent Activity</h3>
    <p class="text-gray-500 text-sm">Recent stock in/out movements will be displayed here.</p>
  </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Check for low stock items
  fetch('../actions/low_stock_check.php')
    .then(response => response.json())
    .then(data => {
      if (Array.isArray(data) && data.length > 0) {
        data.forEach((item, index) => {
          setTimeout(() => {
            showToast(`Low stock alert: ${item.name} (Quantity: ${item.quantity})`, 'warning');
          }, index * 1500);
        });
      }
    });
});
</script>
