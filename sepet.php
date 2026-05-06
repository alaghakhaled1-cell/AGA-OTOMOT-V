<?php
$pageTitle = 'Sepetim';
require_once 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1>🛒 Sepetim</h1>
        <p>Sepetinizdeki ürünleri inceleyin ve siparişinizi tamamlayın</p>
    </div>

    <div class="cart-page">
        <!-- Boş Sepet -->
        <div class="cart-empty" id="cartEmpty" style="display:none;">
            <div class="empty-icon">🛒</div>
            <h2>Sepetiniz Boş</h2>
            <p>Henüz sepetinize ürün eklemediniz.</p>
            <a href="urunler.php" class="btn btn-primary">🛍️ Ürünleri İncele</a>
        </div>

        <!-- Dolu Sepet -->
        <div class="cart-layout" id="cartLayout" style="display:none;">
            <div class="cart-items" id="cartItems"></div>

            <div class="cart-summary">
                <h2>Sipariş Özeti</h2>
                <div class="cart-summary-row">
                    <span>Ürün Sayısı</span>
                    <span id="summaryCount">0</span>
                </div>
                <div class="cart-summary-row">
                    <span>Ara Toplam</span>
                    <span id="summarySubtotal">0 ₺</span>
                </div>
                <div class="cart-summary-row">
                    <span>Kargo</span>
                    <span style="color:var(--success);">Ücretsiz</span>
                </div>
                <div class="cart-summary-row total">
                    <span>Toplam</span>
                    <span class="total-price" id="summaryTotal">0 ₺</span>
                </div>

                <div class="checkout-form" id="checkoutForm">
                    <h3>Teslimat Bilgileri</h3>
                    <div class="form-group">
                        <label for="custName">Ad Soyad *</label>
                        <input type="text" id="custName" required>
                    </div>
                    <div class="form-group">
                        <label for="custEmail">E-posta *</label>
                        <input type="email" id="custEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="custPhone">Telefon *</label>
                        <input type="tel" id="custPhone" required>
                    </div>
                    <div class="form-group">
                        <label for="custAddress">Adres *</label>
                        <textarea id="custAddress" rows="3" required></textarea>
                    </div>

                    <h3 style="margin-top: 24px; margin-bottom: 16px; font-size: 1.1rem; border-bottom: 1px solid var(--border); padding-bottom: 8px;">💳 Ödeme Bilgileri</h3>
                    <div class="form-group">
                        <label for="cardNumber">Kart Numarası *</label>
                        <input type="text" id="cardNumber" placeholder="0000 0000 0000 0000" maxlength="19" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label for="cardExpiry">Son Kullanma (AA/YY) *</label>
                            <input type="text" id="cardExpiry" placeholder="12/28" maxlength="5" required>
                        </div>
                        <div class="form-group">
                            <label for="cardCvv">CVV *</label>
                            <input type="text" id="cardCvv" placeholder="123" maxlength="3" required>
                        </div>
                    </div>

                    <button class="btn btn-primary" id="checkoutBtn" onclick="submitOrder()" style="margin-top: 16px; width: 100%;">
                        ✅ Siparişi Tamamla
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', renderCart);

function renderCart() {
    const items = Cart.getItems();
    const emptyEl = document.getElementById('cartEmpty');
    const layoutEl = document.getElementById('cartLayout');
    const container = document.getElementById('cartItems');

    if (items.length === 0) {
        emptyEl.style.display = 'block';
        layoutEl.style.display = 'none';
        return;
    }

    emptyEl.style.display = 'none';
    layoutEl.style.display = 'grid';
    container.innerHTML = '';

    items.forEach(item => {
        const el = document.createElement('div');
        el.className = 'cart-item';
        el.innerHTML = `
            <div class="cart-item-image">
                <span style="font-size:2rem;opacity:0.3;">🔧</span>
            </div>
            <div class="cart-item-info">
                <h3>${item.name}</h3>
                <span class="cart-item-brand">${item.brand}</span>
            </div>
            <div class="cart-item-qty">
                <button class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
                <span>${item.quantity}</span>
                <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
            </div>
            <div class="cart-item-price">${Cart.formatPrice(item.price * item.quantity)}</div>
            <button class="cart-item-remove" onclick="removeFromCart(${item.id})" title="Kaldır">✕</button>
        `;
        container.appendChild(el);
    });

    updateSummary();
}

function changeQty(id, delta) {
    Cart.updateQuantity(id, delta);
    renderCart();
}

function removeFromCart(id) {
    Cart.removeItem(id);
    renderCart();
}

function updateSummary() {
    document.getElementById('summaryCount').textContent = Cart.getTotalCount();
    const total = Cart.getTotalPrice();
    document.getElementById('summarySubtotal').textContent = Cart.formatPrice(total);
    document.getElementById('summaryTotal').textContent = Cart.formatPrice(total);
}

async function submitOrder() {
    const name = document.getElementById('custName').value.trim();
    const email = document.getElementById('custEmail').value.trim();
    const phone = document.getElementById('custPhone').value.trim();
    const address = document.getElementById('custAddress').value.trim();
    const cardNumber = document.getElementById('cardNumber') ? document.getElementById('cardNumber').value.trim() : '';
    const cardExpiry = document.getElementById('cardExpiry') ? document.getElementById('cardExpiry').value.trim() : '';
    const cardCvv = document.getElementById('cardCvv') ? document.getElementById('cardCvv').value.trim() : '';

    if (!name || !email || !phone || !address || !cardNumber || !cardExpiry || !cardCvv) {
        Swal.fire({
            title: 'Eksik Bilgi',
            text: 'Lütfen teslimat ve ödeme (kart) bilgilerinizi eksiksiz doldurun.',
            icon: 'warning',
            confirmButtonText: 'Tamam'
        });
        return;
    }

    const items = Cart.getItems().map(i => ({ id: i.id, quantity: i.quantity }));
    const btn = document.getElementById('checkoutBtn');
    btn.disabled = true;
    btn.textContent = '⏳ İşleniyor...';

    try {
        const res = await fetch('api/cart.php?action=checkout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                customer_name: name, customer_email: email, customer_phone: phone, address, 
                card_number: cardNumber, card_expiry: cardExpiry, card_cvv: cardCvv, items 
            })
        });
        const data = await res.json();

        if (data.success) {
            Cart.clear();
            document.getElementById('cartLayout').innerHTML = `
                <div style="text-align:center;padding:60px 20px;grid-column:1/-1;">
                    <div style="font-size:4rem;margin-bottom:20px;">🎉</div>
                    <h2>Siparişiniz Alındı!</h2>
                    <p style="color:var(--text-muted);margin:12px 0;">Sipariş No: <strong>#${data.order_id}</strong></p>
                    <p style="color:var(--text-muted);margin-bottom:24px;">Toplam: <strong>${Cart.formatPrice(data.total)}</strong></p>
                    <a href="urunler.php" class="btn btn-primary">🛍️ Alışverişe Devam</a>
                </div>`;
        } else {
            Swal.fire({
                title: 'Hata',
                text: data.error || 'Bilinmeyen hata',
                icon: 'error',
                confirmButtonText: 'Tamam'
            });
            btn.disabled = false;
            btn.textContent = '✅ Siparişi Tamamla';
        }
    } catch (err) {
        Swal.fire({
            title: 'Hata',
            text: 'Bağlantı hatası. Lütfen tekrar deneyin.',
            icon: 'error',
            confirmButtonText: 'Tamam'
        });
        btn.disabled = false;
        btn.textContent = '✅ Siparişi Tamamla';
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
