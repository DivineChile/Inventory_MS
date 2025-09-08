<?php
// login.php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ./pages/index.php?page=dashboard');
    exit();
}

?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-100 to-gray-200 flex items-center justify-center">

  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-gray-200">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Inventory System Login</h2>

    <form id="loginForm" novalidate action="./actions/auth/login.php" method="POST" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-400 focus:outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" required
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-400 focus:outline-none">
      </div>

      <button type="submit"
              class="w-full py-2 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
        Login
      </button>

      <p class="text-sm text-center mt-4">Don’t have an account? meet an admin for help
        <!-- <a href="register.php" class="text-emerald-600 hover:underline">Register</a> -->
      </p>
    </form>
  </div>

  <?php include './includes/toast.php'; ?>

  <!-- Script to validate login form -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('loginForm');

      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        try {
          const res = await fetch(form.action, {
            method: 'POST',
            body: formData
          });

          const data = await res.json();

          if (res.ok && data.success) {
            showToast(data.message || 'Login successful!', 'success');
            setTimeout(() => {
              window.location.href = './pages/index.php?page=dashboard';
            }, 1000);
          } else {
            showToast(data.message || 'Invalid email or password', 'error');
          }
        } catch (err) {
          showToast('An error occurred. Please try again.', 'error');
        }
      });
    });
  </script>

</body>
</html>
