<?php include "../config/db.php" ?>

<?php if (isset($_SESSION['user_id'])): ?>
<div id="stockModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="stockModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    <h2 id="modalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Stock In</h2>
    
    <form id="stockForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Product</label>
        <select name="product_id" id="stock_product" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
          <option value="">-- Select Product --</option>
          <?php
          $products = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
          if (!$products) {
              die("Product query failed: " . $conn->error);
          }
          while ($row = $products->fetch_assoc()):
          ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="stock_quantity" required min="1"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Cost Price</label>
        <input type="number" name="cost_price" id="stock_cost_price" step="0.01" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Date Received</label>
        <input type="date" name="date_received" id="stock_date" value="<?= date('Y-m-d') ?>" readonly
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm bg-gray-100 cursor-not-allowed">
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeStockInModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openStockInModal() {
  document.getElementById('stockForm').reset();
  
  // Set today's date programmatically in case PHP date doesn't run (e.g., cached modal)
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('stock_date').value = today;

  const modal = document.getElementById('stockModal');
  const content = document.getElementById('stockModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeStockInModal() {
  const modal = document.getElementById('stockModal');
  const content = document.getElementById('stockModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

document.getElementById('stockForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.append('received_by', <?= $_SESSION['user_id'] ?>);

  const res = await fetch('../actions/save_stock_in.php', {
    method: 'POST',
    body: formData
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeStockInModal();
    loadStockIn();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
