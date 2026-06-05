<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Register | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            overflow-x: hidden;
            color: #ffffff;
        }

        .animated-bg {
            background: radial-gradient(circle at 50% 50%, #1e1b4b 0%, #020617 100%);
            position: fixed;
            width: 100vw;
            height: 100vh;
            z-index: -1;
        }

        .orb {
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 9999px;
            z-index: -1;
            animation: float 25s infinite alternate ease-in-out;
            will-change: transform;
        }

        @keyframes float {
            0% { transform: translate(-10%, -10%) scale(1); }
            100% { transform: translate(20%, 20%) scale(1.1); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-reveal {
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glow:focus {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15);
            background: rgba(255, 255, 255, 0.07);
        }

        /* Hide default checkbox */
        .custom-checkbox:checked + .check-icon {
            opacity: 1;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen py-12 px-6">

    <div class="animated-bg">
        <div class="orb"></div>
        <div class="orb bottom-0 right-0 opacity-20" style="animation-delay: -7s; background: rgba(139, 92, 246, 0.2);"></div>
    </div>

    <div class="glass-card w-full max-w-[550px] rounded-[3rem] p-10 md:p-14 relative animate-reveal">
        
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/40 mb-6 transition-transform hover:scale-110 duration-500">
                <i class="fa-solid fa-user-plus text-2xl text-white"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight uppercase text-white">DAFTARKAN <span class="text-indigo-500">AKUNMU</span></h1>
            <p class="text-gray-400 text-sm mt-3 font-medium text-center">Buat akun untuk mulai merakit pc impianmu</p>
        </div>

       <form action="<?= base_url('register/process') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>
            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-1 group-focus-within:text-indigo-400 transition-colors">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-5 flex items-center text-gray-500 group-focus-within:text-indigo-400 transition-colors">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" 
                        class="input-glow w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-14 pr-6 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all duration-300 placeholder-gray-600" required>
                </div>
            </div>

            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-1 group-focus-within:text-indigo-400 transition-colors">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-5 flex items-center text-gray-500 group-focus-within:text-indigo-400 transition-colors">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" placeholder="nama@email.com" 
                        class="input-glow w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-14 pr-6 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all duration-300 placeholder-gray-600" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="group">
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-1 group-focus-within:text-indigo-400 transition-colors">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="regPass" placeholder="••••••••" 
                            class="input-glow w-full bg-white/5 border border-white/10 rounded-2xl py-4 px-6 pr-12 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all duration-300 placeholder-gray-600" required>
                        <button type="button" onclick="togglePass('regPass', 'eyeReg')" class="absolute inset-y-0 right-4 flex items-center text-gray-500 hover:text-white transition-colors">
                            <i id="eyeReg" class="fa-solid fa-eye-slash text-xs"></i>
                        </button>
                    </div>
                </div>
                <div class="group">
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-1 group-focus-within:text-indigo-400 transition-colors">Confirm</label>
                    <div class="relative">
                        <input type="password" name="confirm_password" id="confirmPass" placeholder="••••••••" 
                            class="input-glow w-full bg-white/5 border border-white/10 rounded-2xl py-4 px-6 pr-12 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all duration-300 placeholder-gray-600" required>
                        <button type="button" onclick="togglePass('confirmPass', 'eyeConfirm')" class="absolute inset-y-0 right-4 flex items-center text-gray-500 hover:text-white transition-colors">
                            <i id="eyeConfirm" class="fa-solid fa-eye-slash text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-start gap-3 py-2">
                <div class="relative flex items-center mt-1">
                    <input type="checkbox" name="terms" class="custom-checkbox w-5 h-5 rounded-lg border-white/10 bg-white/5 checked:bg-indigo-600 transition-all cursor-pointer appearance-none border-2">
                    <i class="fa-solid fa-check check-icon absolute text-[10px] text-white opacity-0 pointer-events-none left-1.5 transition-opacity"></i>
                </div>
                <p class="text-[11px] text-gray-400 leading-relaxed font-medium">
                    Saya menyetujui <a href="#" class="text-indigo-400 font-bold hover:text-indigo-300 transition-colors">Syarat & Ketentuan</a> serta Kebijakan Privasi.
                </p>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-600/20 active:scale-[0.97] flex items-center justify-center gap-3 group">
                <span>Daftar Akun</span>
                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>
        </form>

        <p class="text-center text-gray-400 text-xs mt-10 font-medium">
            Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-indigo-400 font-extrabold hover:text-indigo-300 transition-colors ml-1 border-b border-indigo-400/20 pb-0.5">Masuk di sini</a>
        </p>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>

</body>
</html>