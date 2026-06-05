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
    </style>
</head>
<body class="flex min-h-screen">

    <?php include 'template_admin/sidebar.php'; ?>


    <main class="flex-grow ml-72 p-10">

        <section class="mt-12 space-y-8">
            <h2 class="text-2xl font-black uppercase tracking-tighter">Member <span class="text-indigo-500">Database</span></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="stat-card p-6 rounded-[2rem] relative group">
                    <div class="absolute top-6 right-6 text-indigo-500 opacity-20 group-hover:opacity-100 transition">
                        <i class="fa-solid fa-crown text-2xl"></i>
                    </div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center font-black text-xl">
                            RK
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Rizky Kurniawan</h4>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-black">Elite Member</p>
                        </div>
                    </div>
                    <div class="space-y-3 pt-4 border-t border-white/5">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">Total Transaksi</span>
                            <span class="text-white font-bold">Rp 85.200k</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">Poin Loyalitas</span>
                            <span class="text-indigo-400 font-bold">1.250 PTS</span>
                        </div>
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
</script>
</html>