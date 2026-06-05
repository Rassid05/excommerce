<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Admin Dashboard | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #ffffff; }
        .glass-sidebar { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(10px); border-right: 1px solid rgba(255, 255, 255, 0.05); }
        .stat-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.05); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { background: rgba(255, 255, 255, 0.05); transform: translateY(-5px); border-color: rgba(79, 70, 229, 0.4); }
        .custom-table tr { border-bottom: 1px solid rgba(255, 255, 255, 0.02); transition: all 0.2s ease; }
        .custom-table tr:hover { background: rgba(255, 255, 255, 0.02); }
        
        .pagination { display: flex; gap: 0.375rem; justify-content: center; margin-top: 1.75rem; }
        .pagination li a, .pagination li span { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 0.5rem 0.85rem; font-size: 0.75rem; font-weight: 700; color: #64748b; border-radius: 0.75rem; transition: all 0.2s ease; }
        .pagination li a:hover { background: rgba(99, 102, 241, 0.15); color: #818cf8; border-color: rgba(99, 102, 241, 0.4); }
        .pagination li.active span { background: #6366f1; color: #fff; border-color: #6366f1; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
    </style>
</head>
<body class="flex min-h-screen">

    <?php include 'template_admin/sidebar.php'; ?>

    <main class="flex-grow ml-72 p-10">

    <?php if(session()->getFlashdata('success')) : ?>
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl mb-6"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <header class="mb-10">
        <h1 class="text-3xl font-black uppercase tracking-tighter">System <span class="text-indigo-500">Overview</span></h1>
        <p class="text-gray-500 text-sm mt-1">Selamat datang kembali, pantau performa tokomu hari ini.</p>
    </header>

    <?php if(session()->get('role') === 'super_admin'): ?>
    <div class="flex flex-wrap gap-4 mb-10 items-center bg-white/5 p-6 rounded-2xl border border-white/10">
        <div class="flex-grow">
            <h2 class="text-xs font-black uppercase text-gray-400 tracking-widest">Panel Laporan</h2>
        </div>
        <select id="reportRange" class="bg-[#020617] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white outline-none focus:border-indigo-500 transition-all">
            <option value="harian">Laporan Harian</option>
            <option value="mingguan">Laporan Mingguan</option>
            <option value="bulanan">Laporan Bulanan</option>
        </select>
        <button onclick="downloadExcel()" class="bg-green-600 hover:bg-green-500 px-6 py-2.5 rounded-xl text-xs font-bold transition-all">
            <i class="fa-solid fa-file-excel mr-2"></i> Export Excel
        </button>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="stat-card p-6 rounded-[2rem] border border-white/5">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-purple-500/10 rounded-2xl flex items-center justify-center text-purple-400"><i class="fa-solid fa-cart-shopping text-xl"></i></div>
                <span class="text-indigo-400 text-[10px] font-black uppercase">Aktif</span>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest">Pesanan Baru</p>
            <h3 class="text-2xl font-black mt-1 text-white"><?= $total_pesanan_baru ?></h3>
        </div>

        <div class="stat-card p-6 rounded-[2rem] border border-white/5">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-400"><i class="fa-solid fa-box-open text-xl"></i></div>
                <span class="text-red-400 text-[10px] font-black uppercase">Warning</span>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest">Stok Tersisa</p>
            <h3 class="text-2xl font-black mt-1 text-white"><?= $stok_menipis ?> <span class="text-sm font-medium text-gray-600 uppercase">Items</span></h3>
        </div>
    </div>

    <?php if(session()->get('role') === 'super_admin'): ?>
    <div class="stat-card rounded-[2.5rem] p-8 border border-white/5 mb-10">
        <h2 class="text-xl font-black uppercase tracking-tighter mb-6">Produk <span class="text-indigo-500">Paling Laris</span></h2>
        <div class="space-y-4">
            <?php foreach($produk_laris as $p): ?>
            <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition-all">
                <span class="font-bold text-sm"><?= esc($p['nama_produk'] ?? 'Produk Dihapus') ?></span>
                <div class="flex gap-8 text-xs text-gray-400">
                    <span>Terjual: <b class="text-white"><?= $p['total_terjual'] ?></b></span>
                    <span>Omzet: <b class="text-green-400">Rp <?= number_format($p['omzet'], 0, ',', '.') ?></b></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="stat-card rounded-[2.5rem] p-8 mb-10 border border-white/5">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-black uppercase tracking-tighter">Grafik <span class="text-indigo-500">Pendapatan</span></h2>
                <p class="text-xs text-gray-500 mt-0.5">Akumulasi grafik omzet riil tahun berjalan.</p>
            </div>
            <select id="filterChartSelect" onchange="updateRevenueChart(this.value)" class="bg-[#020617] border border-white/10 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-300 outline-none cursor-pointer">
                <option value="2026">Tahun 2026</option>
                <option value="2025">Tahun 2025</option>
            </select>
        </div>
        <div class="w-full h-80"><canvas id="revenueChart"></canvas></div>
    </div>
    <?php endif; ?>

    <div class="stat-card rounded-[2.5rem] p-8 overflow-hidden mb-10 border border-white/5">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-xl font-black uppercase tracking-tighter">Transaksi <span class="text-indigo-500">Terbaru</span></h2>
            <a href="<?= base_url('admin/transaksi') ?>" class="text-xs text-indigo-400 font-bold hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left custom-table">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-gray-500">
                        <th class="pb-6 px-4">ID Transaksi</th>
                        <th class="pb-6 px-4">Pelanggan</th>
                        <th class="pb-6 px-4">Status</th>
                        <th class="pb-6 px-4">Total</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($transaksi_terbaru as $trx): ?>
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-6 px-4 font-mono text-gray-400">#BDS-<?= $trx['id'] ?></td>
                        <td class="py-6 px-4 font-bold"><?= esc($trx['nama_akun'] ?? 'Guest') ?></td>
                        <td class="py-6 px-4"><span class="bg-blue-500/10 text-blue-400 text-[10px] px-3 py-1 rounded-full font-black uppercase"><?= $trx['status_pesanan'] ?></span></td>
                        <td class="py-6 px-4 font-black">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4"><?= $pager_transaksi ?></div>
    </div>

        <div class="stat-card rounded-[2.5rem] p-8 overflow-hidden">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl font-black uppercase tracking-tighter">Daftar <span class="text-indigo-500">Kategori</span></h2>
                <button onclick="resetModal()" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2 rounded-xl text-xs transition-all active:scale-95"> + Kategori Baru </button> 
            </div>
            
            <table class="w-full text-left custom-table">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-gray-500">
                        <th class="pb-6 px-4">ID Kategori</th>
                        <th class="pb-6 px-4">Nama Kategori</th>
                        <th class="pb-6 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-white/5">
                    <?php foreach($kategori as $item) : ?>
                    <tr class="hover:bg-white/[0.02] transition-colors group">
                        <td class="py-6 px-4 font-mono text-gray-400 whitespace-nowrap">#CAT-<?= str_pad($item['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="py-6 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-600/20 flex items-center justify-center text-[11px] text-indigo-400 font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all"><i class="fa-solid fa-tags"></i></div>
                                <span class="font-bold text-white tracking-wide group-hover:text-indigo-400 transition-colors"><?= esc($item['nama_kategori']) ?></span>
                            </div>
                        </td>
                        <td class="py-6 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2.5">
                                <button type="button" onclick="openEditModal(<?= $item['id'] ?>, '<?= esc($item['nama_kategori']) ?>')" class="w-8 h-8 rounded-xl bg-white/5 text-gray-500 hover:text-indigo-400 flex items-center justify-center text-xs"><i class="fa-solid fa-pen-to-square"></i></button>
                                <button type="button" onclick="triggerDeleteModal('<?= base_url('/admin/kategori/delete/' . $item['id']) ?>', '<?= esc($item['nama_kategori']) ?>')" class="w-8 h-8 rounded-xl bg-white/5 text-gray-500 hover:text-red-400 flex items-center justify-center text-xs"><i class="fa-solid fa-trash-can"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div>
            <?= $pager_kategori->links('kategori', 'default_full') ?></div>
        </div>

        <div id="modal-kategori" class="fixed inset-0 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
            <div onclick="toggleModal('modal-kategori', false)" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-md mx-4 bg-[#0f172a] border border-white/10 rounded-[2.5rem] shadow-2xl" id="modal-kategori-content">
                <form action="<?= base_url('admin/kategori/store') ?>" method="post" class="p-6 space-y-6">
                    <?= csrf_field() ?>
                    <div><label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Nama Kategori</label><input type="text" name="nama_kategori" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white outline-none"></div>
                    <div class="flex gap-3"><button type="button" onclick="toggleModal('modal-kategori', false)" class="w-1/3 bg-white/5 text-gray-400 py-3 rounded-xl">Batal</button><button type="submit" class="w-2/3 bg-indigo-600 text-white font-black py-3 rounded-xl">Simpan</button></div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        let omzetData = <?= $sumber_grafik ?? '[]' ?>;
        
        let revenueChartObj = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Omzet Penjualan (IDR)',
                    data: omzetData,
                    borderColor: '#6366f1',
                    borderWidth: 4,
                    pointBackgroundColor: '#818cf8',
                    pointHoverRadius: 7,
                    tension: 0.35,
                    fill: true,
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return null;
                        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.23)');
                        gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');
                        return gradient;
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans', weight: 'bold' } } },
                    y: { grid: { color: 'rgba(255, 255, 255, 0.02)' }, ticks: { color: '#64748b', callback: value => 'Rp ' + value.toLocaleString('id-ID') } }
                }
            }
        });

        function updatePenjualanCard(rangeValue) {
            const txtCard = document.getElementById('txtTotalPenjualan');
            txtCard.innerText = "Loading...";
            fetch(`<?= base_url('admin/dashboard/filter-penjualan') ?>?range=${rangeValue}`)
                .then(response => response.json())
                .then(res => { if(res.status === 'success') { txtCard.innerText = res.total_harga; } })
                .catch(() => txtCard.innerText = "Error Fetch");
        }

        function updateRevenueChart(yearValue) {
            fetch(`<?= base_url('admin/dashboard/filter-chart') ?>?tahun=${yearValue}`)
                .then(response => response.json())
                .then(res => { if(res.status === 'success') { revenueChartObj.data.datasets[0].data = res.data; revenueChartObj.update(); } });
        }
        
        function downloadExcel() {
            const range = document.getElementById('reportRange').value;
            window.location.href = "<?= base_url('admin/export-laporan') ?>?range=" + range;
        }

        function toggleModal(modalId, show) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            if (show) {
                modal.classList.remove('hidden');
                setTimeout(() => modal.classList.remove('opacity-0'), 10);
            } else {
                modal.classList.add('opacity-0');
                setTimeout(() => modal.classList.add('hidden'), 300);
            }
        }

        // Fungsi untuk membuka modal Edit
        function openEditModal(id, nama) {
            const modal = document.getElementById('modal-kategori');
            const form = modal.querySelector('form');
            
            // Ubah action form ke update
            form.action = "<?= base_url('admin/kategori/update/') ?>/" + id;
            
            // Isi input dengan nama kategori yang lama
            form.querySelector('input[name="nama_kategori"]').value = nama;
            
            // Tambahkan input hidden untuk method PUT/PATCH jika perlu, 
            // atau biarkan post saja sesuai kebutuhan controller Anda
            
            toggleModal('modal-kategori', true);
        }

        // Fungsi untuk Hapus (bisa dengan redirect sederhana atau konfirmasi)
        function triggerDeleteModal(url, nama) {
            if (confirm('Apakah Anda yakin ingin menghapus kategori "' + nama + '"?')) {
                window.location.href = url;
            }
        }

        function resetModal() {
            const modal = document.getElementById('modal-kategori');
            const form = modal.querySelector('form');
            form.action = "<?= base_url('admin/kategori/store') ?>";
            form.querySelector('input[name="nama_kategori"]').value = "";
            toggleModal('modal-kategori', true);
        }
    </script>

</body>
</html>