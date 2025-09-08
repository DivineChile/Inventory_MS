<?php
// register.php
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
    <title>Register - Inventory Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-100 to-amber-200 flex items-center justify-center">

  <?php include './includes/toast.php'; ?>

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg">
    <h2 class="text-2xl font-bold text-center text-teal-700 mb-6">User Registration</h2>
    
    <form id="registerForm" novalidate action="actions/auth/register.php" method="POST" class="space-y-4">
      
      <div>
        <label class="block text-gray-700 font-medium">Full Name</label>
        <input type="text" name="full_name" required 
               class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400">
      </div>

      <div>
        <label class="block text-gray-700 font-medium">Role</label>
        <select name="role" required 
                class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400">
          <option value="">-- Select Role --</option>
          <option value="admin">Admin</option>
          <option value="clerk">Clerk</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700 font-medium">Email</label>
        <input type="email" name="email" required 
               class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400">
      </div>

      <div>
        <label class="block text-gray-700 font-medium">Password</label>
        <input type="password" name="password" required 
               class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400">
      </div>

      <button type="submit" 
              class="w-full bg-teal-600 text-white py-2 rounded-lg font-semibold hover:bg-teal-700 transition">
        Register
      </button>

      <p class="text-center text-sm mt-4 text-gray-600">
        Already have an account? 
        <a href="index.php" class="text-teal-600 font-medium hover:underline">Login here</a>
      </p>
    </form>
  </div>

  <!-- Script to validate registeration form -->
  <script>
    document.getElementById('registerForm').addEventListener('submit', async function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      try {
        const res = await fetch(this.action, {
          method: 'POST',
          body: formData
        });

        const data = await res.json();

        if (data.success) {
          showToast(data.message || 'Registration successful!', 'success');
          setTimeout(() => {
            window.location.href = './index.php';
          }, 1500);
        } else {
          showToast(data.message || 'Registration failed.', 'error');
        }
      } catch (error) {
        showToast('An unexpected error occurred.', 'error');
      }
    });
  </script>
</body>
</html>
