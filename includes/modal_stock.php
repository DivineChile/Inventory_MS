<?php include "../config/db.php"?>

<?php if (isset($_SESSION['user_id'])): ?>
<div id="stockModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="stockModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    <h2 id="modalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Stock</h2>
    
    <form id="stockForm" class="space-y-4">
      <input type="hidden" name="id" id="stock_id">

      <div>
        <label class="block text-sm font-medium text-gray-700">Product Name</label>
        <input type="text" name="name" id="stock_name" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <select name="category_id" id="stock_category" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
          <option value="">-- Select Category --</option>
          <?php
         $categories = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");

            if (!$categories) {
                die("Query failed: " . $conn->error);
            }

            while ($row = $categories->fetch_assoc()):
            ?>
                <option value="<?= $row['category_id'] ?>"><?= htmlspecialchars($row['category_name']) ?></option>
            <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Supplier</label>
        <select name="supplier_id" id="stock_supplier" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
          <option value="">-- Select Supplier --</option>
          <?php
          $suppliers = $conn->query("SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name ASC");
          while ($row = $suppliers->fetch_assoc()):
          ?>
            <option value="<?= $row['supplier_id'] ?>"><?= htmlspecialchars($row['supplier_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="stock_quantity" required min="0"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Price</label>
        <input type="number" name="price" id="stock_price" step="0.01" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeStockModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openStockModal(title = 'Add Stock', stock = null) {
  document.getElementById('modalTitle').textContent = title;
  document.getElementById('stockForm').reset();
  document.getElementById('stock_id').value = stock?.id || '';
  document.getElementById('stock_name').value = stock?.name || '';
  document.getElementById('stock_category').value = stock?.category_id || '';
  document.getElementById('stock_supplier').value = stock?.supplier_id || '';
  document.getElementById('stock_quantity').value = stock?.quantity || '';
  document.getElementById('stock_price').value = stock?.price || '';

  const modal = document.getElementById('stockModal');
  const content = document.getElementById('stockModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeStockModal() {
  const modal = document.getElementById('stockModal');
  const content = document.getElementById('stockModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

// Handle form submit with AJAX
document.getElementById('stockForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  // Decide action: if there's a hidden id field and it's not empty → update
  const action = formData.get('id') ? 'update' : 'save';
  formData.append('action', action);

  const res = await fetch('../actions/save_stock.php', {
    method: 'POST',
    body: formData // This will work with $_POST
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeStockModal();
    loadStockTable();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
