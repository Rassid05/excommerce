<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Tentang Kami | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            color: #f8fafc;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.05);
        }

        /* Animasi Melayang (Floating) untuk GIF Komputer */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        /* Animasi Aura Glowing Bergerak di Background */
        @keyframes pulseGlow {
            0%, 100% { transform: scale(1) translate(0px, 0px); opacity: 0.4; }
            50% { transform: scale(1.2) translate(20px, -20px); opacity: 0.6; }
        }
        .bg-glow-1 {
            animation: pulseGlow 8s ease-in-out infinite;
        }

        /* Pasang ini di dalam tag <style> halaman Anda */
        [data-aos] {
            pointer-events: none;
        }
        .aos-animate [data-aos] {
            pointer-events: auto;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #312e81; border-radius: 10px; }
    </style>
</head>
<body class="pb-20 relative">

    <!-- Ornamen Latar Belakang Finansial & Cyberpunk Aura -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[130px] bg-glow-1 pointer-events-none z-0"></div>
    <div class="absolute top-[40%] -left-20 w-[400px] h-[400px] bg-purple-600/10 rounded-full blur-[130px] bg-glow-1 pointer-events-none z-0" style="animation-delay: 2s;"></div>

    <?php include 'template_user/navbar.php'; ?>

    <!-- HERO SECTION TENTANG KAMI -->
    <header class="relative max-w-7xl mx-auto px-8 pt-20 pb-12 z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left transition-all duration-1000 transform translate-y-0 opacity-100">
                <p class="text-indigo-400 font-black tracking-[0.25em] uppercase text-xs tracking-widest animate-pulse">
                    <i class="fa-solid fa-microchip mr-2 animate-spin" style="animation-duration: 3s;"></i> Discover Our Identity
                </p>
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tighter uppercase leading-tight">
                    Membangun <span class="text-indigo-500 bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-500">Performa</span><br>Tanpa Batas
                </h1>
                <p class="text-gray-400 max-w-xl mx-auto lg:mx-0 text-sm md:text-base leading-relaxed">
                    BDS Computer hadir sebagai inkubator ekosistem komputasi mutakhir, menyediakan komponen hardware premium dan racikan PC spesifikasi tinggi untuk para profesional, kreator, dan antusias teknologi.
                </p>
            </div>

<div class="lg:col-span-5 flex justify-center z-10">
    <div class="relative w-full max-w-[350px] aspect-square animate-float flex items-center justify-center">
        
        <div class="absolute inset-0 bg-indigo-500/20 rounded-full blur-[60px] animate-pulse" style="animation-duration: 3s;"></div>
        
        <div class="w-full h-full rounded-[2.5rem] overflow-hidden border border-white/10 shadow-[0_0_40px_rgba(99,102,241,0.3)] relative z-10 pointer-events-none">
            <iframe 
                src="https://giphy.com/embed/CF2EtyRX2d9Sa9Hoj7" 
                width="100%" 
                height="100%" 
                style="position:absolute; top:0; left:0; transform: scale(1.05);" 
                frameBorder="0" 
                class="giphy-embed" 
                allowFullScreen>
            </iframe>
        </div>

    </div>
</div>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-8 space-y-24 relative z-10">

        <!-- STATISTIK PERFORMA TOKO -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-duration="800">
            <div class="glass-card p-8 rounded-[2rem] text-center group hover:scale-[1.03]">
                <h3 class="text-3xl md:text-4xl font-black text-white font-mono mb-1 transition-colors group-hover:text-indigo-400">100%</h3>
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Produk Original</p>
            </div>
            <div class="glass-card p-8 rounded-[2rem] text-center group hover:scale-[1.03]">
                <h3 class="text-3xl md:text-4xl font-black text-indigo-400 font-mono mb-1 transition-colors group-hover:text-white">1.5K+</h3>
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">PC Dirakit</p>
            </div>
            <div class="glass-card p-8 rounded-[2rem] text-center group hover:scale-[1.03]">
                <h3 class="text-3xl md:text-4xl font-black text-white font-mono mb-1 transition-colors group-hover:text-indigo-400">24/7</h3>
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Layanan Logistik</p>
            </div>
            <div class="glass-card p-8 rounded-[2rem] text-center group hover:scale-[1.03]">
                <h3 class="text-3xl md:text-4xl font-black text-indigo-400 font-mono mb-1 transition-colors group-hover:text-white">4.9</h3>
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Rating Kepuasan</p>
            </div>
        </section>

        <!-- VISI & MISI DENGAN LAYOUT DUA KOLOM -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-stretch">
            <div class="glass-card p-10 md:p-12 rounded-[2.5rem] flex flex-col justify-between border-l-4 border-l-indigo-500 hover:scale-[1.01]" data-aos="zoom-in-right" data-aos-duration="800">
                <div>
                    <div class="w-12 h-12 bg-indigo-600/10 border border-indigo-500/30 text-indigo-400 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-eye text-lg"></i>
                    </div>
                    <h2 class="text-2xl font-black uppercase tracking-tight mb-4">Visi Kami</h2>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Menjadi pionir penyedia infrastruktur hardware komputasi dan personal computer (PC) berkinerja tinggi yang andal, inovatif, dan terjangkau di Indonesia untuk mendukung akselerasi digital di era kecerdasan buatan.
                    </p>
                </div>
            </div>

            <div class="glass-card p-10 md:p-12 rounded-[2.5rem] flex flex-col justify-between border-l-4 border-l-purple-500 hover:scale-[1.01]" data-aos="zoom-in-left" data-aos-duration="800">
                <div>
                    <div class="w-12 h-12 bg-purple-600/10 border border-purple-500/30 text-purple-400 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-bullseye text-lg"></i>
                    </div>
                    <h2 class="text-2xl font-black uppercase tracking-tight mb-4">Misi Kami</h2>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-purple-400 text-[10px] mt-1.5"></i>
                            <span>Menjamin ketersediaan part komponen original bersertifikasi resmi pabrikan global.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-purple-400 text-[10px] mt-1.5"></i>
                            <span>Menghadirkan layanan integrasi rancangan hardware yang disesuaikan spesifik untuk kebutuhan industri kreatif dan komputasi intensif.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-purple-400 text-[10px] mt-1.5"></i>
                            <span>Mengedepankan transparansi rincian transaksi serta keamanan layanan gerbang pembayaran digital.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- PILAR UTAMA LAYANAN BDS COMPUTER -->
        <section class="space-y-10">
            <div class="text-center" data-aos="fade-up" data-aos-duration="600">
                <p class="text-indigo-400 font-black tracking-[0.2em] uppercase text-[10px] mb-2">Core Values</p>
                <h2 class="text-3xl font-black uppercase tracking-tight">Kenapa Harus <span class="text-indigo-500">BDS Computer</span>?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card p-8 rounded-[2.5rem] hover:border-indigo-500/50 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 text-indigo-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Garansi Resmi 100%</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Seluruh ekosistem hardware dilindungi jaminan garansi distributor resmi tanpa manipulasi part internal.
                    </p>
                </div>

                <div class="glass-card p-8 rounded-[2.5rem] hover:border-indigo-500/50 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 text-indigo-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-screwdriver-wrench text-xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Pengrajin Komponen Ahli</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Assembling PC dikerjakan dengan standar manajemen kabel premium serta pengujian stress-test ketat sebelum pengiriman.
                    </p>
                </div>

                <div class="glass-card p-8 rounded-[2.5rem] hover:border-indigo-500/50 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 text-indigo-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-truck-ramp-box text-xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Pengiriman Protektif</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Sistem packing menggunakan pelindung berlapis kayu esensial untuk menjamin sasis rig mendarat mulus tanpa cacat fisik.
                    </p>
                </div>
            </div>
        </section>

        <!-- CTA HUBUNGI KAMI -->
        <section class="glass-card rounded-[3rem] p-8 md:p-14 relative overflow-hidden text-center border border-indigo-500/20 shadow-2xl" data-aos="zoom-in" data-aos-duration="800">
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="relative max-w-xl mx-auto space-y-6">
                <h2 class="text-2xl md:text-4xl font-black uppercase tracking-tight">Butuh Konsultasi Rakitan Khusus?</h2>
                <p class="text-xs md:text-sm text-gray-400 leading-relaxed">
                    Arsitek sistem kami siap membantu memformulasikan racikan spesifikasi komputer yang paling optimal sesuai anggaran belanja dan performa yang Anda inginkan.
                </p>
                <div class="pt-4">
                    <a href="https://wa.me/6282294053620" target="_blank" 
                       class="inline-flex items-center gap-3 bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs tracking-wider uppercase px-8 py-4 rounded-2xl transition-all shadow-xl shadow-indigo-600/20 active:scale-[0.98] hover:scale-[1.02]">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        Hubungi Sistem Konsultan
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- AOS Animation Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS Animation
        AOS.init({
            once: true, // Animasi hanya berjalan sekali saat di-scroll down
            mirror: false
        });
    </script>
</body>
</html>