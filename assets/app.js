const PAYMENT_LABELS = {
  'TRIPAY_QRIS': 'QRIS (IDR)',
  'TRIPAY_VA': 'Virtual Account (IDR)',
  'PAYPAL_USD': 'PayPal Checkout (USD)'
};

function showAlert(msg) {
  const box = document.getElementById('globalAlert');
  box.innerText = msg;
  box.style.display = 'block';
  setTimeout(() => { box.style.display = 'none'; }, 6000);
}

function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function handleTopSearch(val) {
  searchKeyword = val.trim().toLowerCase();
  renderProducts();
}

function filterCat(category, btnEl) {
  currentCategory = category;
  document.querySelectorAll('.mp-tab').forEach(t => t.classList.remove('active'));
  btnEl.classList.add('active');
  renderProducts();
}

function renderProducts() {
  const items = CATALOG.filter(p => {
    const matchCat = currentCategory === 'all' || p.category === currentCategory;
    const matchSearch = !searchKeyword || p.name.toLowerCase().includes(searchKeyword) || p.category.toLowerCase().includes(searchKeyword);
    return matchCat && matchSearch;
  });
  const container = document.getElementById('productContainer');
  if (!items.length) {
    container.innerHTML = '<p style="font-size:13px; color:#64748b;">Produk tidak ditemukan.</p>';
    return;
  }
  container.innerHTML = items.map(p => {
    const isPhys = Number(p.is_physical) === 1;
    const metaText = isPhys
      ? `Produk Fisik &bull; Berat: ${Number(p.weight_gram)}g &bull; Stok: ${Number(p.stock)}`
      : `Produk Digital &bull; Instan`;
    return `
      <div class="mp-prod-item ${selectedProduct && selectedProduct.code === p.code ? 'selected' : ''}" onclick="chooseProd('${p.code}')">
        <div class="mp-prod-name">${p.name}</div>
        <div class="mp-prod-meta">${metaText}</div>
        <div class="mp-prod-price">Rp ${Number(p.price_idr).toLocaleString('id-ID')}</div>
        <div class="mp-prod-usd">PayPal: $${Number(p.price_usd).toFixed(2)} USD</div>
      </div>
    `;
  }).join('');
}

function chooseProd(code) {
  selectedProduct = CATALOG.find(p => p.code === code);
  renderProducts();
  updateSummary();
}

function selectPay(method, el) {
  selectedPayment = method;
  document.querySelectorAll('.mp-pay-item').forEach(i => i.classList.remove('selected'));
  el.classList.add('selected');
  updateSummary();
}

document.getElementById('custTarget').addEventListener('input', updateSummary);

function updateSummary() {
  const targetVal = document.getElementById('custTarget').value.trim();
  const isPhys = selectedProduct && Number(selectedProduct.is_physical) === 1;

  document.getElementById('physicalAddressBox').style.display = isPhys ? 'block' : 'none';
  document.getElementById('sumType').innerText = isPhys ? 'Produk Fisik (Kirim)' : 'Produk Digital';
  document.getElementById('sumProd').innerText = selectedProduct ? selectedProduct.name : '-';
  document.getElementById('sumTarget').innerText = targetVal || '-';
  document.getElementById('sumPay').innerText = PAYMENT_LABELS[selectedPayment] || selectedPayment;

  if (selectedProduct) {
    document.getElementById('sumTotal').innerText = selectedPayment === 'PAYPAL_USD'
      ? `$${Number(selectedProduct.price_usd).toFixed(2)} USD`
      : `Rp ${Number(selectedProduct.price_idr).toLocaleString('id-ID')}`;
  }
}

function submitOrder() {
  const target = document.getElementById('custTarget').value.trim();
  const address = document.getElementById('shippingAddress').value.trim();
  const isPhys = selectedProduct && Number(selectedProduct.is_physical) === 1;

  if (!target) {
    showAlert(isPhys ? 'Harap masukkan Nama / No. HP Penerima.' : 'Harap masukkan Nomor HP / ID Tujuan terlebih dahulu.');
    document.getElementById('custTarget').focus();
    return;
  }
  if (isPhys && !address) {
    showAlert('Produk fisik wajib menyertakan alamat lengkap pengiriman.');
    document.getElementById('shippingAddress').focus();
    return;
  }
  if (!selectedProduct) {
    showAlert('Silakan pilih produk terlebih dahulu.');
    return;
  }

  const params = new URLSearchParams({
    code: selectedProduct.code,
    target: target,
    address: address,
    payment: selectedPayment
  });
  window.location.href = 'checkout/process.php?' + params.toString();
}

renderProducts();
updateSummary();
