<footer class="bg-gray-900 border-t border-gray-700 mt-12">
  <div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Logo + Tagline -->
      <div>
        <h2 class="text-xl font-semibold text-white">Inventory System</h2>
        <p class="text-sm text-gray-400 mt-2">
          Streamlined stock control and supplier management for your business.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wide">Quick Links</h3>
        <ul class="mt-4 space-y-2">
          <li><a href="../pages/index.php?page=dashboard" class="text-gray-400 hover:text-emerald-400 text-sm transition">Dashboard</a></li>
          <li><a href="../pages/index.php?page=stock_list" class="text-gray-400 hover:text-emerald-400 text-sm transition">Manage Stock</a></li>
          <li><a href="../pages/index.php?page=suppliers" class="text-gray-400 hover:text-emerald-400 text-sm transition">Manage Suppliers</a></li>
          <li><a href="../pages/index.php?page=categories" class="text-gray-400 hover:text-emerald-400 text-sm transition">Manage Categories</a></li>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <li><a href="../pages/index.php?page=users" class="text-gray-400 hover:text-emerald-400 text-sm transition">Manage Users</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wide">Contact</h3>
        <ul class="mt-4 space-y-2 text-sm text-gray-400">
          <li>Email: support@inventory.com</li>
          <li>Phone: +234 901 234 5678</li>
          <li>Address: 45 Warehouse Road, Lagos, Nigeria</li>
        </ul>
      </div>
    </div>

    <!-- Divider -->
    <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm text-gray-500">
      &copy; <span id="year"></span> Inventory Management System. All rights reserved.
    </div>
  </div>
</footer>

<!-- Optional JavaScript to set current year -->
<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>
