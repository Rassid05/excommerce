<section class="px-8 max-w-7xl mx-auto mb-16">

    <div class="flex gap-3 overflow-x-auto pb-4">

    <button
        onclick="filterKategori('all', this)"
        class="category-btn bg-indigo-600 px-5 py-2 rounded-2xl text-white font-bold whitespace-nowrap transition">

        Semua

    </button>

    <?php foreach($kategori as $item) : ?>

    <button
        onclick="filterKategori('<?= $item['id'] ?>', this)"
        class="category-btn px-5 py-2 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold whitespace-nowrap transition">

        <?= esc($item['nama_kategori']) ?>

    </button>

    <?php endforeach; ?>

</div>

</section>