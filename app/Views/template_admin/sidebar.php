<aside class="w-72 glass-sidebar fixed h-full z-50 flex flex-col p-6">
    <div class="flex items-center gap-3 mb-12 px-2">
        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/40">
            <i class="fa-solid fa-microchip text-xl text-white"></i>
        </div>
        <span class="text-xl font-extrabold tracking-tight uppercase">BDS<span class="text-indigo-500">Admin</span></span>
    </div>

    <?php
    if (!function_exists('isActive')) {
        function isActive($path) {
            return str_contains(uri_string(), $path)
                ? 'bg-indigo-600/10 text-indigo-400 font-bold border border-indigo-600/20'
                : 'text-gray-400 hover:text-white hover:bg-white/5 transition-all';
        }
    }
    ?>

    <nav class="flex-grow space-y-2">
        
        <p class="text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] mb-4 px-2">
            Menu Utama
        </p>

        <a href="<?= base_url('dashboard') ?>" 
        class="flex items-center gap-4 p-4 rounded-2xl <?= isActive('dashboard') ?>">
            <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
        </a>

        <a href="<?= base_url('stok') ?>" 
        class="flex items-center gap-4 p-4 rounded-2xl <?= isActive('stok') ?>">
            <i class="fa-solid fa-box w-5"></i> Stok Produk
        </a>

        <a href="<?= base_url('transaksi') ?>" 
        class="flex items-center gap-4 p-4 rounded-2xl <?= isActive('transaksi') ?>">
            <i class="fa-solid fa-receipt w-5"></i> Transaksi
        </a>

        <?php if (session()->get('role') === 'super_admin') : ?>
            <div class="pt-6">
                <p class="text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] mb-4 px-2">
                    System
                </p>

                <a href="<?= base_url('settings') ?>" 
                class="flex items-center gap-4 p-4 rounded-2xl <?= isActive('settings') ?>">
                    <i class="fa-solid fa-gear w-5"></i> Settings
                </a>
            </div>
        <?php endif; ?>

    </nav>

    <div class="mt-auto border-t border-white/5 pt-6">
        <div class="flex items-center gap-3 p-2 bg-white/5 rounded-2xl border border-white/5">
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500"></div>
            <div class="flex-grow">
                <p class="text-xs font-bold text-white leading-none">
                    <?= session()->get('nama') ?>
                </p>

                <p class="text-[10px] text-gray-500 mt-1 capitalize">
                    <?= str_replace('_', ' ', session()->get('role')) ?>
                </p>
            </div>
            <form action="<?= base_url('logout') ?>" method="POST">
                <?= csrf_field() ?>

                <button type="submit" class="text-red-400 hover:text-red-300 font-bold">
                    <i class="fa-solid fa-right-from-bracket text-gray-500 hover:text-red-400 cursor-pointer text-xs"></i>
                </button>
            </form>
            
        </div>
    </div>
</aside>