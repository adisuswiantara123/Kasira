@extends('layouts.app')
@section('title', 'Kasir POS')
@section('page-title', 'Terminal Kasir')

@section('content')
<div x-data="posApp" x-cloak style="display:flex;flex-direction:column;height:calc(100vh - 130px);gap:0;">

    <!-- Category Tabs -->
    <div style="display:flex;align-items:center;gap:8px;overflow-x:auto;padding-bottom:14px;flex-shrink:0;" class="custom-scrollbar">
        <button @click="activeCategory=''"
            :class="activeCategory==='' ? 'active' : 'inactive'"
            class="pos-cat-tab">
            Semua
        </button>
        @foreach($products->pluck('category')->unique('id') as $cat)
        <button @click="activeCategory='{{ $cat->id }}'"
            :class="activeCategory==='{{ $cat->id }}' ? 'active' : 'inactive'"
            class="pos-cat-tab">
            {{ $cat->name }}
        </button>
        @endforeach
    </div>

    <!-- Main Grid: Products | Cart -->
    <div style="display:grid;grid-template-columns:1fr 356px;gap:18px;flex:1;min-height:0;">

        <!-- LEFT: Products -->
        <div style="display:flex;flex-direction:column;gap:10px;min-height:0;">

            <!-- Search -->
            <div class="pos-search-wrap" style="flex-shrink:0;">
                <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:12px;pointer-events:none;z-index:1;"></i>
                <input type="text" x-model="search" placeholder="Cari produk..." class="pos-search-input">
            </div>

            <!-- Products Grid -->
            <div style="flex:1;overflow-y:auto;overflow-x:hidden;padding-bottom:12px;" class="custom-scrollbar">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(148px,1fr));gap:12px;">
                    <template x-for="p in filteredProducts" :key="p.id">
                        <div class="pos-product-card" :class="p.stock===0 ? 'out-of-stock' : ''" @click="addToCart(p)">
                            <!-- Stock badge top-right -->
                            <div style="position:absolute;top:10px;right:10px;padding:2px 8px;border-radius:20px;font-size:9px;font-weight:800;font-family:Inter,sans-serif;letter-spacing:0.04em;z-index:1;pointer-events:none;"
                                :style="p.stock<=5 ? 'background:#fef2f2;color:#ef4444;' : p.stock<=15 ? 'background:#fffbeb;color:#d97706;' : 'background:#ecfdf5;color:#059669;'"
                                x-text="p.stock + ' stk'">
                            </div>
                            <!-- Thumbnail -->
                            <div class="pos-product-thumb">
                                <template x-if="p.image">
                                    <img :src="'/storage/'+p.image" :alt="p.name" style="width:100%;height:100%;object-fit:cover;">
                                </template>
                                <template x-if="!p.image">
                                    <i class="fas fa-box-open" style="font-size:26px;color:#a5b4fc;pointer-events:none;"></i>
                                </template>
                            </div>
                            <!-- Category label -->
                            <div class="pos-product-category" x-text="p.category ? p.category.name : ''"></div>
                            <!-- Name -->
                            <div class="pos-product-name" x-text="p.name"></div>
                            <!-- Price row -->
                            <div style="display:flex;align-items:center;justify-content:space-between;">
                                <span class="pos-product-price" x-text="'Rp'+formatNum(p.price)"></span>
                                <div class="pos-add-btn">
                                    <i class="fas fa-plus" style="font-size:10px;"></i>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="filteredProducts.length===0">
                        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#94a3b8;">
                            <i class="fas fa-search" style="font-size:32px;opacity:0.2;display:block;margin-bottom:10px;"></i>
                            <p style="font-size:13px;font-weight:600;font-family:Inter,sans-serif;">Produk tidak ditemukan</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- RIGHT: Cart -->
        <div style="min-height:0;">
            <div class="pos-cart-panel">
                <!-- Header -->
                <div class="pos-cart-hd">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;background:#4f46e5;border-radius:11px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <div style="font-size:13px;font-weight:800;color:#0f172a;line-height:1;font-family:Inter,sans-serif;" class="dark:!text-white">Pesanan</div>
                            <div style="font-size:10px;font-weight:600;color:#94a3b8;margin-top:2px;font-family:Inter,sans-serif;text-transform:uppercase;letter-spacing:0.06em;">
                                <span x-text="cart.length"></span> item
                            </div>
                        </div>
                    </div>
                    <button x-show="cart.length>0" @click="clearCart()"
                        style="padding:6px 10px;background:#fef2f2;border:none;border-radius:8px;color:#ef4444;font-size:11px;font-weight:700;cursor:pointer;font-family:Inter,sans-serif;">
                        <i class="fas fa-trash" style="margin-right:4px;"></i>Hapus
                    </button>
                </div>

                <!-- Items -->
                <div style="flex:1;overflow-y:auto;padding:10px;" class="custom-scrollbar">
                    <template x-if="cart.length===0">
                        <div style="height:120px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;">
                            <i class="fas fa-shopping-cart" style="font-size:28px;color:#cbd5e1;opacity:0.5;"></i>
                            <p style="font-size:12px;font-weight:600;color:#94a3b8;font-family:Inter,sans-serif;font-style:italic;">Keranjang kosong</p>
                        </div>
                    </template>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <template x-for="(item,idx) in cart" :key="item.id">
                            <div class="pos-cart-item-row">
                                <div style="flex:1;min-width:0;">
                                    <div class="pos-cart-item-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" x-text="item.name"></div>
                                    <div class="pos-cart-item-price" x-text="'Rp'+formatNum(item.price)"></div>
                                </div>
                                <div class="pos-qty-ctrl">
                                    <button class="pos-qty-btn" @click="decreaseQty(idx)"><i class="fas fa-minus" style="font-size:7px;"></i></button>
                                    <span class="pos-qty-num" x-text="item.qty"></span>
                                    <button class="pos-qty-btn" @click="increaseQty(idx)"><i class="fas fa-plus" style="font-size:7px;"></i></button>
                                </div>
                                <div style="min-width:56px;text-align:right;">
                                    <span class="pos-cart-item-total" x-text="'Rp'+formatNum(item.price*item.qty)"></span>
                                </div>
                                <button @click="removeItem(idx)"
                                    style="background:transparent;border:none;cursor:pointer;color:#cbd5e1;font-size:13px;padding:2px;"
                                    @mouseenter="$el.style.color='#ef4444'" @mouseleave="$el.style.color='#cbd5e1'">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Footer -->
                <div class="pos-cart-ft">
                    <!-- Totals -->
                    <div style="display:flex;flex-direction:column;gap:5px;margin-bottom:14px;">
                        <div style="display:flex;justify-content:space-between;">
                            <span class="pos-total-label">Subtotal</span>
                            <span class="pos-total-val" x-text="'Rp'+formatNum(subtotal)"></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span class="pos-total-label">Pajak (11%)</span>
                            <span class="pos-total-val" x-text="'Rp'+formatNum(tax)"></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:8px;border-top:1.5px dashed #e2e8f0;margin-top:3px;">
                            <span style="font-size:12px;font-weight:800;color:#0f172a;text-transform:uppercase;font-family:Inter,sans-serif;" class="dark:!text-white">Total</span>
                            <span style="font-size:22px;font-weight:900;color:#4f46e5;font-family:Inter,sans-serif;" x-text="'Rp'+formatNum(total)"></span>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px;">
                        <button @click="payMethod='cash'"
                            :style="payMethod==='cash' ? 'border-color:#4f46e5;background:#eef2ff;color:#4f46e5;' : ''"
                            style="padding:9px 4px;border-radius:10px;border:1.5px solid #e2e8f0;background:#fff;color:#94a3b8;display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer;outline:none;transition:all 0.2s;font-family:Inter,sans-serif;">
                            <i class="fas fa-money-bill-wave" style="font-size:14px;"></i>
                            <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;">Tunai</span>
                        </button>
                        <button @click="payMethod='card'"
                            :style="payMethod==='card' ? 'border-color:#4f46e5;background:#eef2ff;color:#4f46e5;' : ''"
                            style="padding:9px 4px;border-radius:10px;border:1.5px solid #e2e8f0;background:#fff;color:#94a3b8;display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer;outline:none;transition:all 0.2s;font-family:Inter,sans-serif;">
                            <i class="fas fa-credit-card" style="font-size:14px;"></i>
                            <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;">Kartu</span>
                        </button>
                        <button @click="payMethod='qris'"
                            :style="payMethod==='qris' ? 'border-color:#4f46e5;background:#eef2ff;color:#4f46e5;' : ''"
                            style="padding:9px 4px;border-radius:10px;border:1.5px solid #e2e8f0;background:#fff;color:#94a3b8;display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer;outline:none;transition:all 0.2s;font-family:Inter,sans-serif;">
                            <i class="fas fa-qrcode" style="font-size:14px;"></i>
                            <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;">QRIS</span>
                        </button>
                    </div>

                    <!-- Cash input -->
                    <template x-if="payMethod==='cash'">
                        <div style="margin-bottom:12px;">
                            <div style="position:relative;margin-bottom:8px;">
                                <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:11px;font-weight:700;color:#94a3b8;font-family:Inter,sans-serif;">Rp</span>
                                <input type="number" x-model.number="paidAmount" placeholder="0" class="pos-cash-input">
                            </div>
                            <div x-show="paidAmount>=total && total>0"
                                style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;background:#ecfdf5;border:1px solid #d1fae5;border-radius:10px;">
                                <span style="font-size:11px;font-weight:700;color:#059669;font-family:Inter,sans-serif;">💰 Kembalian</span>
                                <span style="font-size:14px;font-weight:900;color:#059669;font-family:Inter,sans-serif;" x-text="'Rp'+formatNum(change)"></span>
                            </div>
                        </div>
                    </template>

                    <!-- Process Button -->
                    <button @click="processPayment()" :disabled="processing||cart.length===0"
                        style="width:100%;padding:14px;border-radius:12px;border:none;background:#4f46e5;color:#fff;font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;cursor:pointer;font-family:Inter,sans-serif;box-shadow:0 6px 20px rgba(79,70,229,0.28);transition:all 0.2s;"
                        :style="(processing||cart.length===0)?'opacity:0.45;cursor:not-allowed;box-shadow:none;':''"
                        @mouseenter="if(!processing&&cart.length>0){$el.style.background='#4338ca';$el.style.transform='scale(1.01)';}"
                        @mouseleave="$el.style.background='#4f46e5';$el.style.transform='scale(1)';">
                        <span x-show="!processing" style="display:flex;align-items:center;justify-content:center;gap:8px;">
                            <i class="fas fa-check-circle"></i> Proses Pembayaran
                        </span>
                        <span x-show="processing" style="display:flex;align-items:center;justify-content:center;gap:8px;">
                            <i class="fas fa-spinner fa-spin"></i> Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SUCCESS MODAL -->
    <div style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,0.75);backdrop-filter:blur(6px);"
        x-show="showSuccessModal"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        x-cloak>
        <div style="background:#fff;border-radius:24px;max-width:360px;width:100%;padding:32px;box-shadow:0 32px 64px rgba(0,0,0,0.25);text-align:center;position:relative;overflow:hidden;"
            x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div style="width:72px;height:72px;background:#ecfdf5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:28px;color:#059669;">
                <i class="fas fa-check"></i>
            </div>
            <h2 style="font-size:20px;font-weight:900;color:#0f172a;margin-bottom:4px;font-family:Inter,sans-serif;">Transaksi Berhasil!</h2>
            <p style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:20px;font-family:Inter,sans-serif;" x-text="successInvoice"></p>
            <div style="background:#f8fafc;border-radius:12px;padding:14px;margin-bottom:22px;">
                <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:600;color:#64748b;font-family:Inter,sans-serif;margin-bottom:6px;">
                    <span>Total</span>
                    <span style="color:#0f172a;font-weight:800;" x-text="'Rp'+formatNum(successTotal)"></span>
                </div>
                <template x-if="successChange>0">
                    <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;color:#059669;font-family:Inter,sans-serif;padding-top:8px;border-top:1px solid #e2e8f0;">
                        <span>Kembalian</span>
                        <span x-text="'Rp'+formatNum(successChange)"></span>
                    </div>
                </template>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <a :href="'/transactions/'+successId+'/receipt'" target="_blank"
                    style="display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;border-radius:12px;border:1.5px solid #e2e8f0;color:#475569;font-size:13px;font-weight:700;text-decoration:none;font-family:Inter,sans-serif;transition:background 0.2s;"
                    @mouseenter="$el.style.background='#f8fafc'" @mouseleave="$el.style.background='transparent'">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
                <button @click="resetPOS()"
                    style="padding:14px;border-radius:12px;border:none;background:#4f46e5;color:#fff;font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;cursor:pointer;font-family:Inter,sans-serif;box-shadow:0 6px 20px rgba(79,70,229,0.3);"
                    @mouseenter="$el.style.background='#4338ca'" @mouseleave="$el.style.background='#4f46e5'">
                    <i class="fas fa-plus" style="margin-right:6px;"></i> Transaksi Baru
                </button>
            </div>
            <div style="position:absolute;top:-30px;right:-30px;width:100px;height:100px;background:rgba(79,70,229,0.06);border-radius:50%;pointer-events:none;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('posApp', () => ({
        allProducts: @json($products),
        search: '',
        activeCategory: '',
        cart: [],
        payMethod: 'cash',
        paidAmount: 0,
        processing: false,
        showSuccessModal: false,
        successInvoice: '',
        successId: null,
        successTotal: 0,
        successChange: 0,

        get filteredProducts() {
            return this.allProducts.filter(p => {
                const matchSearch = !this.search || p.name.toLowerCase().includes(this.search.toLowerCase());
                const matchCat = this.activeCategory==='' || String(p.category_id)===String(this.activeCategory);
                return matchSearch && matchCat;
            });
        },
        get subtotal() { return this.cart.reduce((s,i)=>s+i.price*i.qty,0); },
        get tax()      { return Math.round(this.subtotal*0.11); },
        get total()    { return this.subtotal+this.tax; },
        get change()   { return Math.max(0, this.paidAmount-this.total); },
        formatNum(n)   { return parseInt(n||0).toLocaleString('id-ID'); },

        addToCart(p) {
            if (p.stock===0) return;
            const idx = this.cart.findIndex(i=>i.id===p.id);
            if (idx>=0) { if(this.cart[idx].qty<p.stock) this.cart[idx].qty++; }
            else { this.cart.push({id:p.id, name:p.name, price:p.price, qty:1, maxStock:p.stock}); }
        },
        increaseQty(idx) { if(this.cart[idx].qty<this.cart[idx].maxStock) this.cart[idx].qty++; },
        decreaseQty(idx) { if(this.cart[idx].qty>1) this.cart[idx].qty--; else this.removeItem(idx); },
        removeItem(idx)  { this.cart.splice(idx,1); },
        clearCart()      { this.cart=[]; this.paidAmount=0; },

        async processPayment() {
            if (!this.cart.length) return;
            if (this.payMethod==='cash' && (this.paidAmount||0)<this.total) { alert('Jumlah bayar kurang!'); return; }
            this.processing = true;
            try {
                const t=this.total, c=this.change;
                const res = await fetch('/transactions', {
                    method:'POST',
                    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
                    body: JSON.stringify({items:this.cart.map(i=>({id:i.id,qty:i.qty})), paid_amount:this.payMethod==='cash'?this.paidAmount:this.total, payment_method:this.payMethod})
                });
                const data = await res.json();
                if (data.success) {
                    this.successInvoice=data.invoice; this.successId=data.transaction_id;
                    this.successTotal=t; this.successChange=c;
                    this.cart.forEach(item=>{ const pr=this.allProducts.find(p=>p.id===item.id); if(pr) pr.stock-=item.qty; });
                    this.cart=[]; this.showSuccessModal=true;
                } else { alert(data.message||'Terjadi kesalahan.'); }
            } catch(e) { console.error(e); alert('Gagal terhubung ke server.'); }
            this.processing=false;
        },
        resetPOS() { this.showSuccessModal=false; this.paidAmount=0; this.successId=null; }
    }));
});
</script>
@endpush
