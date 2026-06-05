<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Checkout | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #020617;
            color: white;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .input-field {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all .3s ease;
        }

        .input-field:focus {
            border-color: #4f46e5;
            outline: none;
            box-shadow: 0 0 15px rgba(79, 70, 229, 0.3);
        }

        /* Custom Scrollbar Menu Wilayah */
        .custom-scroll::-webkit-scrollbar { width: 5px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: rgba(79, 70, 229, 0.3); border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: rgba(79, 70, 229, 0.5); }

        @keyframes shimmer {
            100% { transform: translateX(250%); }
        }

        .group:hover .shimmer-effect {
            animation: shimmer 1.5s infinite;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #1e1b4b; border-radius: 10px; }
    </style>
</head>

<body class="min-h-screen pb-20">

<nav class="w-full px-8 py-6 flex justify-between items-center border-b border-white/5 bg-[#020617]/50 backdrop-blur-md sticky top-0 z-50">
    <a href="/" class="flex items-center gap-2">
        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/50">
            <i class="fa-solid fa-microchip text-sm"></i>
        </div>
        <span class="text-xl font-extrabold uppercase">
            BDS<span class="text-indigo-500">Computer</span>
        </span>
    </a>
</nav>

<main class="max-w-7xl mx-auto px-6 mt-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <div class="lg:col-span-7 space-y-8">
            <div>
                <h2 class="text-2xl font-black uppercase tracking-tighter mb-6">
                    Shipping <span class="text-indigo-500">Information</span>
                </h2>

                <div id="form-alamat-container" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Nama Penerima</label>
                            <input type="text" id="nama-penerima" placeholder="John Doe" class="input-field w-full py-4 px-6 rounded-2xl text-sm">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Nomor WhatsApp</label>
                            <input type="tel" id="nomor-hp" placeholder="0812xxxx" class="input-field w-full py-4 px-6 rounded-2xl text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="relative id-dropdown-wrapper" id="wrapper-provinsi">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1 block mb-2">Provinsi</label>
                            <button type="button" onclick="toggleRegionMenu('provinsi')" id="btn-provinsi" class="input-field w-full py-4 px-6 rounded-2xl text-sm text-left flex justify-between items-center text-gray-400">
                                <span class="truncate">Pilih Provinsi</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                            </button>
                            <div id="menu-provinsi" class="absolute z-30 w-full mt-2 glass-card rounded-2xl border border-white/10 p-3 hidden shadow-2xl">
                                <input type="text" placeholder="Cari Provinsi..." oninput="filterRegion('provinsi', this.value)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500 text-white mb-2">
                                <div id="list-provinsi" class="max-h-48 overflow-y-auto custom-scroll space-y-0.5"></div>
                            </div>
                        </div>

                        <div class="relative id-dropdown-wrapper" id="wrapper-kota">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1 block mb-2">Kota / Kabupaten</label>
                            <button type="button" onclick="toggleRegionMenu('kota')" id="btn-kota" class="input-field w-full py-4 px-6 rounded-2xl text-sm text-left flex justify-between items-center text-gray-500 pointer-events-none opacity-50">
                                <span class="truncate">Pilih Kota</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                            </button>
                            <div id="menu-kota" class="absolute z-20 w-full mt-2 glass-card rounded-2xl border border-white/10 p-3 hidden shadow-2xl">
                                <input type="text" placeholder="Cari Kota..." oninput="filterRegion('kota', this.value)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500 text-white mb-2">
                                <div id="list-kota" class="max-h-48 overflow-y-auto custom-scroll space-y-0.5"></div>
                            </div>
                        </div>

                        <div class="relative id-dropdown-wrapper" id="wrapper-kecamatan">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1 block mb-2">Kecamatan</label>
                            <button type="button" onclick="toggleRegionMenu('kecamatan')" id="btn-kecamatan" class="input-field w-full py-4 px-6 rounded-2xl text-sm text-left flex justify-between items-center text-gray-500 pointer-events-none opacity-50">
                                <span class="truncate">Pilih Kecamatan</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                            </button>
                            <div id="menu-kecamatan" class="absolute z-10 w-full mt-2 glass-card rounded-2xl border border-white/10 p-3 hidden shadow-2xl">
                                <input type="text" placeholder="Cari Kecamatan..." oninput="filterRegion('kecamatan', this.value)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500 text-white mb-2">
                                <div id="list-kecamatan" class="max-h-48 overflow-y-auto custom-scroll space-y-0.5"></div>
                            </div>
                        </div>

                        <div class="relative id-dropdown-wrapper" id="wrapper-desa">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1 block mb-2">Desa / Kelurahan</label>
                            <button type="button" onclick="toggleRegionMenu('desa')" id="btn-desa" class="input-field w-full py-4 px-6 rounded-2xl text-sm text-left flex justify-between items-center text-gray-500 pointer-events-none opacity-50">
                                <span class="truncate">Pilih Desa</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                            </button>
                            <div id="menu-desa" class="absolute z-10 w-full mt-2 glass-card rounded-2xl border border-white/10 p-3 hidden shadow-2xl">
                                <input type="text" placeholder="Cari Desa..." oninput="filterRegion('desa', this.value)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500 text-white mb-2">
                                <div id="list-desa" class="max-h-48 overflow-y-auto custom-scroll space-y-0.5"></div>
                            </div>
                        </div>

                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Alamat Lengkap</label>
                        <textarea id="detail-alamat" rows="3" placeholder="Nama Jalan, Nomor Rumah, RT/RW, Komplek..." class="input-field w-full py-4 px-6 rounded-2xl text-sm resize-none"></textarea>
                    </div>

                    <button type="button" onclick="simpanAlamat()" class="w-full bg-indigo-600 hover:bg-indigo-500 py-4 rounded-2xl font-black transition-all active:scale-[0.99] tracking-wider text-sm uppercase shadow-lg shadow-indigo-600/20">
                        SIMPAN ALAMAT & HITUNG ONGKIR
                    </button>
                </div>

                <div id="alamat-tersimpan" class="mt-4 hidden"></div>
            </div>

            <div>
                <h2 class="text-2xl font-black uppercase tracking-tighter mb-6">
                    Payment <span class="text-indigo-500">Method</span>
                </h2>

                <div class="relative max-w-md">
                    <button id="payment-trigger" type="button" class="glass-card w-full p-5 rounded-3xl flex items-center justify-between border border-white/10 hover:border-indigo-500/30 transition-all group">
                        <div class="flex items-center gap-4">
                            <div id="selected-icon" class="w-10 h-10 bg-indigo-600/20 rounded-xl flex items-center justify-center text-indigo-400 transition-colors">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div class="text-left">
                                <span id="selected-text" class="block text-sm font-bold text-white">Pilih Metode Pembayaran</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-gray-500 group-hover:text-white transition-transform" id="chevron"></i>
                    </button>

                    <div id="payment-menu" class="absolute z-20 w-full mt-3 glass-card rounded-3xl border border-white/10 p-3 hidden opacity-0 -translate-y-2 transition-all duration-300 shadow-2xl">
                        <div class="space-y-1">
                            <button type="button" onclick="selectPayment('Bank Central Asia (BCA)','fa-building-columns')" class="w-full text-left p-4 rounded-2xl hover:bg-white/5 font-semibold text-sm flex items-center gap-3">
                                <i class="fa-solid fa-building-columns text-indigo-400 w-5"></i> BCA Transfer
                            </button>

                            <button type="button" onclick="selectPayment('Bank Mandiri','fa-building-columns')" class="w-full text-left p-4 rounded-2xl hover:bg-white/5 font-semibold text-sm flex items-center gap-3">
                                <i class="fa-solid fa-building-columns text-indigo-400 w-5"></i> Mandiri Transfer
                            </button>

                            <button type="button" onclick="selectPayment('Bank BRI','fa-building-columns')" class="w-full text-left p-4 rounded-2xl hover:bg-white/5 font-semibold text-sm flex items-center gap-3">
                                <i class="fa-solid fa-building-columns text-indigo-400 w-5"></i> BRI Transfer
                            </button>

                            <button type="button" onclick="selectPayment('Bank BNI','fa-building-columns')" class="w-full text-left p-4 rounded-2xl hover:bg-white/5 font-semibold text-sm flex items-center gap-3">
                                <i class="fa-solid fa-building-columns text-indigo-400 w-5"></i> BNI Transfer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="glass-card rounded-[2.5rem] p-8 sticky top-32 shadow-2xl">
                <h2 class="text-xl font-black uppercase tracking-tighter mb-8">
                    Order <span class="text-indigo-500">Summary</span>
                </h2>

                <?php
                    $cart = session()->get('cart') ?? [];
                    $subtotal = 0;
                    foreach($cart as $item){
                        $subtotal += $item['harga'] * $item['qty'];
                    }
                    $ppn = $subtotal * 0.02;
                ?>

                <div class="space-y-6 mb-8 max-h-[300px] overflow-y-auto pr-2 custom-scroll">
                    <?php foreach($cart as $item): ?>
                    <div class="flex gap-4 items-center">
                        <div class="w-16 h-16 bg-white/5 rounded-2xl p-2 flex-shrink-0 border border-white/5">
                            <img src="<?= base_url('uploads/produk/' . $item['gambar']) ?>" class="w-full h-full object-contain" alt="Produk">
                        </div>

                        <div class="flex-grow">
                            <h4 class="text-sm font-bold line-clamp-1 text-white"><?= esc($item['nama_produk']) ?></h4>
                            <p class="text-[10px] text-gray-500">Qty: <?= $item['qty'] ?></p>
                        </div>

                        <span class="font-bold text-sm font-mono text-gray-300">
                            Rp <?= number_format($item['harga'] * $item['qty'],0,",",".") ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="space-y-4 pt-6 border-t border-white/5">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Subtotal</span>
                        <span class="font-semibold text-white font-mono">Rp <?= number_format($subtotal,0,",",".") ?></span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">PPN 2%</span>
                        <span class="font-semibold text-white font-mono">Rp <?= number_format($ppn,0,",",".") ?></span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Ongkir (J&T Express)</span>
                        <span id="ongkir" class="font-bold text-indigo-400 font-mono">Rp 0</span>
                    </div>
                </div>

                <form action="<?= base_url('checkout/process') ?>" method="POST" id="form-checkout" onsubmit="return siapkanDataSubmit(event)">
                    <input type="hidden" name="nama" id="input-nama">
                    <input type="hidden" name="nomor_hp" id="input-hp">
                    <input type="hidden" name="alamat" id="input-alamat">
                    <input type="hidden" name="ongkir" id="input-ongkir">
                    <input type="hidden" name="metode_pembayaran" id="input-metode">

                    <button type="submit" id="btn-submit" class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 py-5 rounded-2xl font-black mt-8 relative overflow-hidden group transition-transform active:scale-[0.99] shadow-lg shadow-indigo-600/30">
                        <div class="shimmer-effect absolute inset-0 w-1/2 h-full bg-white/10 skew-x-[-25deg] -translate-x-full pointer-events-none"></div>
                        <span id="btn-icon" class="tracking-wider text-sm uppercase">BUAT PESANAN SEKARANG</span>
                        <span id="btn-spinner" class="hidden items-center justify-center gap-2 text-sm uppercase tracking-wider">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    // State Penyimpanan Nama Wilayah Aktif untuk Keperluan Render
    let selectedRegionData = { provinsi: '', kota: '', kecamatan: '', desa: '', desaId: '' };
    
    // Master data mentah objek API Regional untuk filter pencarian
    let masterRegions = { provinsi: [], kota: [], kecamatan: [], desa: [] };

    const trigger = document.getElementById('payment-trigger');
    const menu = document.getElementById('payment-menu');
    const chevron = document.getElementById('chevron');

    // DROPDOWN METODE PEMBAYARAN
    trigger.addEventListener('click', () => {
        if(menu.classList.contains('hidden')){
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.remove('opacity-0','-translate-y-2');
                chevron.classList.add('rotate-180');
            }, 10);
        } else { closeMenu(); }
    });

    function closeMenu(){
        menu.classList.add('opacity-0','-translate-y-2');
        chevron.classList.remove('rotate-180');
        setTimeout(() => { menu.classList.add('hidden'); }, 300);
    }

    function selectPayment(name, iconClass){
        document.getElementById('selected-text').innerText = name;
        document.getElementById('selected-icon').innerHTML = `<i class="fa-solid ${iconClass}"></i>`;
        document.getElementById('input-metode').value = name;
        document.getElementById('selected-icon').classList.replace('bg-indigo-600/20', 'bg-indigo-600');
        document.getElementById('selected-icon').classList.replace('text-indigo-400', 'text-white');
        closeMenu();
    }

    // ==========================================
    // CUSTOM DROPDOWN ENGINE LOGIC
    // ==========================================
    function toggleRegionMenu(type) {
        const targetMenu = document.getElementById(`menu-${type}`);
        const targetChevron = document.querySelector(`#btn-${type} i`);
        const isOpen = !targetMenu.classList.contains('hidden');
        
        // Tutup semua custom menu wilayah terlebih dahulu
        document.querySelectorAll('.id-dropdown-wrapper div[id^="menu-"]').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.id-dropdown-wrapper button i').forEach(el => el.classList.remove('rotate-180'));

        if (!isOpen) {
            targetMenu.classList.remove('hidden');
            targetChevron.classList.add('rotate-180');
            targetMenu.querySelector('input').focus();
        }
    }

    function filterRegion(type, keyword) {
        const container = document.getElementById(`list-type` == `list-` ? '' : `list-${type}`);
        const filtered = masterRegions[type].filter(item => item.name.toLowerCase().includes(keyword.toLowerCase()));
        
        container.innerHTML = '';
        if(filtered.length === 0) {
            container.innerHTML = `<div class="text-xs text-gray-500 p-3 text-center">Data tidak ditemukan</div>`;
            return;
        }

        filtered.forEach(item => {
            container.innerHTML += `
                <button type="button" onclick="selectRegionItem('${type}', '${item.id}', '${item.name.replace(/'/g, "\\'")}')" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-indigo-600/10 text-xs font-semibold text-gray-300 hover:text-white transition-all truncate">
                    ${item.name}
                </button>
            `;
        });
    }

    // Ambil Data Provinsi
    async function loadProvinsi(){
        try {
            const response = await fetch('/ongkir/provinces');
            const data = await response.json();
            if(data && data.value) {
                masterRegions.provinsi = data.value;
                buildListUI('provinsi', data.value);
            }
        } catch (err) { console.error("Gagal load provinsi:", err); }
    }

    function buildListUI(type, items) {
        const container = document.getElementById(`list-${type}`);
        container.innerHTML = '';
        items.forEach(item => {
            container.innerHTML += `
                <button type="button" onclick="selectRegionItem('${type}', '${item.id}', '${item.name.replace(/'/g, "\\'")}')" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-indigo-600/10 text-xs font-semibold text-gray-300 hover:text-white transition-all truncate">
                    ${item.name}
                </button>
            `;
        });
    }

    async function selectRegionItem(type, id, name) {
        // Terapkan pilihan teks visual ke button trigger dropdown
        const btn = document.getElementById(`btn-${type}`);
        btn.querySelector('span').innerText = name;
        btn.classList.replace('text-gray-400', 'text-white');
        btn.classList.replace('text-gray-500', 'text-white');
        
        selectedRegionData[type] = name;
        toggleRegionMenu(type); // Sembunyikan menu kembali

        // Atur cascading reset & hitung anak dropdown
        if(type === 'provinsi') {
            resetDropdownChild(['kota', 'kecamatan', 'desa']);
            enableDropdownButton('kota');
            await fetchChildData('cities', id, 'kota');
        } else if(type === 'kota') {
            resetDropdownChild(['kecamatan', 'desa']);
            enableDropdownButton('kecamatan');
            await fetchChildData('districts', id, 'kecamatan');
        } else if(type === 'kecamatan') {
            resetDropdownChild(['desa']);
            enableDropdownButton('desa');
            await fetchChildData('villages', id, 'desa');
        } else if(type === 'desa') {
            selectedRegionData.desaId = id;
            hitungOngkir('village_' + id);
        }
    }

    async function fetchChildData(endpoint, parentId, targetType) {
        const listContainer = document.getElementById(`list-${targetType}`);
        listContainer.innerHTML = `<div class="text-xs text-indigo-400 p-3 text-center animate-pulse"><i class="fa-solid fa-spinner animate-spin mr-2"></i>Loading data...</div>`;
        try {
            const response = await fetch(`/ongkir/${endpoint}/${parentId}`);
            const data = await response.json();
            if(data && data.value) {
                masterRegions[targetType] = data.value;
                buildListUI(targetType, data.value);
            }
        } catch (err) { console.error(`Gagal load ${targetType}:`, err); }
    }

    function resetDropdownChild(types) {
        types.forEach(t => {
            const btn = document.getElementById(`btn-${t}`);
            btn.querySelector('span').innerText = `Pilih ${t.charAt(0).toUpperCase() + t.slice(1)}`;
            btn.classList.add('pointer-events-none', 'opacity-50');
            btn.classList.replace('text-white', 'text-gray-500');
            document.getElementById(`list-${t}`).innerHTML = '';
            document.getElementById(`menu-${t}`).querySelector('input').value = '';
            selectedRegionData[t] = '';
        });
        selectedRegionData.desaId = '';
        document.getElementById('ongkir').innerText = 'Rp 0';
    }

    function enableDropdownButton(type) {
        const btn = document.getElementById(`btn-${type}`);
        btn.classList.remove('pointer-events-none', 'opacity-50');
        btn.classList.replace('text-gray-500', 'text-gray-400');
    }

    // Klik di luar area dropdown untuk otomatis menutup
    window.addEventListener('click', (e) => {
        if(!trigger.contains(e.target) && !menu.contains(e.target)){ closeMenu(); }
        if(!e.target.closest('.id-dropdown-wrapper')) {
            document.querySelectorAll('.id-dropdown-wrapper div[id^="menu-"]').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.id-dropdown-wrapper button i').forEach(el => el.classList.remove('rotate-180'));
        }
    });

    // CORE LOGIC ONGKIR
    async function hitungOngkir(destination){
        document.getElementById('ongkir').innerText = 'Menghitung...';
        try {
            const response = await fetch('/ongkir/cost', {
                method:'POST',
                headers:{ 'Content-Type':'application/x-www-form-urlencoded' },
                body:`destination=${destination}&weight=1000`
            });
            const result = await response.json();
            let ongkir = 0;

            if(result?.data?.results?.[0]?.costs?.[0]) {
                ongkir = result.data.results[0].costs[0].price;
            }
            document.getElementById('ongkir').innerText = 'Rp ' + Number(ongkir).toLocaleString('id-ID');
        } catch (err) {
            document.getElementById('ongkir').innerText = 'Gagal menghitung';
            console.error(err);
        }
    }

    // PROSES SIMPAN & RENDER ALAMAT
    function simpanAlamat(){
        const namaVal = document.getElementById('nama-penerima').value.trim();
        const hpVal = document.getElementById('nomor-hp').value.trim();
        const detailVal = document.getElementById('detail-alamat').value.trim();

        if(!namaVal || !hpVal || !detailVal || !selectedRegionData.provinsi || !selectedRegionData.kota || !selectedRegionData.kecamatan || !selectedRegionData.desa) {
            alert('Mohon lengkapi seluruh kolom identitas & alamat pengiriman.');
            return;
        }

        const data = {
            nama: namaVal,
            hp: hpVal,
            detail: detailVal,
            provinsi: selectedRegionData.provinsi,
            kota: selectedRegionData.kota,
            kecamatan: selectedRegionData.kecamatan,
            desa: selectedRegionData.desa,
            desaId: selectedRegionData.desaId
        };

        localStorage.setItem('alamat_user', JSON.stringify(data));
        renderAlamat(data);
    }

    function renderAlamat(data){
        document.getElementById('form-alamat-container').classList.add('hidden');
        const box = document.getElementById('alamat-tersimpan');
        box.classList.remove('hidden');

        box.innerHTML = `
            <div class="glass-card p-6 rounded-3xl border border-indigo-500/20 flex justify-between items-start shadow-xl">
                <div>
                    <div class="flex items-center gap-2 text-xs font-black text-indigo-400 uppercase tracking-widest mb-3">
                        <i class="fa-solid fa-location-dot"></i> Alamat Pengiriman Terpasang
                    </div>
                    <p class="font-bold text-white text-base">${data.nama} <span class="text-gray-400 text-sm font-normal">(${data.hp})</span></p>
                    <p class="mt-2 text-sm text-gray-300 leading-relaxed">${data.detail}</p>
                    <p class="text-xs text-gray-500 mt-1">${data.desa}, ${data.kecamatan}, ${data.kota}, ${data.provinsi}</p>
                    <button type="button" onclick="ubahAlamat()" class="mt-4 text-xs font-bold bg-white/5 border border-white/10 hover:bg-white/10 px-4 py-2.5 rounded-xl transition-all">
                        Ubah Alamat
                    </button>
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
        `;

        document.getElementById('input-nama').value = data.nama;
        document.getElementById('input-hp').value = data.hp;
        document.getElementById('input-alamat').value = `${data.detail}, ${data.desa}, ${data.kecamatan}, ${data.kota}, ${data.provinsi}`;
    }

    function ubahAlamat() {
        localStorage.removeItem('alamat_user');
        document.getElementById('alamat-tersimpan').classList.add('hidden');
        document.getElementById('form-alamat-container').classList.remove('hidden');
        document.getElementById('ongkir').innerText = 'Rp 0';
        
        // Reset local memory state
        selectedRegionData = { provinsi: '', kota: '', kecamatan: '', desa: '', desaId: '' };
        resetDropdownChild(['provinsi', 'kota', 'kecamatan', 'desa']);
        enableDropdownButton('provinsi');
    }

    // INTERCEPT SUBMIT & VALIDASI AKHIR
    function siapkanDataSubmit(event){
        const savedAlamat = localStorage.getItem('alamat_user');
        if(!savedAlamat){
            alert('Alamat pengiriman belum disimpan!');
            event.preventDefault();
            return false;
        }

        const metode = document.getElementById('input-metode').value;
        if(!metode){
            alert('Silakan pilih metode pembayaran terlebih dahulu.');
            event.preventDefault();
            return false;
        }

        const ongkirText = document.getElementById('ongkir').innerText;
        if(ongkirText === 'Rp 0' || ongkirText === 'Menghitung...' || ongkirText === 'Gagal menghitung'){
            alert('Kalkulasi ongkos kirim belum selesai.');
            event.preventDefault();
            return false;
        }

        const data = JSON.parse(savedAlamat);
        document.getElementById('input-nama').value = data.nama;
        document.getElementById('input-hp').value = data.hp;
        document.getElementById('input-alamat').value = `${data.detail}, ${data.desa}, ${data.kecamatan}, ${data.kota}, ${data.provinsi}`;
        document.getElementById('input-ongkir').value = ongkirText.replace(/[^0-9]/g,'');

        // Trigger Loading state pada tombol
        document.getElementById('btn-submit').disabled = true;
        document.getElementById('btn-icon').classList.add('hidden');
        const spinner = document.getElementById('btn-spinner');
        spinner.classList.remove('hidden');
        spinner.classList.add('flex');

        return true;
    }

    // INITIAL EXECUTION
    loadProvinsi();

    window.addEventListener('DOMContentLoaded', () => {
        const saved = localStorage.getItem('alamat_user');
        if (saved) {
            const data = JSON.parse(saved);
            renderAlamat(data);
            if (data.desaId) {
                hitungOngkir('village_' + data.desaId);
            }
        }
    });
</script>

</body>
</html>