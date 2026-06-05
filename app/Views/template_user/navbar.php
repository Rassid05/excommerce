<nav class="fixed w-full z-50 glass-nav px-8 py-5 flex justify-between items-center bg-[#020617]/80 backdrop-blur-md border-b border-white/5">
    <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/50">
            <i class="fa-solid fa-microchip text-xl text-white"></i>
        </div>

        <span class="text-2xl font-extrabold tracking-tight text-white">
            BDS<span class="text-indigo-500">Computer</span>
        </span>
    </div>

    <div class="hidden lg:flex space-x-10 text-sm font-semibold uppercase tracking-tighter text-white/80">
        <a href="/" class="hover:text-indigo-400 transition">Home</a>
        <a href="/tentang" class="hover:text-indigo-400 transition">Tentang</a>
    </div>

    <div class="flex items-center gap-6">

        <?php if (!session()->get('logged_in')): ?>

            <a href="<?= base_url('login') ?>"
               class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2 rounded-full font-bold text-sm text-white transition-all inline-block text-center">
                Login
            </a>

        <?php else: ?>

            <!-- CART -->
            <div class="relative group cursor-pointer" id="cart-btn">
                <i class="fa-solid fa-cart-shopping text-xl text-white group-hover:text-indigo-400 transition"></i>

                <span id="cart-count"
                      class="absolute -top-3 -right-3 bg-indigo-600 text-[10px] min-w-[20px] h-5 px-1 flex items-center justify-center rounded-full font-bold text-white">
                    0
                </span>
            </div>

            <!-- PROFILE -->
            <div class="relative">

                <button id="profile-btn"
                    class="flex items-center gap-3 bg-indigo-600 hover:bg-indigo-500 pl-3 pr-5 py-2 rounded-full text-sm font-bold text-white transition-all active:scale-95 shadow-lg shadow-indigo-600/20">

                    <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-user text-[10px]"></i>
                    </div>

                    <span class="tracking-tight">
                        <?= explode(' ', session()->get('nama'))[0] ?>
                    </span>

                    <i class="fa-solid fa-chevron-down text-[10px] opacity-50 transition-transform duration-300"
                       id="profile-chevron"></i>
                </button>

                <div id="profile-menu"
                    class="hidden absolute right-0 mt-4 w-60 bg-[#020617]/90 backdrop-blur-2xl border border-white/10 rounded-[2rem] shadow-2xl overflow-hidden opacity-0 -translate-y-4 transition-all duration-300 z-[70]">

                    <div class="p-6 border-b border-white/5 bg-white/[0.02]">
                        <p class="text-sm font-black text-white uppercase tracking-tighter">
                            <?= session()->get('nama') ?>
                        </p>

                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>

                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                <?= ucwords(str_replace('_',' ', session()->get('role'))) ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-2">

                        <a href="<?= base_url('profile') ?>"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm text-gray-400 hover:bg-white/5 hover:text-white transition-all group">

                            <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-indigo-600/20 group-hover:text-indigo-400 transition-all">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>

                            <span class="font-bold">Profile</span>
                        </a>

                        <?php if (session()->get('role') == 'admin'): ?>

                            <a href="<?= base_url('dashboard') ?>"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm text-gray-400 hover:bg-white/5 hover:text-white transition-all group">

                                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-indigo-600/20 group-hover:text-indigo-400 transition-all">
                                    <i class="fa-solid fa-gauge-high"></i>
                                </div>

                                <span class="font-bold">Admin Panel</span>
                            </a>

                        <?php endif; ?>

                        <div class="h-[1px] bg-white/5 my-2 mx-4"></div>

                        <form action="<?= base_url('logout') ?>" method="POST">
                            <?= csrf_field() ?>

                            <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm text-red-400 hover:bg-red-500/10 transition-all group">

                                <div class="w-8 h-8 rounded-xl bg-red-500/5 flex items-center justify-center group-hover:bg-red-500/20 transition-all">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                </div>

                                <span class="font-bold">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>
</nav>


<!-- CART MODAL -->
<div id="cart-modal" class="fixed inset-0 z-[60] hidden">

    <div id="cart-overlay"
         class="absolute inset-0 bg-black/40 backdrop-blur-[6px] opacity-0 transition-opacity duration-300 ease-out">
    </div>

    <div id="cart-content"
         class="absolute right-0 top-0 h-full w-full max-w-md bg-[#0f172a] shadow-2xl translate-x-full transition-transform duration-500 border-l border-white/10 flex flex-col">

        <div class="p-6 border-b border-white/5 flex justify-between items-center">
            <h2 class="text-xl font-extrabold text-white uppercase tracking-tighter">
                Shopping <span class="text-indigo-500">Cart</span>
            </h2>

            <button id="close-cart"
                class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/5 text-gray-400 hover:text-white transition-all">

                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div id="cart-items" class="flex-grow overflow-y-auto p-6 space-y-4">
            <!-- DATA CART -->
        </div>

        <div class="p-8 bg-[#020617]/50 border-t border-white/5">
            <div class="flex justify-between mb-6">
                <span class="text-gray-400 text-sm font-semibold uppercase tracking-widest">
                    Total
                </span>

                <span id="cart-total" class="text-white font-black text-xl">
                    Rp 0
                </span>
            </div>

            <a href="<?= base_url('co') ?>"
               class="block text-center w-full bg-indigo-600 hover:bg-indigo-500 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-600/20">

                CHECKOUT
            </a>
        </div>
    </div>
</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | PROFILE MENU
    |--------------------------------------------------------------------------
    */

    const profileBtn = document.getElementById('profile-btn');
    const profileMenu = document.getElementById('profile-menu');
    const profileChevron = document.getElementById('profile-chevron');

    if (profileBtn) {

        profileBtn.addEventListener('click', (e) => {

            e.stopPropagation();

            profileMenu.classList.toggle('hidden');
            profileMenu.classList.toggle('opacity-0');
            profileMenu.classList.toggle('-translate-y-4');

            profileChevron.classList.toggle('rotate-180');
        });

        document.addEventListener('click', (e) => {

            if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {

                profileMenu.classList.add('hidden');
                profileMenu.classList.add('opacity-0');
                profileMenu.classList.add('-translate-y-4');

                profileChevron.classList.remove('rotate-180');
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    const cartBtn = document.getElementById('cart-btn');
    const cartModal = document.getElementById('cart-modal');
    const cartOverlay = document.getElementById('cart-overlay');
    const cartContent = document.getElementById('cart-content');
    const closeCart = document.getElementById('close-cart');


    if (cartBtn) {

        cartBtn.addEventListener('click', openCart);
    }

    if (closeCart) {

        closeCart.addEventListener('click', hideCart);
    }

    if (cartOverlay) {

        cartOverlay.addEventListener('click', hideCart);
    }


    function openCart()
    {
        cartModal.classList.remove('hidden');

        setTimeout(() => {

            cartOverlay.classList.add('opacity-100');
            cartContent.classList.remove('translate-x-full');

        }, 10);

        loadCart();
    }


    function hideCart()
    {
        cartOverlay.classList.remove('opacity-100');
        cartContent.classList.add('translate-x-full');

        setTimeout(() => {

            cartModal.classList.add('hidden');

        }, 300);
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY CART
    |--------------------------------------------------------------------------
    */

    function renderEmptyCart()
    {
        document.getElementById('cart-items').innerHTML = `
            <div class="text-center py-20 text-gray-500">
                <i class="fa-solid fa-cart-shopping text-4xl mb-4 opacity-30"></i>

                <p class="font-bold uppercase tracking-widest text-xs">
                    Keranjang Masih Kosong
                </p>
            </div>
        `;

        document.getElementById('cart-total').innerText = 'Rp 0';
        document.getElementById('cart-count').innerText = '0';
    }


    /*
    |--------------------------------------------------------------------------
    | LOAD CART
    |--------------------------------------------------------------------------
    */

    async function loadCart()
    {
        try {

            const response = await fetch("<?= base_url('cart/get') ?>");

            const result = await response.json();

            console.log(result);

            const container = document.getElementById('cart-items');

            /*
            |--------------------------------------------------------------------------
            | FIX BUG CART LANGSUNG ADA ISI
            |--------------------------------------------------------------------------
            */

            if (
                !result ||
                result.status === false ||
                !result.cart ||
                Object.keys(result.cart).length === 0
            ) {
                renderEmptyCart();
                return;
            }

            let html = '';
            let total = 0;
            let totalQty = 0;

            Object.entries(result.cart).forEach(([id, item]) => {

                total += item.harga * item.qty;
                totalQty += parseInt(item.qty);

                html += `
                    <div class="flex gap-4 items-center p-3 rounded-2xl bg-white/[0.02] border border-white/5">

                        <div class="w-16 h-16 bg-white/5 rounded-xl overflow-hidden">
                            <img src="<?= base_url('uploads/produk') ?>/${item.gambar}"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1">

                            <h3 class="text-sm font-bold text-white line-clamp-1">
                                ${item.nama_produk}
                            </h3>

                            <p class="text-indigo-400 text-xs font-black mt-1">
                                Rp ${Number(item.harga).toLocaleString('id-ID')}
                            </p>

                            <div class="flex items-center justify-between mt-3">

                                <div class="flex items-center gap-2">

                                    <button onclick="updateQty(${id}, ${item.qty - 1})"
                                        class="w-7 h-7 rounded-lg bg-white/5 hover:bg-white/10 text-xs">

                                        <i class="fa-solid fa-minus"></i>
                                    </button>

                                    <span class="text-sm font-bold min-w-[20px] text-center">
                                        ${item.qty}
                                    </span>

                                    <button onclick="updateQty(${id}, ${item.qty + 1})"
                                        class="w-7 h-7 rounded-lg bg-white/5 hover:bg-white/10 text-xs">

                                        <i class="fa-solid fa-plus"></i>
                                    </button>

                                </div>

                                <button onclick="removeItem(${id})"
                                    class="text-red-400 hover:text-red-300 text-xs">

                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;

            document.getElementById('cart-total').innerText =
                'Rp ' + total.toLocaleString('id-ID');

            document.getElementById('cart-count').innerText = totalQty;

        } catch (error) {

            console.log(error);

            renderEmptyCart();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE QTY
    |--------------------------------------------------------------------------
    */

    async function updateQty(id, qty)
    {
        if (qty < 1) {

            removeItem(id);
            return;
        }

        try {

            const response = await fetch("<?= base_url('cart/update') ?>", {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },

                body: `id=${id}&qty=${qty}`
            });

            const result = await response.json();

            if (result.status) {

                loadCart();
            }

        } catch (error) {

            console.log(error);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE ITEM
    |--------------------------------------------------------------------------
    */

    async function removeItem(id)
    {
        try {

            const response = await fetch("<?= base_url('cart/delete') ?>", {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },

                body: `id=${id}`
            });

            const result = await response.json();

            if (result.status) {

                loadCart();
            }

        } catch (error) {

            console.log(error);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | AUTO LOAD
    |--------------------------------------------------------------------------
    */

    document.addEventListener('DOMContentLoaded', () => {

        loadCart();
    });

</script>