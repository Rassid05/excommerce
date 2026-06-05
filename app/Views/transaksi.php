<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Manajemen Transaksi | BDS Computer</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #ffffff; }
        .glass-table { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="flex min-h-screen">
    <?php include 'template_admin/sidebar.php'; ?>

    <main class="flex-grow ml-72 p-10">
        <h1 class="text-3xl font-black mb-10">Manajemen <span class="text-indigo-500">Transaksi</span></h1>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-xl mb-6 text-xs"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="glass-table rounded-[2rem] overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase text-gray-500 border-b border-white/5">
                        <th class="py-6 px-6">Order ID</th>
                        <th class="py-6 px-6">Nama Akun</th>
                        <th class="py-6 px-6">Status Pembayaran</th>
                        <th class="py-6 px-6">Status Logistik</th>
                        <th class="py-6 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($pesanan as $row): ?>
                    <tr class="border-b border-white/5 hover:bg-white/[0.02]">
                        <td class="py-4 px-6 text-indigo-400 font-mono">#INV-<?= $row['id'] ?></td>
                        <td class="py-4 px-6"><?= esc($row['nama_akun'] ?? 'Guest') ?></td>
                        <td class="py-4 px-6">
                            <span class="text-[10px] font-bold uppercase <?= ($row['status_pembayaran'] ?? 'pending') == 'paid' ? 'text-emerald-400' : 'text-rose-400' ?>">
                                <?= $row['status_pembayaran'] ?? 'PENDING' ?>
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="bg-white/5 px-3 py-1 rounded-md text-[10px] font-bold uppercase"><?= $row['status_pesanan'] ?></span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="openEditModal(<?= $row['id'] ?>, '<?= $row['status_pesanan'] ?>', '<?= $row['status_pembayaran'] ?? 'pending' ?>')" 
                                    class="bg-indigo-600 px-4 py-2 rounded-lg text-[10px] font-bold uppercase hover:bg-indigo-500">Update</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="editStatusModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/70 backdrop-blur-md transition-all duration-300 animate-fade-in">
        <div class="bg-[#0b101d] w-full max-w-sm rounded-[2rem] border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)] p-8 relative overflow-hidden ring-1 ring-white/5 animate-scale-up">
            
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-500/15 rounded-full blur-[80px] pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none"></div>
            
            <button type="button" onclick="closeEditModal()" class="absolute top-6 right-6 text-gray-400 hover:text-white bg-white/5 hover:bg-white/10 p-2 rounded-full transition-all active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            
            <div class="relative z-10">
                <h3 class="text-2xl font-extrabold text-white tracking-tight mb-1.5">Update Status</h3>
                <p class="text-[11px] text-gray-400 mb-8 uppercase tracking-[0.15em] font-medium opacity-80">Kelola informasi transaksi pesanan</p>

                <form action="<?= base_url('admin/transaksi/update-status') ?>" method="POST" class="space-y-6">
                    <input type="hidden" name="pesanan_id" id="inputPesananId">
                    
                    <div class="space-y-2.5 relative">
                        <label class="text-[11px] font-bold text-indigo-400 uppercase tracking-widest ml-1">Status Logistik</label>
                        <div class="relative group">
                            <select name="status_pesanan" id="selectStatusPesanan" class="w-full bg-[#141b2e] border border-white/10 rounded-xl py-3.5 px-4 text-sm text-white outline-none appearance-none focus:border-indigo-500/80 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer group-hover:border-white/20">
                                <option value="belum_bayar" class="bg-[#0b101d] text-white py-2">⏳ PENDING</option>
                                <option value="dipacking" class="bg-[#0b101d] text-white py-2">📦 DIPACKING</option>
                                <option value="dikirim" class="bg-[#0b101d] text-white py-2">🚚 DIKIRIM</option>
                                <option value="selesai" class="bg-[#0b101d] text-white py-2">✅ SELESAI</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-400 group-hover:text-indigo-300 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5 relative">
                        <label class="text-[11px] font-bold text-emerald-400 uppercase tracking-widest ml-1">Status Pembayaran</label>
                        <div class="relative group">
                            <select name="status_pembayaran" id="selectStatusPembayaran" class="w-full bg-[#141b2e] border border-white/10 rounded-xl py-3.5 px-4 text-sm text-white outline-none appearance-none focus:border-emerald-500/80 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer group-hover:border-white/20">
                                <option value="Belum_bayar" class="bg-[#0b101d] text-white py-2">⏳ PENDING</option>
                                <option value="terbayar" class="bg-[#0b101d] text-white py-2">💵 PAID</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-emerald-400 group-hover:text-emerald-300 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3.5 pt-4">
                        <button type="button" onclick="closeEditModal()" class="flex-1 py-3.5 rounded-xl border border-white/10 hover:bg-white/5 text-xs font-bold text-gray-400 hover:text-white transition-all active:scale-95 tracking-wide">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-3.5 rounded-xl bg-gradient-to-r cursor-pointer from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-xs font-bold text-white shadow-[0_4px_20px_rgba(79,70,229,0.4)] hover:shadow-[0_4px_25px_rgba(79,70,229,0.5)] transition-all active:scale-95 tracking-wide">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function openEditModal(id, statusP, statusB) {
            document.getElementById('inputPesananId').value = id;
            document.getElementById('selectStatusPesanan').value = statusP;
            document.getElementById('selectStatusPembayaran').value = statusB;
            document.getElementById('editStatusModal').classList.remove('hidden');
        }
        function closeEditModal() { document.getElementById('editStatusModal').classList.add('hidden'); }
    </script>
</body>
</html>