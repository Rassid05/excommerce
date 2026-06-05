<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Login | BDS Computer</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            overflow: hidden;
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
            width: 500px;
            height: 500px;
            background: rgba(99, 102, 241, 0.15);
            border-radius: 9999px;
            z-index: -1;
            animation: float 20s infinite alternate ease-in-out;
            will-change: transform;
        }

        @keyframes float {
            0% { transform: translate(-10%, -10%); }
            100% { transform: translate(20%, 20%); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-reveal {
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .glass-login {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glow:focus {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15);
            background: rgba(255, 255, 255, 0.07);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="animated-bg">
        <div class="orb"></div>
        <div class="orb bottom-0 right-0 opacity-20" style="animation-delay: -5s; background: rgba(168, 85, 247, 0.3);"></div>
    </div>

    <div class="glass-login w-full max-w-[450px] rounded-[3rem] p-10 md:p-14 relative animate-reveal">
        
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/40 mb-6 transition-transform hover:scale-110 duration-500">
                <i class="fa-solid fa-shield-halved text-2xl text-white"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight uppercase text-white">BDS <span class="text-indigo-500">Computer</span></h1>
            <p class="text-gray-400 text-sm mt-3 font-medium text-center">Masuk ke akun anda untuk berbelanja.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 text-red-400 text-sm font-bold">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <form action="<?= base_url('login/process') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>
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

            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-1 group-focus-within:text-indigo-400 transition-colors">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-5 flex items-center text-gray-500 group-focus-within:text-indigo-400 transition-colors">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="passwordInput" placeholder="••••••••" 
                        class="input-glow w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-14 pr-14 text-sm text-white focus:outline-none focus:border-indigo-500 transition-all duration-300 placeholder-gray-600" required>
                    
                    <button type="button" onclick="togglePassword('passwordInput', 'toggleIcon')" class="absolute inset-y-0 right-5 flex items-center text-gray-500 hover:text-white transition-colors">
                        <i id="toggleIcon" class="fa-solid fa-eye-slash"></i>
                    </button>
                </div>
                <!-- <div class="flex justify-end mt-3">
                    <a href="#" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition-colors">Lupa password?</a>
                </div> -->
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-600/20 active:scale-[0.97] flex items-center justify-center gap-3 group">
                <span>Login</span>
                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>
        </form>

        <div class="flex items-center my-8">
            <div class="flex-grow h-[1px] bg-white/10"></div>
            <span class="mx-4 text-[10px] text-gray-500 font-black uppercase tracking-widest">Atau</span>
            <div class="flex-grow h-[1px] bg-white/10"></div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <button class="bg-white/5 border border-white/10 py-3 rounded-2xl flex items-center justify-center gap-2 hover:bg-white/10 hover:border-white/30 transition-all duration-300 group">
                <i class="fa-brands fa-google text-white text-sm group-hover:text-indigo-400 transition-colors"></i>
                <span class="text-xs font-bold text-white">Google</span>
            </button>
            <button class="bg-white/5 border border-white/10 py-3 rounded-2xl flex items-center justify-center gap-2 hover:bg-white/10 hover:border-white/30 transition-all duration-300 group">
                <i class="fa-brands fa-apple text-white text-sm group-hover:text-indigo-400 transition-colors"></i>
                <span class="text-xs font-bold text-white">Apple</span>
            </button>
        </div>

        <p class="text-center text-gray-400 text-xs mt-10 font-medium">
            Belum punya akun? <a href="<?= base_url('register') ?>" class="text-indigo-400 font-extrabold hover:text-indigo-300 transition-colors ml-1 border-b border-indigo-400/20 pb-0.5">Daftar</a>
        </p>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>