<?php if (isset($_SESSION['user_id'])): ?>
<div id="supplierModal" 
     class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="supplierModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    
    <h2 id="supplierModalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add Supplier</h2>
    
    <form id="supplierForm" class="space-y-4">
      <input type="hidden" name="supplier_id" id="supplier_id">
      
      <div>
        <label class="block text-sm font-medium text-gray-700">Supplier Name</label>
        <input type="text" name="supplier_name" id="supplier_name" required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Contact Name</label>
        <input type="text" name="contact_name" id="contact_name" 
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Phone</label>
        <input type="text" name="phone" id="phone"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Address</label>
        <textarea name="address" id="address" rows="2"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"></textarea>
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save
        </button>
        <button type="button" onclick="closeSupplierModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openSupplierModal(supplier = null) {
  document.getElementById('supplierForm').reset();
  document.getElementById('supplier_id').value = '';

  if (supplier) {
    document.getElementById('supplier_id').value = supplier.supplier_id;
    document.getElementById('supplier_name').value = supplier.supplier_name;
    document.getElementById('contact_name').value = supplier.contact_name;
    document.getElementById('phone').value = supplier.phone;
    document.getElementById('email').value = supplier.email;
    document.getElementById('address').value = supplier.address;
    document.getElementById('supplierModalTitle').innerText = "Edit Supplier";
  } else {
    document.getElementById('supplierModalTitle').innerText = "Add Supplier";
  }

  const modal = document.getElementById('supplierModal');
  const content = document.getElementById('supplierModalContent');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeSupplierModal() {
  const modal = document.getElementById('supplierModal');
  const content = document.getElementById('supplierModalContent');
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

document.getElementById('supplierForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  const res = await fetch('../actions/add_supplier.php', {
    method: 'POST',
    body: formData
  });

  const data = await res.json();

  if (data.status === 'success') {
    closeSupplierModal();
    loadSuppliers();
    showToast(data.message, "success");
  } else {
    showToast(data.message, "error");
  }
});
</script>
<?php endif; ?>
