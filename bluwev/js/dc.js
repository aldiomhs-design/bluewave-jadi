        const sample = [
    [18, '18 + 1 Delta Coins', 4757],
    [30, '30 + 2 Delta Coins', 7135],
    [60, '60 + 3 Delta Coins', 14005],
    [300, '300 + 36 Delta Coins', 69760],
    [420, '420 + 62 Delta Coins', 95920],
    [680, '680 + 105 Delta Coins', 134498],
    [1280, '1280 + 264 Delta Coins', 268734],
    [1680, '1680 + 385 Delta Coins', 335852],
    [3280, '3280 + 834 Delta Coins', 671438]
        ];

        let selectedProduct = null;
        let selectedPayment = null;

        const productsEl = document.getElementById('products');

        function render() {
            productsEl.innerHTML = '';
            sample.forEach((p) => {
                const box = document.createElement('div');
                box.className = 'product';
                box.innerHTML = `\n          <div class="product-name">${p[1]}</div>\n          <div class="product-price">Rp ${numberWithCommas(p[2])}</div>\n        `;
                box.onclick = () => {
                    document.querySelectorAll('.product').forEach(x => x.classList.remove('selected'));
                    box.classList.add('selected');
                    selectedProduct = p;
                    document.getElementById('selectedProductName').value = p[1];
                    document.getElementById('selectedProductPrice').value = p[2];
                    updateTotal();
                };
                productsEl.appendChild(box);
            });
        }
        render();

        function numberWithCommas(x) { return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); }
        function updateTotal() { document.getElementById('totalRp').textContent = selectedProduct ? "Rp " + numberWithCommas(selectedProduct[2]) : "Rp 0"; }
        function clearPaymentSelection() { document.querySelectorAll('.payment-item').forEach(i => i.classList.remove('selected')); }
        function selectPayment(name, element) { clearPaymentSelection(); element.classList.add('selected'); selectedPayment = name; document.getElementById('selectedPayment').value = name; }
        function toggleWalletList() { const list = document.getElementById('walletList'); list.style.display = list.style.display === 'none' ? 'block' : 'none'; }

        function submitOrder() {
            // set pesan flag then submit
            document.getElementById('pesanInput').value = '1';
            document.getElementById('orderForm').submit();
        }

        document.getElementById('buyNow').onclick = () => {
            const uid = document.getElementById('userId').value.trim();
            const sid = document.getElementById('serverId').value.trim();

            if (!uid) return alert('Masukkan UserID dahulu');
            if (!sid) return alert('Masukkan Server ID dahulu');
            if (!selectedProduct) return alert('Pilih produk terlebih dahulu');
            if (!selectedPayment) return alert('Pilih metode pembayaran');

            submitOrder();
        };