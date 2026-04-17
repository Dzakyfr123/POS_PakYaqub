@extends('layouts.app')
@section('title', 'Kasir')
@section('content')

<div class="pos-layout">
    <!-- Daftar Produk -->
    <div>
        <h2 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            Pilih Produk
        </h2>
        <div class="product-grid">
            @foreach($products as $product)
            <button class="product-card" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="product-stock">Stok: {{ $product->stock }}</div>
            </button>
            @endforeach
        </div>
    </div>

    <!-- Keranjang -->
    <div class="card-premium cart-panel">
        <h2 style="margin-bottom: 1rem; border-bottom: 2px dashed var(--border); padding-bottom: 1rem; display: flex; align-items: center; justify-content: space-between;">
            <span>Keranjang</span>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
        </h2>
        
        <div id="cart-items" class="cart-items">
            <p id="cart-empty" style="color: var(--text-muted); text-align: center; margin-top: 2rem;">Belum ada item dipilih.</p>
        </div>

        <div class="cart-summary">
            <div class="summary-row">
                <span>Total:</span>
                <span id="cart-total" class="summary-total">Rp 0</span>
            </div>
            
            <form id="checkout-form" action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="cart" id="cart-data">
                
                <div class="form-group">
                    <label class="form-label">Uang Bayar (Rp)</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); font-weight: bold; color: var(--text-muted);">Rp</span>
                        <input type="number" name="paid_amount" id="paid-amount" min="0" oninput="calcChange()" class="form-control" style="padding-left: 2.5rem; font-size: 1.125rem; font-weight: 600;">
                    </div>
                </div>
                
                <div class="summary-row" style="font-size: 1rem; margin-bottom: 1.5rem; border-top: 1px solid var(--border); padding-top: 1rem;">
                    <span>Kembalian:</span>
                    <span id="change-amount" style="font-weight: 700; color: var(--text-muted);">Rp 0</span>
                </div>
                
                <button type="button" onclick="processCheckout()" class="btn btn-success" style="padding: 1rem; font-size: 1.125rem;">
                    Proses Pembayaran
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];

function formatRp(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

function addToCart(id, name, price, stock) {
    const existing = cart.find(i => i.product_id === id);
    if (existing) {
        if (existing.quantity >= stock) { alert('Stok maksimal tercapai!'); return; }
        existing.quantity++;
    } else {
        cart.push({ product_id: id, name, price, quantity: 1, stock });
    }
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(i => i.product_id !== id);
    renderCart();
}

function changeQty(id, delta) {
    const item = cart.find(i => i.product_id === id);
    if (!item) return;
    item.quantity += delta;
    if (item.quantity <= 0) { removeFromCart(id); return; }
    if (item.quantity > item.stock) { item.quantity = item.stock; }
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cart-items');
    if (cart.length === 0) {
        container.innerHTML = '<p id="cart-empty" style="color: var(--text-muted); text-align: center; margin-top: 2rem;">Belum ada item dipilih.</p>';
        document.getElementById('cart-total').textContent = 'Rp 0';
        calcChange();
        return;
    }
    
    let html = '';
    let total = 0;
    
    cart.forEach(item => {
        const sub = item.price * item.quantity;
        total += sub;
        html += `
        <div class="cart-item">
            <div class="cart-item-info">
                <h4>${item.name}</h4>
                <div class="cart-item-price">${formatRp(item.price)}</div>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div class="qty-controls">
                    <button onclick="changeQty(${item.product_id}, -1)" class="qty-btn" type="button">-</button>
                    <span class="qty-display">${item.quantity}</span>
                    <button onclick="changeQty(${item.product_id}, 1)" class="qty-btn" type="button">+</button>
                </div>
                <button onclick="removeFromCart(${item.product_id})" type="button" style="background: none; border: none; color: var(--danger); cursor: pointer; padding: 0.25rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
            </div>
        </div>`;
    });
    
    container.innerHTML = html;
    document.getElementById('cart-total').textContent = formatRp(total);
    calcChange();
}

function calcChange() {
    const total = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    const paid = parseInt(document.getElementById('paid-amount').value) || 0;
    const change = paid - total;
    
    const changeEl = document.getElementById('change-amount');
    changeEl.textContent = formatRp(Math.max(0, change));
    
    if (paid >= total && total > 0) {
        changeEl.style.color = 'var(--secondary)';
    } else {
        changeEl.style.color = 'var(--danger)';
    }
}

function processCheckout() {
    if (cart.length === 0) { 
        alert('Keranjang masih kosong!'); 
        return; 
    }
    
    const total = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    const paid = parseInt(document.getElementById('paid-amount').value) || 0;
    
    if (paid < total) {
        alert('Uang bayar tidak cukup!');
        return;
    }
    
    const cartData = cart.map(i => ({
        product_id: i.product_id,
        price: i.price,
        quantity: i.quantity
    }));
    
    document.getElementById('cart-data').value = JSON.stringify(cartData);
    document.getElementById('checkout-form').submit();
}
</script>
@endsection