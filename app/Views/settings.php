<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Sistem Otoritas | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #ffffff; }
        .glass-sidebar { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(10px); border-right: 1px solid rgba(255, 255, 255, 0.05); }
        .stat-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.05); }
        .custom-table tr { border-bottom: 1px solid rgba(255, 255, 255, 0.02); }
    </style>
</head>
<body class="flex min-h-screen">

    <?php include 'template_admin/sidebar.php'; ?>

    <main class="flex-grow ml-72 p-10">

        <?php if(session()->getFlashdata('success')) : ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl mb-6"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')) : ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl mb-6"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <header class="mb-10">
            <h1 class="text-3xl font-black uppercase tracking-tighter">System <span class="text-indigo-500">Settings</span></h1>
            <p class="text-gray-500 text-sm mt-1">Panel kontrol otoritas penuh Super Admin untuk memanajemen hak akses staf dan akun pelanggan.</p>
        </header>

        <div class="w-full space-y-8">
            
            <div class="stat-card rounded-[2.5rem] p-8 overflow-hidden">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-xl font-black uppercase tracking-tighter">Otoritas <span class="text-indigo-500">Manajemen Admin</span></h2>
                        <p class="text-xs text-gray-500 mt-0.5">Daftar staf yang memiliki hak kelola manajemen toko BDS.</p>
                    </div>
                    <button onclick="toggleModal('modal-add-admin', true)" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2 rounded-xl text-xs transition-all active:scale-95"> + Daftarkan Admin </button>
                </div>

                <table class="w-full text-left custom-table">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-gray-500">
                            <th class="pb-4 px-4">Nama Lengkap</th>
                            <th class="pb-4 px-4">Email Terdaftar</th>
                            <th class="pb-4 px-4">Hak Akses Role</th>
                            <th class="pb-4 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach($daftar_admin as $adm): ?>
                            <tr class="hover:bg-white/[0.01]">
                                <td class="py-5 px-4 font-bold text-white"><?= esc($adm['nama_lengkap']) ?></td>
                                <td class="py-5 px-4 text-gray-400 font-mono text-xs"><?= esc($adm['email']) ?></td>
                                <td class="py-5 px-4">
                                    <?php if($adm['role'] === 'super_admin'): ?>
                                        <span class="bg-purple-500/10 text-purple-400 text-[9px] px-2.5 py-0.5 rounded-full font-black uppercase tracking-wider border border-purple-500/20">Super Admin</span>
                                    <?php else: ?>
                                        <span class="bg-indigo-500/10 text-indigo-400 text-[9px] px-2.5 py-0.5 rounded-full font-black uppercase tracking-wider border border-indigo-500/20">Admin Konten</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-5 px-4 text-right">
                                    <?php if($adm['role'] !== 'super_admin'): ?>
                                        <a href="<?= base_url('admin/settings/delete-admin/' . $adm['id']) ?>" onclick="return confirm('Cabut hak akses dan hapus admin ini?')" class="text-gray-500 hover:text-red-400 transition-colors text-xs p-2"><i class="fa-solid fa-user-minus"></i> Hapus</a>
                                    <?php else: ?>
                                        <span class="text-gray-600 text-xs italic">Permanen</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="stat-card rounded-[2.5rem] p-8 overflow-hidden">
                <div class="mb-6">
                    <h2 class="text-xl font-black uppercase tracking-tighter">Database <span class="text-indigo-500">Akun Pelanggan</span></h2>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar akun pembeli terdaftar. Super admin berhak menghapus akun yang melanggar ketentuan.</p>
                </div>

                <table class="w-full text-left custom-table">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-gray-500">
                            <th class="pb-4 px-4">Nama User</th>
                            <th class="pb-4 px-4">Email</th>
                            <th class="pb-4 px-4 text-right">Aksi Kontrol</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(!empty($daftar_user)): ?>
                            <?php foreach($daftar_user as $usr): ?>
                                <tr class="hover:bg-white/[0.01]">
                                    <td class="py-4 px-4 font-bold text-white">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-[10px] text-gray-300 font-bold uppercase"><?= substr($usr['nama_lengkap'], 0, 2) ?></div>
                                            <?= esc($usr['nama_lengkap']) ?>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-400 font-mono text-xs"><?= esc($usr['email']) ?></td>
                                    <td class="py-4 px-4 text-right">
                                        <a href="<?= base_url('admin/settings/delete-user/' . $usr['id']) ?>" onclick="return confirm('Hapus total akun pelanggan ini secara permanen?')" class="text-red-400/70 hover:text-red-400 transition-colors text-xs font-bold bg-red-500/5 hover:bg-red-500/10 px-3 py-1.5 rounded-lg border border-red-500/10"><i class="fa-solid fa-trash-can mr-1"></i> Hapus Akun</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="py-6 text-center text-gray-500 text-xs">Belum ada user/pelanggan yang mendaftar.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <div id="modal-add-admin" class="fixed inset-0 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
            <div onclick="toggleModal('modal-add-admin', false)" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
            <div class="relative w-full max-w-md mx-4 bg-[#0f172a] border border-white/10 rounded-[2.5rem] shadow-2xl">
                <div class="p-8">
                    <h3 class="text-xl font-black uppercase tracking-tighter text-white mb-1">Registrasi <span class="text-indigo-500">Admin Baru</span></h3>
                    <p class="text-xs text-gray-500 mb-6">Akun baru otomatis memiliki level otorisasi akses menu Dashboard, Stok, dan Transaksi.</p>
                    
                    <form action="<?= base_url('admin/settings/add-admin') ?>" method="post" class="space-y-5">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-indigo-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Alamat Email</label>
                            <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-indigo-500/30">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Kata Sandi (Password)</label>
                            <input type="password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-indigo-500/30">
                        </div>
                        <div class="flex gap-3 pt-2">
                            <button type="button" onclick="toggleModal('modal-add-admin', false)" class="w-1/3 bg-white/5 text-gray-400 font-bold py-3 rounded-xl text-xs">Batal</button>
                            <button type="submit" class="w-2/3 bg-indigo-600 text-white font-black py-3 rounded-xl text-xs uppercase tracking-wider">Daftarkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </main>

    <script>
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
    </script>
</body>
</html>