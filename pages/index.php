<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Allowed pages for both admin & clerk
$allowedPages = [
    'dashboard', 'stock_list', 'categories', 
    'suppliers', 'stock_in', 'stock_out', 'users',
    'reports',
];

if (!in_array($page, $allowedPages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucfirst($page) ?> - Inventory Management System</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">

  <!-- Sidebar -->
  <?php
    include '../layouts/sidebar.php';
  ?>

  <!-- Main Layout -->
  <div class="lg:pl-64">

    <!-- Navbar -->
    <?php include '../layouts/header.php'; ?>

    <!-- Main Content Area -->
    <main class="px-4 sm:px-6 lg:px-8 py-8">
      <div class="mx-auto max-w-7xl">
        <div id="page-content">
          <?php include "./$page.php"; ?>
        </div>
      </div>
    </main>

    <!-- Toast -->
    <?php include '../includes/toast.php'; ?>

    <!-- Footer -->
    <?php include '../layouts/footer.php'; ?>
  </div>
</body>
</html>
