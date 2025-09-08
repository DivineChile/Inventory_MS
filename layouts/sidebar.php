<!-- Backdrop (mobile only) -->
<div id="sidebar-backdrop"
     class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden 
            transition-opacity ease-in-out duration-300 
            opacity-0 pointer-events-none">
</div>

<!-- Sidebar -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 w-72 transform -translate-x-full 
              transition-transform duration-300 ease-in-out 
              lg:translate-x-0 bg-gray-900/95 backdrop-blur-xl 
              border-r border-gray-700/50 shadow-xl">

  <!-- Header -->
  <div class="flex h-16 items-center justify-between px-6 border-b border-gray-700/50">
    <div class="flex items-center space-x-3">
      <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg">
        <i data-lucide="package" class="text-white w-6 h-6"></i>
      </div>
      <div>
        <h1 class="text-lg font-bold text-white">InventoryMS</h1>
        <p class="text-xs text-gray-400">Management System</p>
      </div>
    </div>
    <button id="sidebar-close"
            class="lg:hidden p-2 rounded-lg hover:bg-gray-800 transition-colors">
      <i data-lucide="x" class="h-5 w-5 text-gray-400"></i>
    </button>
  </div>

  <!-- Navigation -->
  <nav class="flex-1 px-4 py-6 space-y-2">
    <a href="../pages/index.php?page=dashboard" class="sidebar-link" data-icon="layout-dashboard">Dashboard</a>
    <a href="../pages/index.php?page=stock_list" class="sidebar-link" data-icon="boxes">Stock List</a>
    <a href="../pages/index.php?page=stock_in" class="sidebar-link" data-icon="arrow-down-circle">Stock In</a>
    <a href="../pages/index.php?page=stock_out" class="sidebar-link" data-icon="arrow-up-circle">Stock Out</a>
    <a href="../pages/index.php?page=suppliers" class="sidebar-link" data-icon="truck">Suppliers</a>
    <a href="../pages/index.php?page=categories" class="sidebar-link" data-icon="tags">Categories</a>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="../pages/index.php?page=users" class="sidebar-link" data-icon="users">Manage Users</a>
      <a href="../pages/index.php?page=reports" class="sidebar-link" data-icon="bar-chart-2">Reports</a>
    <?php endif; ?>
    <a href="../logout.php" class="sidebar-link" data-icon="log-out">Logout</a>
  </nav>

  <!-- Footer -->
  <div class="p-4 border-t border-gray-700/50">
    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl p-4">
      <h3 class="text-sm font-semibold text-gray-800 mb-1">Need Help?</h3>
      <p class="text-xs text-gray-600 mb-3">Contact support for assistance</p>
      <button class="w-full bg-white/80 hover:bg-white text-gray-700 text-xs font-medium py-2 px-3 rounded-lg transition-colors">
        Get Support
      </button>
    </div>
  </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebar-backdrop');
  const openBtn = document.getElementById('menuBtn');
  const closeBtn = document.getElementById('sidebar-close');

  const openSidebar = () => {
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('opacity-0', 'pointer-events-none');
    document.body.classList.add('overflow-hidden');
  };

  const closeSidebar = () => {
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('opacity-0', 'pointer-events-none');
    document.body.classList.remove('overflow-hidden');
  };

  if (openBtn) openBtn.addEventListener('click', openSidebar);
  if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
  if (backdrop) backdrop.addEventListener('click', closeSidebar);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSidebar();
  });

  // Setup navigation links
  const links = document.querySelectorAll('.sidebar-link');
  const current = window.location.href;

  links.forEach(link => {
    link.classList.add('group', 'flex', 'items-center', 'px-4', 'py-3',
      'text-sm', 'font-medium', 'rounded-xl', 'transition-all', 'duration-200');

    const icon = document.createElement('i');
    icon.setAttribute('data-lucide', link.dataset.icon);
    icon.className = "mr-3 w-5 h-5";
    link.prepend(icon);

    if (current.includes(link.getAttribute('href'))) {
      link.classList.add('bg-gradient-to-r', 'from-emerald-500', 'to-teal-600',
        'text-white', 'shadow-lg', 'shadow-emerald-500/25');
    } else {
      link.classList.add('text-gray-300', 'hover:text-white', 'hover:bg-gray-800/80');
    }
  });

  lucide.createIcons(); // Render lucide icons
});
</script>
