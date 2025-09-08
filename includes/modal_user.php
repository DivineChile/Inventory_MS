<?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>
<div id="userModal" 
     class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="userModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    
    <h2 id="userModalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Clerk</h2>
    
    <form id="userForm" class="space-y-4">
      <input type="hidden" name="id" id="user_id">

      <div>
        <label class="block text-sm font-medium text-gray-700">Full Name</label>
        <input type="text" name="full_name" id="full_name" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"
          placeholder="Leave blank to keep unchanged">
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeUserModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openUserModal(user = null) {
  document.getElementById('userForm').reset();
  document.getElementById('user_id').value = '';

  if (user) {
    document.getElementById('user_id').value = user.id;
    document.getElementById('full_name').value = user.full_name;
    document.getElementById('email').value = user.email ?? '';
    document.getElementById('userModalTitle').innerText = "Edit Clerk";
    document.getElementById('password').value = '';
  } else {
    document.getElementById('userModalTitle').innerText = "Add Clerk";
  }

  const modal = document.getElementById('userModal');
  const content = document.getElementById('userModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeUserModal() {
  const modal = document.getElementById('userModal');
  const content = document.getElementById('userModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

document.getElementById('userForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  formData.append('role', 'clerk'); // force role to clerk

  const res = await fetch('../actions/save_user.php', {
    method: 'POST',
    body: formData
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeUserModal();
    loadUsersTable();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
