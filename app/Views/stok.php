<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Admin Dashboard | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            color: #ffffff;
        }

        .glass-sidebar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-5px);
            border-color: rgba(79, 70, 229, 0.4);
        }

        .custom-table tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.02);
            transition: all 0.2s ease;
        }

        .custom-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .pagination { 
        display: flex; 
        gap: 0.375rem; 
        justify-content: center; 
        margin-top: 1.75rem; 
        list-style: none; 
        }
        .pagination li a, .pagination li span { 
            display: block;
            background: rgba(255,255,255,0.03); 
            border: 1px solid rgba(255,255,255,0.08); 
            padding: 0.5rem 0.85rem; 
            font-size: 0.75rem; 
            font-weight: 700; 
            color: #64748b; 
            border-radius: 0.75rem; 
            transition: all 0.2s ease; 
            text-decoration: none;
        }
        .pagination li a:hover { 
            background: rgba(99, 102, 241, 0.15); 
            color: #818cf8; 
            border-color: rgba(99, 102, 241, 0.4); 
        }
        .pagination li.active span { 
            background: #6366f1; 
            color: #fff; 
            border-color: #6366f1; 
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); 
        }
    </style>
</head>
<body class="flex min-h-screen">

    <?php include 'template_admin/sidebar.php'; ?>


    <main class="flex-grow ml-72 p-10">

                <?php if(session()->getFlashdata('success')) : ?>
                <div class="mb-4 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl">
                    <?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>

                <section class="space-y-8">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-black uppercase tracking-tighter">Inventory <span class="text-indigo-500">Management</span></h2>
                        <!-- Memicu fungsi toggleModal untuk ID modal-produk -->
                        <button onclick="toggleModal('modal-produk', true)" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-95">
                            + Barang Baru
                        </button>
                    </div>

                    <div class="stat-card rounded-[2.5rem] p-8 overflow-hidden">
            <!-- HEADER TABEL -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-xl font-black uppercase tracking-tighter">Daftar <span class="text-indigo-500">Produk</span></h2>
                    <p class="text-xs text-gray-500 mt-0.5">Kelola stok, harga, dan variasi produk tokomu.</p>
                </div>
            </div>

            <!-- WRAPPER TABEL RESPONSIF -->
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left custom-table">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-gray-500 border-b border-white/5">
                            <th class="pb-6 px-6">Produk</th>
                            <th class="pb-6 px-6">Kategori</th>
                            <th class="pb-6 px-6">Harga</th>
                            <th class="pb-6 px-6">Stok</th>
                            <th class="pb-6 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    
                    <tbody class="text-sm divide-y divide-white/5">
                        <?php foreach($produk as $item) : ?>
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            
                            <!-- KOLOM 1: GAMBAR & NAMA PRODUK (Gaya ASUS ROG) -->
                            <td class="py-5 px-6">
                                <div class="flex items-center gap-4">
                                    <!-- Bingkai Gambar Premium -->
                                    <div class="w-12 h-12 bg-white/5 rounded-xl p-1.5 border border-white/5 flex-shrink-0 overflow-hidden group-hover:border-indigo-500/30 transition-colors">
                                        <img src="<?= base_url('uploads/produk/' . $item['gambar']) ?>" 
                                            class="w-full h-full object-cover rounded-lg"
                                            alt="<?= esc($item['nama_produk']) ?>">
                                    </div>
                                    <!-- Teks Nama Produk -->
                                    <span class="font-bold text-white tracking-wide group-hover:text-indigo-400 transition-colors duration-200">
                                        <?= esc($item['nama_produk']) ?>
                                    </span>
                                </div>
                            </td>

                            <!-- KOLOM 2: KATEGORI -->
                            <td class="py-5 px-6 text-gray-400 font-medium">
                                <?= esc($item['nama_kategori']) ?>
                            </td>

                            <!-- KOLOM 3: HARGA -->
                            <td class="py-5 px-6 font-mono font-bold text-indigo-400">
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </td>

                            <!-- KOLOM 4: STOK (Dilengkapi Indikator Progress Bar Dinamis) -->
                            <td class="py-5 px-6">
                                <div class="flex flex-col">
                                    <span class="text-white font-black"><?= esc($item['stok']) ?></span>
                                    <!-- Progress Bar visual (otomatis menyesuaikan lebar jika stok kurang dari 20 agar bar tidak jebol) -->
                                    <div class="w-20 h-1.5 bg-white/5 rounded-full mt-2 overflow-hidden">
                                        <div class="h-full bg-indigo-500 rounded-full" 
                                            style="width: <?= min(($item['stok'] / 50) * 100, 100) ?>%">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- KOLOM 5: TOMBOL AKSI (Menggunakan Gaya Ikon Selaras) -->
                            <td class="py-5 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2.5">
                                    
                                    <!-- Button Edit -->
                                    <!-- Jika Anda punya fungsi openEditProdukModal, tinggal pasang datanya di atribut onclick -->
                                    <button type="button"
                                            onclick='openEditProdukModal(<?= json_encode($item) ?>)'
                                            class="w-8 h-8 rounded-xl bg-white/5 hover:bg-indigo-600/20 text-gray-500 hover:text-indigo-400 flex items-center justify-center text-xs transition-all border border-white/5"
                                            title="Edit Produk">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <!-- Button Delete (Sudah terintegrasi dengan modal kustom keren sebelumnya) -->
                                    <!-- BUTTON DELETE PRODUK YANG BARU -->
                                    <button
                                        type="button"
                                        onclick="triggerDeleteModal('<?= base_url('/admin/produk/delete/' . $item['id']) ?>', '<?= esc($item['nama_produk']) ?>', 'Produk')"
                                        class="w-8 h-8 rounded-xl bg-white/5 hover:bg-red-500/20 text-gray-500 hover:text-red-400 flex items-center justify-center text-xs transition-all duration-200 border border-white/5 hover:border-red-500/30 active:scale-95"
                                        title="Hapus Produk">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-8">
                <?php 
                    echo $pager_stok->links('stok', 'default_full'); 
                ?>
            </div>
        </div>


            <!-- Modal Produk Container -->
            <div id="modal-produk" class="fixed inset-0 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
                <!-- Backdrop Overlay -->
                <div onclick="toggleModal('modal-produk', false)" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
                
                <!-- Modal Content Box -->
                <div class="relative w-full max-w-2xl mx-4 bg-[#0f172a] border border-white/10 rounded-[2.5rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 ease-out max-h-[90vh] flex flex-col" id="modal-produk-content">
                    
                    <!-- Header Modal -->
                    <div class="p-6 border-b border-white/5 flex justify-between items-center bg-white/[0.01] flex-shrink-0">
                        <div>
                            <h3 class="text-lg font-black uppercase tracking-tighter text-white">Add New <span class="text-indigo-500">Product</span></h3>
                            <p class="text-xs text-gray-500 mt-0.5">Tambah komponen atau unit laptop baru ke dalam inventaris.</p>
                        </div>
                        <button onclick="toggleModal('modal-produk', false)" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- Form Body (Scrollable jika layar kecil) -->
                    <form action="<?= base_url('admin/produk/store') ?>" method="post" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto flex-grow c-sidebar-scroll">
                        <?= csrf_field() ?>

                        <!-- Nama Produk -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Nama Produk / Komponen</label>
                            <input type="text" name="nama_produk" required placeholder="Contoh: ASUS ROG Strix G16"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition font-medium">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Harga -->
                            <div class="md:col-span-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Harga (Rp)</label>
                                <input type="number" name="harga" required placeholder="Format angka saja"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition font-mono font-bold">
                            </div>

                            <!-- Stok -->
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Jumlah Stok</label>
                                <input type="number" name="stok" value="0" placeholder="0"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition font-mono font-bold">
                            </div>

                            <!-- Kategori ID (Relasi) -->
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Kategori Produk</label>
                                <div class="relative">
                                    <select name="kategori_id" class="w-full bg-[#0f172a] border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition appearance-none font-bold">
                                        <option value="" selected disabled>Pilih Kategori</option>
                                        <!-- Contoh data kategori dari DB -->
                                        <?php foreach($kategori as $item) : ?>

                                        <option value="<?= $item['id'] ?>">
                                            <?= esc($item['nama_kategori']) ?>
                                        </option>

                                        <?php endforeach; ?>
                                    </select>
                                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-500">
                                        <i class="fa-solid fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Gambar -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Gambar Produk</label>
                            <div class="relative border border-dashed border-white/20 hover:border-indigo-500 transition rounded-xl p-4 flex items-center justify-center bg-white/[0.01] group cursor-pointer">
                                <input type="file" name="gambar" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                                <div class="text-center space-y-1">
                                    <i class="fa-solid fa-cloud-arrow-up text-xl text-gray-500 group-hover:text-indigo-400 transition"></i>
                                    <p class="text-xs text-gray-400 font-bold">Klik atau drag gambar ke sini</p>
                                    <p class="text-[9px] text-gray-600 font-mono">PNG, JPG, WEBP (Max. 2MB)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi Singkat -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Deskripsi Produk</label>
                            <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi atau keunggulan singkat produk..."
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition resize-none leading-relaxed"></textarea>
                        </div>

                        <!-- Spesifikasi Teknis -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Spesifikasi Teknis</label>
                            <textarea name="spesifikasi" rows="3" placeholder="Contoh:&#10;• CPU: Intel Core i7&#10;• RAM: 16GB DDR5&#10;• GPU: RTX 4060"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-indigo-500 transition resize-none leading-relaxed font-sans"></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-4 border-t border-white/5 flex-shrink-0">
                            <button type="button" onclick="toggleModal('modal-produk', false)" 
                                class="w-1/3 bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white font-bold py-3 rounded-xl text-xs transition border border-white/5">
                                Batal
                            </button>
                            <button type="submit" 
                                class="w-2/3 bg-indigo-600 hover:bg-indigo-500 text-white font-black py-3 rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 tracking-wider uppercase">
                                Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="modal-edit-produk" class="fixed inset-0 z-[100] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">

                <!-- Backdrop Gelap Overlay -->
                <div onclick="toggleModal('modal-edit-produk', false)"
                    class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

                <!-- Box Konten Modal (Ditambahkan ID untuk target animasi & grid layout) -->
                <div id="modal-edit-produk-content" class="relative w-full max-w-2xl mx-4 bg-[#0f172a] border border-white/10 rounded-[2.5rem] p-8 shadow-2xl transform scale-95 transition-transform duration-300 ease-out overflow-y-auto max-h-[90vh]">

                    <!-- Tombol Silang (X) di Pojok Kanan Atas -->
                    <button onclick="toggleModal('modal-edit-produk', false)" class="absolute top-6 right-6 text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <!-- Judul Modal -->
                    <h2 class="text-xl font-black text-white mb-6 tracking-wide flex items-center gap-2.5">
                        <i class="fa-solid fa-pen-to-square text-indigo-400 text-lg"></i>
                        Edit Produk
                    </h2>

                    <!-- Form -->
                    <form id="form-edit-produk" method="post" enctype="multipart/form-data">

                        <?= csrf_field() ?>

                        <!-- Grid Konten Utama Form -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- 1. Nama Produk (Penuh Dua Kolom) -->
                            <div class="space-y-2 md:col-span-2">
                                <label for="edit_nama_produk" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Nama Produk</label>
                                <input type="text" name="nama_produk" id="edit_nama_produk" required placeholder="Masukkan nama produk..."
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white placeholder-gray-500 outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all">
                            </div>

                            <!-- 2. Harga -->
                            <div class="space-y-2">
                                <label for="edit_harga" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Harga (Rp)</label>
                                <input type="number" name="harga" id="edit_harga" required placeholder="Contoh: 12500000"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-mono placeholder-gray-500 outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all">
                            </div>

                            <!-- 3. Stok -->
                            <div class="space-y-2">
                                <label for="edit_stok" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Jumlah Stok</label>
                                <input type="number" name="stok" id="edit_stok" required placeholder="0"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white placeholder-gray-500 outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all">
                            </div>

                            <!-- 4. Kategori (Dropdown kustom-look) -->
                            <div class="space-y-2 md:col-span-2">
                                <label for="edit_kategori_id" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Kategori Produk</label>
                                <select name="kategori_id" id="edit_kategori_id" 
                                        class="w-full bg-[#0f172a] border border-white/10 rounded-xl px-4 py-3.5 text-white outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all appearance-none cursor-pointer">
                                    <?php foreach($kategori as $kat) : ?>
                                    <option value="<?= $kat['id'] ?>" class="bg-[#0f172a]">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 5. Deskripsi -->
                            <div class="space-y-2">
                                <label for="edit_deskripsi" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Deskripsi Ringkas</label>
                                <textarea name="deskripsi" id="edit_deskripsi" rows="4" placeholder="Tulis deskripsi produk disini..."
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white placeholder-gray-500 outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all resize-none"></textarea>
                            </div>

                            <!-- 6. Spesifikasi -->
                            <div class="space-y-2">
                                <label for="edit_spesifikasi" class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Spesifikasi Teknis</label>
                                <textarea name="spesifikasi" id="edit_spesifikasi" rows="4" placeholder="Contoh: Resolusi: 4K, Panel: IPS..."
                                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white placeholder-gray-500 outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/10 transition-all resize-none"></textarea>
                            </div>

                            <!-- 7. Upload Gambar Baru -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-1">Ganti Gambar Produk</label>
                                <input type="file" name="gambar"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600/10 file:text-indigo-400 hover:file:bg-indigo-600/20 file:transition-colors file:cursor-pointer">
                            </div>

                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-white/5">
                            
                            <button type="button" onclick="toggleModal('modal-edit-produk', false)"
                                    class="px-5 py-2.5 rounded-xl border border-white/10 text-gray-400 hover:bg-white/5 font-medium text-xs transition-colors active:scale-95">
                                Batal
                            </button>

                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg shadow-indigo-600/20 active:scale-95 transition-all text-xs">
                                Update Produk
                            </button>

                        </div>

                    </form>

                </div>
            </div>

            <!-- MODAL CONFIRM DELETE UNIVERSAL -->
            <div id="modal-delete-universal" class="fixed inset-0 z-[110] flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
                
                <!-- Backdrop Gelap Overlay -->
                <div onclick="closeDeleteModal()" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

                <!-- Box Konten Modal Hapus -->
                <div id="modal-delete-universal-content" class="relative w-full max-w-sm mx-4 bg-[#0f172a] border border-red-500/20 rounded-[2.5rem] p-8 shadow-2xl shadow-red-950/20 transform scale-95 transition-transform duration-300 ease-out text-center">
                    
                    <!-- Icon Peringatan Besar (Glowing Red Effect) -->
                    <div class="w-16 h-16 rounded-full bg-red-500/10 border border-red-500/20 flex items-center justify-center mx-auto mb-6 text-red-500 text-xl shadow-lg shadow-red-500/5 animate-pulse">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <!-- Judul Peringatan Dinamis -->
                    <h3 class="text-lg font-black text-white mb-2 tracking-wide">
                        Hapus <span id="delete-type-title">Data</span>?
                    </h3>
                    
                    <!-- Deskripsi Dinamis -->
                    <p class="text-sm text-gray-400 mb-8 leading-relaxed">
                        Tindakan ini tidak dapat dibatalkan. Semua informasi mengenai <span id="delete-target-name" class="text-red-400 font-bold"></span> akan dihapus permanen dari sistem.
                    </p>

                    <!-- Tombol Aksi -->
                    <div class="grid grid-cols-2 gap-3">
                        
                        <!-- Tombol Batal -->
                        <button type="button" onclick="closeDeleteModal()"
                            class="px-5 py-3 rounded-xl border border-white/10 text-gray-400 hover:bg-white/5 font-medium text-sm transition-all active:scale-95">
                            Batal
                        </button>

                        <!-- Tombol Konfirmasi Hapus -->
                        <a id="delete-confirm-link" href="#"
                            class="px-5 py-3 rounded-xl bg-red-600 hover:bg-red-500 text-white font-bold text-sm shadow-lg shadow-red-600/20 transition-all active:scale-95 flex items-center justify-center">
                            Ya, Hapus
                        </a>

                    </div>

                </div>
            </div>
        </section>


    </main>

</body>
<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if(modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            // Gunakan animasi GPU (opacity & scale)
            requestAnimationFrame(() => {
                modal.style.opacity = "1";
                modal.querySelector('.modal-content').style.transform = "scale(1)";
            });
        } else {
            modal.style.opacity = "0";
            modal.querySelector('.modal-content').style.transform = "scale(0.95)";
            setTimeout(() => modal.classList.add('hidden'), 300);
        }
    }

    function toggleModal(modalId, show) {
        const modal = document.getElementById(modalId);
        const content = document.getElementById(`${modalId}-content`);

        if (!modal || !content) return;

        if (show) {
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            });
        } else {
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    }

    function openEditProdukModal(data) {
        // 1. Isikan data lama produk ke dalam masing-masing field form modal
        document.getElementById('edit_nama_produk').value = data.nama_produk;
        document.getElementById('edit_harga').value = data.harga;
        document.getElementById('edit_stok').value = data.stok;
        document.getElementById('edit_kategori_id').value = data.kategori_id;
        document.getElementById('edit_deskripsi').value = data.deskripsi;
        document.getElementById('edit_spesifikasi').value = data.spesifikasi;
        
        // 2. Set endpoint action URL update backend secara dinamis
        document.getElementById('form-edit-produk').action = `<?= base_url('/admin/produk/update/') ?>/${data.id}`;
        
        // 3. Panggil fungsi animasi transisi universal untuk membuka modal
        toggleModal('modal-edit-produk', true);
    }

    function triggerDeleteModal(deleteUrl, itemName, type = 'Data') {
    const modal = document.getElementById('modal-delete-universal');
    const content = document.getElementById('modal-delete-universal-content');
    const typeTitle = document.getElementById('delete-type-title');
    const targetNameSpan = document.getElementById('delete-target-name');
    const confirmLink = document.getElementById('delete-confirm-link');

    // Suntik data teks secara dinamis berdasarkan apa yang diklik
    typeTitle.innerText = type; 
    targetNameSpan.innerText = `"${itemName}"`;
    confirmLink.setAttribute('href', deleteUrl);

    // Jalankan animasi buka modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeDeleteModal() {
    const modal = document.getElementById('modal-delete-universal');
    const content = document.getElementById('modal-delete-universal-content');

    // Jalankan animasi tutup modal
    modal.classList.add('opacity-0');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');

    setTimeout(() => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }, 300);
}

    // Pasang event 'Escape' global untuk semua modal aktif
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            // Tutup semua modal yang mungkin sedang terbuka
            toggleModal('modal-produk', false);
            toggleModal('order-modal', false); // ID modal pesanan dari langkah sebelumnya
        }
    });
</script>
</html>