<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>BDS Computer | Future PC Store</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #1e1b4b, #020617);
            color: #f8fafc;
            min-height: 100vh;
        }

        .glass-nav {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .product-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: #6366f1;
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .neon-glow {
            text-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
        }

        .product-item {
            transition: all 0.3s ease-in-out;
        }

        /* Pagination Container */
        .pagination { 
            display: flex; 
            gap: 0.5rem; 
            list-style: none; 
            padding: 0;
        }
        
        /* Tombol Angka */
        .pagination li a, .pagination li span { 
            display: block;
            background: rgba(255, 255, 255, 0.03); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            padding: 0.75rem 1.25rem; 
            font-size: 0.85rem; 
            font-weight: 700; 
            color: #94a3b8; 
            border-radius: 1rem; 
            transition: all 0.3s ease; 
            text-decoration: none;
        }
        
        /* Efek Hover */
        .pagination li a:hover { 
            background: rgba(99, 102, 241, 0.15); 
            color: #818cf8; 
            border-color: rgba(99, 102, 241, 0.4); 
        }
        
        /* Halaman Aktif */
        .pagination li.active span { 
            background: #4f46e5; 
            color: #fff; 
            border-color: #4f46e5; 
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3); 
        }
        
        /* Jika tombol disabled (seperti prev/next di halaman pertama) */
        .pagination li.disabled span { 
            opacity: 0.3; 
            cursor: not-allowed; 
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #312e81; border-radius: 10px; }
    </style>
</head>
<body class="overflow-x-hidden">

    <?php include 'template_user/navbar.php'; ?>
    
    <?php include 'template_user/header.php'; ?>

    <?php include 'template_user/category.php'; ?>

    <div class="max-w-7xl mx-auto px-8 mb-8">
        <div class="relative">
            <input 
                type="text" 
                id="searchInput" 
                onkeyup="searchProduct()"
                placeholder="Cari produk impianmu..." 
                class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-12 pr-6 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 transition-all"
            >
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                <div id="searchLoading" class="hidden flex items-center gap-2 text-indigo-400 text-sm mt-2 px-2">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    <span>Mencari produk...</span>
                </div>
        </div>
    </div>


    <!-- Main grid layout produk -->
    <main id="shop" class="px-8 max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-32">
        <?php foreach($produk as $item) : ?>
            <div
                data-kategori="<?= $item['kategori_id'] ?>"
                class="product-item product-card p-5 rounded-[2.5rem] cursor-pointer group"
                onclick='openModal(
                    <?= json_encode($item["id"]) ?>,
                    <?= json_encode($item["nama_kategori"]) ?>,
                    <?= json_encode($item["nama_produk"]) ?>,
                    <?= json_encode("Rp " . number_format($item["harga"],0,",",".")) ?>,
                    <?= json_encode(base_url("uploads/produk/" . $item["gambar"])) ?>,
                    <?= json_encode(explode("\n", $item["spesifikasi"])) ?>
                )'>
                <div class="relative w-full aspect-square bg-slate-900 rounded-[2rem] overflow-hidden mb-6">
                    <img
                        src="<?= base_url('uploads/produk/' . $item['gambar']) ?>"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute top-4 left-4 z-10 bg-indigo-600 text-[10px] px-3 py-1 rounded-full font-bold">
                        READY STOCK
                    </div>
                </div>
                <div class="px-2">
                    <p class="text-indigo-400 text-[10px] font-black uppercase tracking-widest mb-1">
                        <?= esc($item['nama_kategori']) ?>
                    </p>
                    <h3 class="font-bold text-xl leading-tight mb-4">
                        <?= esc($item['nama_produk']) ?>
                    </h3>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-extrabold text-white">
                            Rp <?= number_format($item['harga'],0,",",".") ?>
                        </span>
                        <div class="w-10 h-10 bg-white text-black rounded-xl flex items-center justify-center group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
    <div class="flex justify-center pb-32">
        <?= $pager_shop->links('shop', 'default_full') ?>
    </div>
    
    <!-- Modal Detail Produk -->
    <div id="productModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-xl" onclick="closeModal()"></div>
        <div class="relative bg-[#0b1120] border border-white/10 w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-[3rem] shadow-2xl flex flex-col md:flex-row animate-in fade-in zoom-in duration-300">
            <button onclick="closeModal()" class="absolute top-6 right-6 z-10 w-12 h-12 bg-white/5 hover:bg-red-500/20 hover:text-red-500 rounded-2xl transition-all flex items-center justify-center">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <div class="w-full md:w-1/2 p-10 flex items-center justify-center bg-gradient-to-b from-slate-900 to-transparent">
                <img id="modalImg" src="" alt="Product" class="w-full h-auto object-contain drop-shadow-[0_20px_50px_rgba(99,102,241,0.3)]">
            </div>
            <div class="w-full md:w-1/2 p-10 md:p-14 flex flex-col">
                <input type="hidden" id="modalProdukId">
                <p id="modalBrand" class="text-indigo-400 font-black tracking-[0.2em] uppercase text-[10px] mb-3"></p>
                <h2 id="modalTitle" class="text-4xl font-extrabold mb-6 leading-tight tracking-tighter"></h2>
                <div class="flex items-center gap-4 mb-10">
                    <span id="modalPrice" class="text-3xl font-bold text-white tracking-tight"></span>
                    <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 text-[10px] font-bold rounded-lg border border-indigo-500/20">ORIGINAL PRODUCT</span>
                </div>
                <div class="mb-10">
                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-5 tracking-widest">Technical Specifications</h4>
                    <ul id="modalSpecs" class="space-y-4 text-gray-300 text-sm font-medium"></ul>
                </div>
                <div class="mt-auto">
                    <button
                        id="add-cart-btn"
                        onclick="addToCart(this)"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 py-5 rounded-2xl font-extrabold text-white transition-all shadow-xl shadow-indigo-600/20 flex items-center justify-center gap-4 group active:scale-[0.98]">

                        <i class="fa-solid fa-cart-plus group-hover:rotate-12 transition-transform"></i>

                        <span id="add-cart-text">
                            Tambah ke Keranjang
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('productModal');
        // Menyimpan status login user dari session PHP ke variabel JavaScript
        const isLoggedIn = <?= session()->get('logged_in') ? 'true' : 'false' ?>;
        const loginUrl = "<?= base_url('login') ?>";

        function openModal(id, brand, title, price, img, specs) {
            document.getElementById('modalProdukId').value = id;
            document.getElementById('modalBrand').innerText = brand;
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalPrice').innerText = price;
            document.getElementById('modalImg').src = img;
            
            const specList = document.getElementById('modalSpecs');
            specList.innerHTML = '';
            specs.forEach(spec => {
                if (spec.trim() !== "") {
                    const li = document.createElement('li');
                    li.className = 'flex items-center gap-4 border-b border-white/5 pb-2';
                    li.innerHTML = `<i class="fa-solid fa-circle-check text-indigo-500 text-[10px]"></i> <span>${spec}</span>`;
                    specList.appendChild(li);
                }
            });

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        async function addToCart(button)
        {
            /*
            |--------------------------------------------------------------------------
            | CHECK LOGIN
            |--------------------------------------------------------------------------
            */

            if (!isLoggedIn)
            {
                window.location.href = loginUrl;
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL ID PRODUK
            |--------------------------------------------------------------------------
            */

            const produkId = document.getElementById('modalProdukId').value;

            if (!produkId)
            {
                alert('Produk tidak ditemukan');
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | LOADING BUTTON
            |--------------------------------------------------------------------------
            */

            const text = document.getElementById('add-cart-text');

            button.disabled = true;

            text.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>
                Menambahkan...
            `;

            try
            {
                /*
                |--------------------------------------------------------------------------
                | REQUEST KE BACKEND
                |--------------------------------------------------------------------------
                */

                const response = await fetch("<?= base_url('cart/add') ?>", {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    body: `produk_id=${produkId}`
                });

                const result = await response.json();

                console.log(result);

                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                if (result.status)
                {
                    text.innerHTML = `
                        <i class="fa-solid fa-check"></i>
                        Berhasil Ditambahkan
                    `;

                    /*
                    |--------------------------------------------------------------------------
                    | RELOAD CART
                    |--------------------------------------------------------------------------
                    */

                    if (typeof loadCart === 'function')
                    {
                        loadCart();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CLOSE MODAL
                    |--------------------------------------------------------------------------
                    */

                    setTimeout(() => {

                        closeModal();

                        text.innerHTML = `
                            Tambah ke Keranjang
                        `;

                        button.disabled = false;

                    }, 800);
                }
                else
                {
                    alert(result.message || 'Gagal menambahkan produk');

                    text.innerHTML = 'Tambah ke Keranjang';

                    button.disabled = false;
                }

            }
            catch(error)
            {
                console.log(error);

                alert('Terjadi kesalahan server');

                text.innerHTML = 'Tambah ke Keranjang';

                button.disabled = false;
            }
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });

        function filterKategori(id, element) {
            const products = document.querySelectorAll('.product-item');
            const buttons = document.querySelectorAll('.category-btn');

            buttons.forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-white/5', 'text-gray-400');
            });

            element.classList.remove('bg-white/5', 'text-gray-400');
            element.classList.add('bg-indigo-600', 'text-white');

            products.forEach(product => {
                const kategori = product.getAttribute('data-kategori');
                product.style.transition = 'opacity 0.3s ease, transform 0.3s ease';

                if (id === 'all' || kategori == id) {
                    product.style.display = 'block';
                    setTimeout(() => {
                        product.style.opacity = '1';
                        product.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    product.style.opacity = '0';
                    product.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        if (product.style.opacity === '0') {
                            product.style.display = 'none';
                        }
                    }, 300);
                }
            });
        }

        function searchProduct() {
            const input = document.getElementById('searchInput');
            const loadingIndicator = document.getElementById('searchLoading');
            const filter = input.value.toLowerCase();
            const productItems = document.querySelectorAll('.product-item');

            // Tampilkan loading jika ada input
            if (filter.length > 0) {
                loadingIndicator.classList.remove('hidden');
            } else {
                loadingIndicator.classList.add('hidden');
            }

            // Gunakan setTimeout agar animasi spinner sempat terlihat (micro-delay)
            setTimeout(() => {
                productItems.forEach(item => {
                    const title = item.querySelector('h3').innerText.toLowerCase();
                    if (title.includes(filter)) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                });
                
                // Sembunyikan loading setelah proses filter selesai
                loadingIndicator.classList.add('hidden');
            }, 300); // Durasi animasi 300ms
        }
    </script>
</body>
</html>