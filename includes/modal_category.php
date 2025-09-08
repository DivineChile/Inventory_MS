<?php if (isset($_SESSION['user_id'])): ?>
<div id="categoryModal" 
     class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="categoryModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    
    <h2 id="categoryModalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Category</h2>
    
    <form id="categoryForm" class="space-y-4">
      <input type="hidden" name="category_id" id="category_id">
      
      <div>
        <label class="block text-sm font-medium text-gray-700">Category Name</label>
        <input type="text" name="category_name" id="category_name" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" id="description" rows="2"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"></textarea>
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeCategoryModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openCategoryModal(category = null) {
  document.getElementById('categoryForm').reset();
  document.getElementById('category_id').value = '';

  if (category) {
    document.getElementById('category_id').value = category.category_id;
    document.getElementById('category_name').value = category.category_name;
    document.getElementById('description').value = category.description;
    document.getElementById('categoryModalTitle').innerText = "Edit Category";
  } else {
    document.getElementById('categoryModalTitle').innerText = "Add Category";
  }

  const modal = document.getElementById('categoryModal');
  const content = document.getElementById('categoryModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeCategoryModal() {
  const modal = document.getElementById('categoryModal');
  const content = document.getElementById('categoryModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

document.getElementById('categoryForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  const res = await fetch('../actions/save_category.php', {
    method: 'POST',
    body: formData
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeCategoryModal();
    loadCategories();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
