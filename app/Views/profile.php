<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>My Profile | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #ffffff; }
        .glass-card { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.08); }
        
        /* Indikator Tab Active */
        .tab-active { 
            color: #6366f1 !important; 
            border-bottom: 2px solid #6366f1; 
        }

        /* Animasi Transisi Halus */
        .tab-content {
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Sembunyikan scrollbar bawaan tapi fungsi scroll tetap aktif (Untuk navigasi tab mobile) */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen pb-20">

    <?php include 'template_user/navbar_profile.php'; ?>

    <?php
        // --- LOGIKA MENENTUKAN TAB DENGAN JUMLAH DATA TERBANYAK ---
        $counts = [
            'belum-bayar' => count($belumBayar ?? []),
            'dipacking'   => count($dipacking ?? []),
            'dikirim'     => count($dikirim ?? []),
            'riwayat'     => count($selesai ?? [])
        ];

        // Cari tahu nilai tertinggi dari keempat tab
        $maxVal = max($counts);

        // Cari key/nama tab yang memiliki nilai tertinggi tersebut.
        // Jika nilainya sama semua (misal sama-sama 0), default otomatis kembali ke 'belum-bayar'
        $activeTab = array_search($maxVal, $counts);
    ?>

    <main class="max-w-6xl mx-auto px-6 mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <?php include 'template_user/profil_alamat.php'; ?>

            <div class="lg:col-span-8">
                <div class="flex gap-6 border-b border-white/5 mb-8 overflow-x-auto no-scrollbar whitespace-nowrap">
                    <button id="btn-belum-bayar" onclick="switchTab('belum-bayar')" 
                        class="pb-4 text-xs font-black uppercase tracking-widest transition-all <?= $activeTab === 'belum-bayar' ? 'tab-active' : 'text-gray-500 hover:text-white' ?>">
                        Belum Bayar (<?= $counts['belum-bayar'] ?>)
                    </button>
                    <button id="btn-dipacking" onclick="switchTab('dipacking')" 
                        class="pb-4 text-xs font-black uppercase tracking-widest transition-all <?= $activeTab === 'dipacking' ? 'tab-active' : 'text-gray-500 hover:text-white' ?>">
                        Dipacking (<?= $counts['dipacking'] ?>)
                    </button>
                    <button id="btn-dikirim" onclick="switchTab('dikirim')" 
                        class="pb-4 text-xs font-black uppercase tracking-widest transition-all <?= $activeTab === 'dikirim' ? 'tab-active' : 'text-gray-500 hover:text-white' ?>">
                        Dikirim (<?= $counts['dikirim'] ?>)
                    </button>
                    <button id="btn-riwayat" onclick="switchTab('riwayat')" 
                        class="pb-4 text-xs font-black uppercase tracking-widest transition-all <?= $activeTab === 'riwayat' ? 'tab-active' : 'text-gray-500 hover:text-white' ?>">
                        Selesai (<?= $counts['riwayat'] ?>)
                    </button>
                </div>

                <!-- CONTENT: BELUM BAYAR -->
                <div id="content-belum-bayar" class="tab-content space-y-6 <?= $activeTab === 'belum-bayar' ? '' : 'hidden' ?>">
                    <?php if($counts['belum-bayar'] > 0): ?>
                        <?php foreach(($belumBayar ?? []) as $item): ?>
                            <div class="glass-card rounded-3xl p-6 flex flex-col md:flex-row gap-6 items-center border-l-4 border-l-rose-500">
                                <div class="w-20 h-20 bg-white/5 rounded-2xl p-2 border border-white/10 flex-shrink-0">
                                    <img src="<?= base_url('uploads/produk/' . $item['produk_list'][0]['gambar']) ?>" class="w-full h-full object-contain" alt="Produk">
                                </div>
                                <div class="flex-grow text-center md:text-left">
                                    <div class="flex flex-col md:flex-row md:items-center gap-2 mb-1">
                                        <span class="text-xs font-mono text-indigo-400">#INV-<?= $item['pesanan_id'] ?></span>
                                        <span class="bg-rose-500/10 text-rose-400 text-[9px] px-2 py-0.5 rounded font-black uppercase inline-block w-fit mx-auto md:mx-0">Menunggu Pembayaran</span>
                                    </div>
                                    <h4 class="text-sm font-bold text-white"><?= esc($item['produk_list'][0]['nama_produk']) ?></h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Total: <?= count($item['produk_list']) ?> barang 
                                        <?php if(count($item['produk_list']) > 1): ?>
                                            <span class="text-indigo-400 font-semibold">(+<?= count($item['produk_list']) - 1 ?> produk lainnya)</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="flex w-full md:w-auto justify-center">
                                    <a href="<?= base_url('invoice/' . $item['pesanan_id'] . '?origin=profile') ?>" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-xs font-bold transition-all w-full md:w-auto text-center whitespace-nowrap shadow-lg shadow-indigo-600/20">
                                        Bayar Sekarang
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="glass-card rounded-3xl p-10 text-center text-gray-500">
                            Belum ada pesanan belum bayar
                        </div>
                    <?php endif; ?>
                </div>

                <!-- CONTENT: DIPACKING -->
                <div id="content-dipacking" class="tab-content space-y-6 <?= $activeTab === 'dipacking' ? '' : 'hidden' ?>">
                    <?php if($counts['dipacking'] > 0): ?>
                        <?php foreach(($dipacking ?? []) as $item): ?>
                            <div class="glass-card rounded-3xl p-6 flex flex-col md:flex-row gap-6 items-center border-l-4 border-l-sky-500">
                                <div class="w-20 h-20 bg-white/5 rounded-2xl p-2 border border-white/10 flex-shrink-0">
                                    <img src="<?= base_url('uploads/produk/' . $item['produk_list'][0]['gambar']) ?>" class="w-full h-full object-contain" alt="Produk">
                                </div>
                                <div class="flex-grow text-center md:text-left">
                                    <div class="flex flex-col md:flex-row md:items-center gap-2 mb-1">
                                        <span class="text-xs font-mono text-indigo-400">#INV-<?= $item['pesanan_id'] ?></span>
                                        <span class="bg-sky-500/10 text-sky-400 text-[9px] px-2 py-0.5 rounded font-black uppercase inline-block w-fit mx-auto md:mx-0">Sedang Dipacking</span>
                                    </div>
                                    <h4 class="text-sm font-bold text-white"><?= esc($item['produk_list'][0]['nama_produk']) ?></h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Total: <?= count($item['produk_list']) ?> barang 
                                        <?php if(count($item['produk_list']) > 1): ?>
                                            <span class="text-indigo-400 font-semibold">(+<?= count($item['produk_list']) - 1 ?> produk lainnya)</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="flex w-full md:w-auto justify-center">
                                    <a href="<?= base_url('invoice/' . $item['pesanan_id'] . '?origin=profile') ?>" class="px-5 py-3 bg-white/5 hover:bg-white/10 border border-white/5 rounded-xl text-xs font-bold transition-all w-full md:w-auto text-center whitespace-nowrap">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="glass-card rounded-3xl p-10 text-center text-gray-500">
                            Belum ada pesanan yang sedang dipacking
                        </div>
                    <?php endif; ?>
                </div>

                <!-- CONTENT: DIKIRIM -->
                <div id="content-dikirim" class="tab-content space-y-6 <?= $activeTab === 'dikirim' ? '' : 'hidden' ?>">
                    <?php if($counts['dikirim'] > 0): ?>
                        <?php foreach(($dikirim ?? []) as $item): ?>
                            <div class="glass-card rounded-3xl p-6 flex flex-col md:flex-row gap-6 items-center border-l-4 border-l-amber-500">
                                <div class="w-20 h-20 bg-white/5 rounded-2xl p-2 border border-white/10 flex-shrink-0">
                                    <img src="<?= base_url('uploads/produk/' . $item['produk_list'][0]['gambar']) ?>" class="w-full h-full object-contain" alt="Produk">
                                </div>
                                <div class="flex-grow text-center md:text-left">
                                    <div class="flex flex-col md:flex-row md:items-center gap-2 mb-1">
                                        <span class="text-xs font-mono text-indigo-400">#INV-<?= $item['pesanan_id'] ?></span>
                                        <span class="bg-amber-500/10 text-amber-400 text-[9px] px-2 py-0.5 rounded font-black uppercase inline-block w-fit mx-auto md:mx-0">Dalam Pengiriman</span>
                                    </div>
                                    <h4 class="text-sm font-bold text-white"><?= esc($item['produk_list'][0]['nama_produk']) ?></h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Total: <?= count($item['produk_list']) ?> barang 
                                        <?php if(count($item['produk_list']) > 1): ?>
                                            <span class="text-indigo-400 font-semibold">(+<?= count($item['produk_list']) - 1 ?> produk lainnya)</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="flex w-full md:w-auto justify-center">
                                    <a href="<?= base_url('invoice/' . $item['pesanan_id'] . '?origin=profile') ?>" class="px-5 py-3 bg-white/5 hover:bg-white/10 border border-white/5 rounded-xl text-xs font-bold transition-all w-full md:w-auto text-center whitespace-nowrap">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="glass-card rounded-3xl p-10 text-center text-gray-500">
                            Belum ada pesanan yang sedang dikirim
                        </div>
                    <?php endif; ?>
                </div>

                <!-- CONTENT: RIWAYAT SELESAI -->
                <div id="content-riwayat" class="tab-content space-y-6 <?= $activeTab === 'riwayat' ? '' : 'hidden' ?>">
                    <?php if($counts['riwayat'] > 0): ?>
                        <?php foreach(($selesai ?? []) as $item): ?>
                            <div class="glass-card rounded-3xl p-6 flex flex-col md:flex-row gap-6 items-center border-l-4 border-l-green-500">
                                <div class="w-20 h-20 bg-white/5 rounded-2xl p-2 border border-white/10 flex-shrink-0">
                                    <img src="<?= base_url('uploads/produk/' . $item['produk_list'][0]['gambar']) ?>" class="w-full h-full object-contain" alt="Produk">
                                </div>
                                <div class="flex-grow text-center md:text-left">
                                    <div class="flex flex-col md:flex-row md:items-center gap-2 mb-1">
                                        <span class="text-xs font-mono text-indigo-400">#INV-<?= $item['pesanan_id'] ?></span>
                                        <span class="bg-green-500/10 text-green-400 text-[9px] px-2 py-0.5 rounded font-black uppercase inline-block">Selesai</span>
                                    </div>
                                    <h4 class="text-sm font-bold text-white"><?= esc($item['produk_list'][0]['nama_produk']) ?></h4>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Total: <?= count($item['produk_list']) ?> barang 
                                        <?php if(count($item['produk_list']) > 1): ?>
                                            <span class="text-indigo-400 font-semibold">(+<?= count($item['produk_list']) - 1 ?> produk lainnya)</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="flex gap-2 w-full md:w-auto justify-center">
                                    <a href="<?= base_url('invoice/' . $item['pesanan_id'] . '?origin=profile') ?>" class="px-4 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-xs font-bold transition-all w-full md:w-auto text-center whitespace-nowrap">
                                        Invoice
                                    </a>
                                    <button type="button" class="px-4 py-3 bg-white/5 hover:bg-white/10 rounded-xl text-xs font-bold transition-all border border-white/5 w-full md:w-auto whitespace-nowrap">
                                        Beli Lagi
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="glass-card rounded-3xl p-10 text-center text-gray-500">
                            Belum ada riwayat pesanan selesai
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function switchTab(type) {
            const allTabs = ['belum-bayar', 'dipacking', 'dikirim', 'riwayat'];
            
            allTabs.forEach(tab => {
                const btn = document.getElementById(`btn-${tab}`);
                const content = document.getElementById(`content-${tab}`);
                
                if (tab === type) {
                    btn.classList.add('tab-active');
                    btn.classList.remove('text-gray-500');
                    content.classList.remove('hidden');
                } else {
                    btn.classList.remove('tab-active');
                    btn.classList.add('text-gray-500');
                    content.classList.add('hidden');
                }
            });
        }
    </script>

</body>
</html>