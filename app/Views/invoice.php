<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Invoice #<?= $pesanan['id'] ?> | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            color: #ffffff;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #1e1b4b; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen pb-20">

    <nav class="w-full px-8 py-6 flex justify-between items-center border-b border-white/5 bg-[#020617]/50 backdrop-blur-md sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/50">
                    <i class="fa-solid fa-microchip text-sm"></i>
                </div>
                <span class="text-xl font-extrabold tracking-tight uppercase">BDS<span class="text-indigo-500">Computer</span></span>
            </a>
        </div>
        <div class="text-xs text-gray-500 font-mono">Secure Invoice Gateway</div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 mt-12">
        <div class="glass-card rounded-[2.5rem] p-8 md:p-12 relative overflow-hidden shadow-2xl">
            
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="flex flex-col md:flex-row justify-between items-start gap-6 border-b border-white/5 pb-8 mb-8">
                <div>
                    <h1 class="text-3xl font-black tracking-tighter uppercase">Invoice <span class="text-indigo-500">Pesanan</span></h1>
                    <p class="text-sm font-mono text-gray-500 mt-2 tracking-wide">
                        ID TRANSAKSI: <span class="text-gray-300 font-bold">#INV-<?= $pesanan['id'] ?></span>
                    </p>
                </div>

                <div class="md:text-right w-full md:w-auto">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Status Pembayaran</p>
                    <?php 
                        $status = strtolower($pesanan['status_pesanan']);
                        if ($status == 'pending' || $status == 'belum bayar') {
                            echo '<span class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/30 text-amber-400 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-wider animate-pulse"><i class="fa-solid fa-clock text-[10px]"></i> Menunggu Pembayaran</span>';
                        } else if ($status == 'success' || $status == 'lunas') {
                            echo '<span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-wider"><i class="fa-solid fa-circle-check text-[10px]"></i> Lunas</span>';
                        } else {
                            echo '<span class="inline-flex items-center gap-2 bg-rose-500/10 border border-rose-500/30 text-rose-400 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-wider">'.esc($pesanan['status_pesanan']).'</span>';
                        }
                    ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-10">
                <div class="md:col-span-7 space-y-3">
                    <h2 class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Alamat Tujuan Pengiriman</h2>
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-6 flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-600/10 flex items-center justify-center text-indigo-400 shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white mb-1"><?= isset($pesanan['nama_penerima']) ? esc($pesanan['nama_penerima']) : 'Pelanggan BDS' ?></p>
                            <p class="text-sm text-gray-400 leading-relaxed"><?= esc($pesanan['alamat_pengiriman']) ?></p>
                            <p class="text-xs text-gray-500 font-mono mt-3"><i class="fa-brands fa-whatsapp mr-1 text-green-500"></i> <?= esc($pesanan['nomor_hp']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-5 space-y-3">
                    <h2 class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Kurir Logistik</h2>
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-6 flex items-center gap-4 h-[calc(100%-2rem)]">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-600/10 flex items-center justify-center text-indigo-400 shrink-0">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div>
                            <p class="text-xs font-black text-indigo-400 uppercase tracking-wider mb-0.5">J&T Express</p>
                            <p class="text-xs text-gray-500">Layanan Regulasi Logistik</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4 mb-10">
                <h2 class="text-[10px] font-black uppercase tracking-widest text-gray-500 ml-1">Rincian Item Kamar Belanja</h2>
                <div class="space-y-3 max-h-[240px] overflow-y-auto pr-2">
                    <?php foreach($detailPesanan as $item): ?>
                        <div class="flex gap-4 items-center bg-white/[0.02] border border-white/5 p-4 rounded-2xl">
                            <div class="w-14 h-14 bg-white/5 rounded-2xl border border-white/10 p-2 shrink-0">
                                <img src="<?= base_url('uploads/produk/' . $item['gambar']) ?>" class="w-full h-full object-contain" alt="<?= esc($item['nama_produk']) ?>">
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-sm font-bold text-white leading-tight"><?= esc($item['nama_produk']) ?></h4>
                                <p class="text-[10px] text-gray-500 mt-1">Jumlah barang: <span class="font-bold text-gray-300"><?= $item['jumlah'] ?>x</span></p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-sm font-bold font-mono text-gray-300">
                                    Rp <?= number_format($item['harga_saat_beli'] * $item['jumlah'], 0, ",", ".") ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="border-t border-white/5 pt-6 space-y-4 mb-8">
                <?php 
                    $subtotalVal = 0;
                    foreach($detailPesanan as $item){
                        $subtotalVal += ($item['harga_saat_beli'] * $item['jumlah']);
                    }
                    
                    $ongkirVal = isset($pesanan['ongkir']) ? (int)$pesanan['ongkir'] : (int)($pesanan['total_harga'] - ($subtotalVal * 1.11));
                    if($ongkirVal < 0) { $ongkirVal = 0; }

                    $ppnVal = $subtotalVal * 0.02;
                    $grandTotalVal = (int)$pesanan['total_harga'];
                ?>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-semibold text-gray-300 font-mono">Rp <?= number_format($subtotalVal, 0, ",", ".") ?></span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pajak (PPN 2%)</span>
                    <span class="font-semibold text-gray-300 font-mono">Rp <?= number_format($ppnVal, 0, ",", ".") ?></span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Ongkos Kirim (J&T)</span>
                    <span class="font-semibold text-gray-300 font-mono">Rp <?= number_format($ongkirVal, 0, ",", ".") ?></span>
                </div>

                <div class="flex justify-between pt-5 border-t border-white/5 items-center">
                    <span class="text-base font-black uppercase tracking-tight">Grand Total Pembayaran</span>
                    <span class="text-2xl font-black text-indigo-500 font-mono">Rp <?= number_format($grandTotalVal, 0, ",", ".") ?></span>
                </div>
            </div>

            <?php if ($status == 'pending' || $status == 'belum bayar') : ?>
                <div class="border-t-2 border-dashed border-white/10 pt-4 mt-8">
                    
                    <?php 
                        $dbMethod = isset($pembayaran['metode_pembayaran']) ? strtoupper($pembayaran['metode_pembayaran']) : 'BCA';
                        
                        $selectedBankKey = 'BCA';
                        if (strpos($dbMethod, 'MANDIRI') !== false) { $selectedBankKey = 'MANDIRI'; }
                        elseif (strpos($dbMethod, 'BRI') !== false)  { $selectedBankKey = 'BRI'; }
                        elseif (strpos($dbMethod, 'BNI') !== false)  { $selectedBankKey = 'BNI'; }
                    ?>

                    <input type="hidden" id="active-bank-key" value="<?= $selectedBankKey ?>">

                    <div class="bg-indigo-600/5 border border-indigo-500/20 rounded-3xl p-6 md:p-8 space-y-6">
                        <div class="flex items-center justify-between border-b border-white/5 pb-4">
                            <div class="flex items-center gap-3">
                                <div id="bank-badge" class="w-16 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-xs tracking-tighter">
                                    -
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Metode Pembayaran Sesuai Database</p>
                                    <p id="bank-full-name" class="text-sm font-black text-white">Loading...</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-mono bg-white/5 px-2 py-1 rounded text-gray-400">Verifikasi Manual</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Nomor Rekening Tujuan</p>
                                <div class="flex items-center gap-3 bg-white/5 px-4 py-3 rounded-xl border border-white/5">
                                    <span id="norek-text" class="font-mono font-bold text-base tracking-wider text-indigo-400">-</span>
                                    <button onclick="salinNorek()" class="text-xs text-gray-400 hover:text-white transition ml-auto flex items-center gap-1 bg-white/5 px-2.5 py-1 rounded-lg border border-white/5 active:scale-95">
                                        <i class="fa-solid fa-copy"></i> Salin
                                    </button>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Atas Nama Pemilik Rekening</p>
                                <div class="bg-white/5 px-4 py-3 rounded-xl border border-white/5 h-[46px] flex items-center">
                                    <span class="text-sm font-black text-white uppercase tracking-wide">BDS COMPUTER OFFICIAL</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/[0.02] border border-white/5 rounded-2xl p-4 text-xs text-gray-400 space-y-2">
                            <p class="font-bold text-white"><i class="fa-solid fa-circle-info text-indigo-400 mr-1"></i> Instruksi Transfer:</p>
                            <ol class="list-decimal list-inside space-y-1 ml-1 text-gray-400">
                                <li>Buka aplikasi M-Banking atau kunjungi gerai ATM terdekat.</li>
                                <li>Kirimkan dana pas senilai <span class="text-indigo-400 font-mono font-bold">Grand Total</span> ke rekening <span id="instruksi-bank-name" class="text-white font-bold">-</span> di atas.</li>
                                <li>Ambil foto struk fisik atau simpan screenshot bukti transfer digital Anda.</li>
                                <li>Tekan tombol hijau WhatsApp di bawah ini untuk mengirim resi bukti pelunasan ke Admin.</li>
                            </ol>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a id="btn-whatsapp" 
                           href="#" 
                           target="_blank"
                           class="w-full bg-green-600 hover:bg-green-500 text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-lg shadow-green-600/20 active:scale-[0.98] flex items-center justify-center gap-3 text-sm tracking-wide uppercase">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            KONFIRMASI BUKTI TRANSFER VIA WHATSAPP
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="mt-10 text-center bg-emerald-500/5 border border-emerald-500/20 p-6 rounded-3xl">
                    <p class="text-sm font-bold text-emerald-400 uppercase tracking-widest">
                        <i class="fa-solid fa-check-double mr-2"></i>Transaksi Selesai & Berhasil Divalidasi
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Barang Anda sedang disiapkan untuk dikirim melalui armada logistik J&T Express.</p>
                </div>
            <?php endif; ?>

        </div>

        <div class="mt-8 flex justify-center">

                <a href="<?= base_url('/profile') ?>" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white transition-all duration-200 text-sm font-semibold tracking-wide active:scale-95 shadow-lg shadow-indigo-600/20">
                    <i class="fa-solid fa-house text-xs"></i>
                    Masuk ke profile
                </a>
        </div>
        
    </main>

    <script>
        const dataBank = {
            BCA: {
                shortName: "BCA",
                fullName: "Bank Central Asia (BCA)",
                norek: "8005214432"
            },
            MANDIRI: {
                shortName: "MANDIRI",
                fullName: "Bank Mandiri",
                norek: "1060017855421"
            },
            BRI: {
                shortName: "BRI",
                fullName: "Bank Rakyat Indonesia (BRI)",
                norek: "002101004512530"
            },
            BNI: {
                shortName: "BNI",
                fullName: "Bank Negara Indonesia (BNI)",
                norek: "0234551982"
            }
        };

        function inisialisasiBank() {
            const activeKeyEl = document.getElementById('active-bank-key');
            if(!activeKeyEl) return;

            const pilihan = activeKeyEl.value;
            const bank = dataBank[pilihan] || dataBank.BCA;

            document.getElementById('bank-badge').innerText = bank.shortName;
            document.getElementById('bank-full-name').innerText = bank.fullName;
            document.getElementById('norek-text').innerText = bank.norek;
            document.getElementById('instruksi-bank-name').innerText = bank.shortName;

            const invoiceId = "<?= $pesanan['id'] ?>";
            const encodedText = encodeURIComponent(`Halo BDS Computer, saya ingin konfirmasi pembayaran melalui ${bank.fullName} untuk Invoice #INV-${invoiceId}`);
            document.getElementById('btn-whatsapp').setAttribute('href', `https://wa.me/6282294053620?text=${encodedText}`);
        }

        function salinNorek() {
            const textToCopy = document.getElementById('norek-text').innerText;
            navigator.clipboard.writeText(textToCopy).then(() => {
                alert('Nomor rekening ' + textToCopy + ' berhasil disalin ke clipboard!');
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        }

        window.addEventListener('DOMContentLoaded', () => {
            inisialisasiBank();
        });
    </script>
</body>
</html>