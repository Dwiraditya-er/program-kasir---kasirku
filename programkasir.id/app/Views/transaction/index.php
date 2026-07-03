<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Transaksi Kasir
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row gap-6 h-[calc(100vh-140px)]">
    
    <div class="w-full md:w-8/12 flex flex-col bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="p-5 border-b border-gray-100 bg-white z-10">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchProduct" class="block w-full pl-12 pr-4 py-3.5 bg-gray-50 border-transparent text-gray-900 placeholder-gray-400 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm font-medium" placeholder="Scan Barcode (F2) atau Cari Nama..." autofocus autocomplete="off">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-5 bg-gray-50/50 custom-scrollbar">
            
            <?php if(empty($products)): ?>
                <div id="emptyState" class="flex flex-col items-center justify-center h-full text-gray-400 opacity-60">
                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <p class="text-lg font-medium">Belum ada data produk</p>
                </div>
            <?php else: ?>
                <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach($products as $item): ?>
                        
                        <div class="product-item group relative bg-white border border-gray-200 rounded-2xl cursor-pointer transition-all duration-300 hover:shadow-lg hover:border-blue-400 hover:-translate-y-1 overflow-hidden h-full flex flex-col"
                             data-name="<?= strtolower($item['name']) ?>" 
                             data-barcode="<?= $item['barcode'] ?>">
                            
                            <div onclick="addToCart(<?= $item['id'] ?>)" class="flex-1 flex flex-col">
                                
                                <div class="relative w-full h-32 bg-gray-100 overflow-hidden">
                                    <?php 
                                        $imgUrl = $item['image'] ? base_url('uploads/products/' . $item['image']) : 'https://placehold.co/400x400/e2e8f0/94a3b8?text=' . substr($item['name'], 0, 1);
                                    ?>
                                    <img src="<?= $imgUrl ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    
                                    <div class="absolute top-2 left-2">
                                        <?php if($item['stock'] <= 5): ?>
                                            <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-sm animate-pulse">
                                                Sisa <?= $item['stock'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded-full">
                                                Stok: <?= $item['stock'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="p-3 flex flex-col flex-1">
                                    <div class="mb-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">
                                            <?= esc($item['category_name'] ?? 'UMUM') ?>
                                        </span>
                                    </div>

                                    <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 mb-1 group-hover:text-blue-600 transition">
                                        <?= $item['name'] ?>
                                    </h3>
                                    <p class="text-xs text-gray-400 font-mono mb-auto"><?= $item['barcode'] ?></p>
                                    
                                    <div class="mt-2 pt-2 border-t border-gray-100 flex justify-between items-center">
                                        <span class="font-extrabold text-gray-900 text-base">
                                            Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                        </span>
                                        <div class="bg-blue-50 text-blue-600 p-1.5 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php $itemJson = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>
                            <button onclick="showDetail(<?= $itemJson ?>)" class="absolute top-2 right-2 bg-white/90 backdrop-blur text-gray-400 hover:text-blue-600 hover:bg-white p-1.5 rounded-full shadow-sm transition z-10 border border-gray-200" title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>

                        </div>

                    <?php endforeach; ?>
                </div>
                
                <div id="searchEmptyState" class="hidden flex-col items-center justify-center h-full text-gray-400 opacity-60 mt-10">
                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <p class="text-lg font-medium">Produk tidak ditemukan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="w-full md:w-4/12 bg-white rounded-2xl shadow-xl border border-gray-200 flex flex-col h-full overflow-hidden relative">
        
        <div class="p-5 border-b border-gray-100 bg-white flex justify-between items-center z-10">
            <h2 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                Keranjang
            </h2>
            <button onclick="resetCart()" class="text-xs font-bold text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1.5 rounded-lg transition border border-transparent hover:border-red-100">
                RESET (F10)
            </button>
        </div>

        <div class="flex-1 overflow-y-auto bg-gray-50/30 custom-scrollbar relative">
            <table class="w-full text-left text-sm" id="cartTable">
                <thead class="bg-gray-50 text-gray-500 font-semibold border-b sticky top-0 z-10 shadow-sm">
                    <tr>
                        <th class="p-4 w-1/2">Item</th>
                        <th class="p-4 text-center">Qty</th>
                        <th class="p-4 text-right">Subtotal</th>
                        <th class="p-4 w-8"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    </tbody>
            </table>
        </div>

        <div class="p-6 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20">
            <div class="flex justify-between items-end mb-6">
                <span class="text-gray-500 font-medium text-sm">Total Tagihan</span>
                <span id="totalText" class="text-3xl font-extrabold text-blue-600 tracking-tight">Rp 0</span>
            </div>
            
            <div class="space-y-3">
                 <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-400 font-bold">Rp</span>
                    <input type="number" id="paymentInput" class="w-full pl-10 pr-4 py-3 border border-gray-200 bg-gray-50 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition font-bold text-gray-800 placeholder-gray-400" placeholder="Bayar (F4)">
                </div>
                
                <button onclick="processPayment()" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-green-200 transition transform active:scale-95 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    PROSES BAYAR (F9)
                </button>
            </div>
        </div>

    </div>
</div>

<div id="productModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm transform transition-all scale-95 opacity-0" id="modalContent">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-gray-800" id="detailName">Nama Produk</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div class="w-full h-48 bg-gray-100 rounded-xl overflow-hidden mb-4 border border-gray-200">
                    <img id="detailImage" src="" alt="Detail" class="w-full h-full object-contain">
                </div>

                <div class="bg-blue-50 p-4 rounded-xl flex justify-between items-center border border-blue-100">
                    <span class="text-sm text-blue-600 font-semibold">Harga Jual</span>
                    <span class="text-2xl font-bold text-blue-700" id="detailPrice">Rp 0</span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Barcode</p>
                        <p class="font-medium text-gray-800 font-mono mt-1" id="detailBarcode">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Stok Gudang</p>
                        <p class="font-medium text-gray-800 mt-1" id="detailStock">0</p>
                    </div>
                    <div class="col-span-2 border-t border-dashed pt-3 mt-1">
                        <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Kategori</p>
                        <p class="font-medium text-gray-800" id="detailCategory">-</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-400 text-xs uppercase font-bold tracking-wider">Supplier</p>
                        <p class="font-medium text-gray-800" id="detailSupplier">-</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 flex gap-3">
                <button onclick="closeModal()" class="flex-1 bg-white border border-gray-300 text-gray-700 font-bold py-2.5 px-4 rounded-xl hover:bg-gray-50 transition">Tutup</button>
                <button id="btnAddToCartModal" class="flex-1 bg-blue-600 text-white font-bold py-2.5 px-4 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    + Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() { loadCart(); });

    // --- SEARCH BAR & SCANNER ---
    const searchInput = document.getElementById('searchProduct');
    const productItems = document.querySelectorAll('.product-item');
    const searchEmptyState = document.getElementById('searchEmptyState');

    // 1. Live Filter (Manual Typing)
    searchInput.addEventListener('input', function() {
        let keyword = this.value.toLowerCase();
        let visibleCount = 0;

        productItems.forEach(function(item) {
            let name = item.getAttribute('data-name');
            let barcode = item.getAttribute('data-barcode');
            
            if (name.includes(keyword) || barcode.includes(keyword)) {
                item.style.display = "flex"; 
                visibleCount++;
            } else {
                item.style.display = "none";
            }
        });

        if(visibleCount === 0 && productItems.length > 0) {
            searchEmptyState.classList.remove('hidden');
            searchEmptyState.classList.add('flex');
        } else {
            searchEmptyState.classList.add('hidden');
            searchEmptyState.classList.remove('flex');
        }
    });

    // 2. Barcode Scanner Logic (Enter Key)
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const barcode = this.value.trim();
            if(barcode) {
                verifyAndAddToCart(barcode);
            }
        }
    });

    // Fungsi Cek Barcode ke Server
    function verifyAndAddToCart(barcode) {
        // Disable input sebentar biar gak double
        searchInput.disabled = true;

        const fd = new FormData();
        fd.append('barcode', barcode);

        fetch('<?= base_url('transaction/verify-barcode') ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            searchInput.disabled = false;
            searchInput.focus();

            if (res.status === 'success') {
                // BARANG KETEMU -> Masuk Keranjang
                addToCart(res.id);
                
                // Reset Input & Filter
                searchInput.value = '';
                productItems.forEach(item => item.style.display = "flex"); // Tampilkan semua
                searchEmptyState.classList.add('hidden');
                searchEmptyState.classList.remove('flex');

                // Opsional: Bunyi Beep jika mau
                // const audio = new Audio('https://www.soundjay.com/buttons/beep-01a.mp3'); audio.play().catch(e=>{});

            } else {
                // Tidak ketemu -> Beri notif kecil
                const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                Toast.fire({ icon: 'warning', title: 'Barcode tidak ditemukan' });
            }
        })
        .catch(err => {
            searchInput.disabled = false;
            searchInput.focus();
            console.error(err);
        });
    }

    // --- FUNGSI MODAL DETAIL ---
    function showDetail(item) {
        document.getElementById('detailName').innerText = item.name;
        document.getElementById('detailBarcode').innerText = item.barcode;
        document.getElementById('detailPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(item.price);
        document.getElementById('detailStock').innerText = item.stock;
        document.getElementById('detailCategory').innerText = item.category_name ? item.category_name : '-';
        document.getElementById('detailSupplier').innerText = item.supplier_name ? item.supplier_name : '-';

        const imgUrl = item.image ? '<?= base_url('uploads/products/') ?>' + item.image : 'https://placehold.co/400x400/e2e8f0/94a3b8?text=' + item.name.charAt(0);
        document.getElementById('detailImage').src = imgUrl;

        const btnAdd = document.getElementById('btnAddToCartModal');
        btnAdd.onclick = function() { addToCart(item.id); closeModal(); };

        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        setTimeout(() => { content.classList.remove('scale-95', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        content.classList.remove('scale-100', 'opacity-100'); content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }

    // --- FUNGSI CART ---
    function addToCart(id) {
        fetch('<?= base_url('transaction/add/') ?>' + id)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    loadCart();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, timer: 1500, showConfirmButton: false });
                }
            });
    }

    function loadCart() {
        fetch('<?= base_url('transaction/load') ?>').then(r => r.json()).then(d => {
            let html = '';
            const cartTable = document.querySelector('#cartTable tbody');
            if (d.cart.length === 0) {
                html = `<tr><td colspan="4" class="text-center py-20 text-gray-300 italic flex flex-col items-center"><svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>Keranjang kosong</td></tr>`;
            } else {
                d.cart.forEach(item => {
                    html += `
                        <tr class="border-b border-gray-50 last:border-0 hover:bg-blue-50/30 transition">
                            <td class="p-4 font-medium text-gray-800">
                                <div class="line-clamp-1">${item.name}</div>
                                <div class="text-xs text-gray-400 font-mono">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2 bg-gray-100 rounded-lg p-1 w-fit mx-auto">
                                    <button onclick="updateQty('${item.rowid}', ${item.qty - 1})" 
                                            class="w-6 h-6 rounded bg-white text-gray-600 hover:bg-red-50 hover:text-red-600 shadow-sm flex items-center justify-center transition disabled:opacity-50"
                                            ${item.qty <= 1 ? 'disabled' : ''}>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    
                                    <span class="font-bold text-sm text-gray-700 w-6">${item.qty}</span>
                                    
                                    <button onclick="updateQty('${item.rowid}', ${parseInt(item.qty) + 1})" 
                                            class="w-6 h-6 rounded bg-white text-gray-600 hover:bg-blue-50 hover:text-blue-600 shadow-sm flex items-center justify-center transition">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </td>
                            <td class="p-4 text-right font-bold text-blue-600">
                                ${new Intl.NumberFormat('id-ID').format(item.subtotal)}
                            </td>
                            <td class="p-4 text-center">
                                <button onclick="removeItem('${item.rowid}')" class="text-gray-400 hover:text-red-500 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                            </td>
                        </tr>`;
                });
            }
            cartTable.innerHTML = html;
            document.getElementById('totalText').innerText = 'Rp ' + d.total_rp;
        });
    }

    // Fungsi baru untuk update quantity via tombol +/-
    function updateQty(rowId, newQty) {
        if(newQty < 1) return; // Prevent 0 or negative qty

        const fd = new FormData();
        fd.append('rowid', rowId);
        fd.append('qty', newQty);

        // Pastikan route 'transaction/update-cart' sudah ada di Routes.php
        fetch('<?= base_url('transaction/update-cart') ?>', { 
            method: 'POST', 
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if(data.status === 'success') {
                loadCart(); 
            }
        })
        .catch(err => console.error(err));
    }

    function removeItem(rowId) {
        fetch('<?= base_url('transaction/remove/') ?>' + rowId).then(r => r.json()).then(d => {
            loadCart();
        });
    }

    function resetCart() {
        const currentTotal = document.getElementById('totalText').innerText;
        if(currentTotal === 'Rp 0') return;
        
        Swal.fire({
            title: 'Hapus Semua?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya', cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= base_url('transaction/clear') ?>').then(() => {
                    loadCart();
                    document.getElementById('paymentInput').value = '';
                });
            }
        });
    }

    function processPayment() {
        const pay = document.getElementById('paymentInput').value;
        if(pay === "") { Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Masukkan uang pembayaran!' }); return; }
        
        const fd = new FormData();
        fd.append('payment', pay);

        fetch('<?= base_url('transaction/checkout') ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
            if (d.status === 'success') {
                Swal.fire({
                    title: 'Berhasil!',
                    html: `<div class="text-center">
                            <p class="text-sm text-gray-500 mb-2">Kembalian</p>
                            <h2 class="text-4xl font-bold text-green-600">Rp ${d.kembalian}</h2>
                            <p class="text-xs text-gray-400 mt-4 font-mono">${d.invoice_no}</p>
                           </div>`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: '🖨 Cetak Struk',
                    confirmButtonColor: '#2563EB',
                    cancelButtonText: 'Tutup'
                }).then((r) => {
                    if (r.isConfirmed) {
                        const url = '<?= base_url('transaction/print/') ?>' + d.invoice_no;
                        window.open(url, '_blank', 'width=400,height=600');
                    }
                    window.location.reload();
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: d.message });
            }
        });
    }

    // --- HOTKEYS ---
    document.addEventListener('keydown', function(event) {
        if (event.key === 'F2') { event.preventDefault(); document.getElementById('searchProduct').focus(); }
        if (event.key === 'F4') { event.preventDefault(); document.getElementById('paymentInput').focus(); }
        if (event.key === 'F9') { event.preventDefault(); processPayment(); }
        if (event.key === 'F10') { event.preventDefault(); resetCart(); }
        if (event.key === 'Enter' && document.activeElement.id === 'paymentInput') {
            event.preventDefault(); processPayment();
        }
    });
</script>

<?= $this->endSection() ?>