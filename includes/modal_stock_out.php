<?php if (isset($_SESSION['user_id'])): ?>
<div id="stockOutModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="stockOutModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    <h2 id="stockOutModalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Stock Out</h2>
    
    <form id="stockOutForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Product</label>
        <select name="product_id" id="stock_out_product" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
          <option value="">-- Select Product --</option>
          <?php
          $products = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
          while ($row = $products->fetch_assoc()):
          ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="stock_out_quantity" required min="1"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Sold Price</label>
        <input type="number" name="sold_price" id="stock_out_sold_price" step="0.01" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Customer Name</label>
        <input type="text" name="customer_name" id="stock_out_customer" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Date Sold</label>
        <input type="date" name="date_sold" id="stock_out_date" value="<?= date('Y-m-d') ?>" readonly
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm bg-gray-100">
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeStockOutModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openStockOutModal() {
  document.getElementById('stockOutForm').reset();
  const modal = document.getElementById('stockOutModal');
  const content = document.getElementById('stockOutModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeStockOutModal() {
  const modal = document.getElementById('stockOutModal');
  const content = document.getElementById('stockOutModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

document.getElementById('stockOutForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.append('sold_by', <?= $_SESSION['user_id'] ?>);

  const res = await fetch('../actions/save_stock_out.php', {
    method: 'POST',
    body: formData
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeStockOutModal();
    loadStockOutTable();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
