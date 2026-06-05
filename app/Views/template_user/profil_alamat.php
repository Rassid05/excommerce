<div class="lg:col-span-4 space-y-6">
                <div class="glass-card rounded-[2.5rem] p-8 text-center">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <div class="w-full h-full rounded-full bg-gradient-to-tr from-indigo-600 to-purple-500 p-1">
                            <div class="w-full h-full rounded-full bg-[#0f172a] flex items-center justify-center overflow-hidden">
                                <i class="fa-solid fa-user text-4xl text-indigo-500"></i>
                            </div>
                        </div>
                        <button class="absolute bottom-1 right-1 bg-indigo-600 w-8 h-8 rounded-full border-4 border-[#0f172a] flex items-center justify-center text-xs text-white">
                            <i class="fa-solid fa-camera"></i>
                        </button>
                    </div>
                    <h2 class="text-xl font-black uppercase tracking-tight"><?= session()->get('nama') ?></h2>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mt-1"><?= session()->get('role') ?></p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-8 pt-8 border-t border-white/5">
                        <div>
                            <p class="text-xl font-black text-white font-mono">12</p>
                            <p class="text-[10px] text-gray-500 uppercase font-black">Pesanan</p>
                        </div>
                        <div>
                            <p class="text-xl font-black text-indigo-500 font-mono">850</p>
                            <p class="text-[10px] text-gray-500 uppercase font-black">Points</p>
                        </div>
                    </div>
                </div>

                <!-- <div class="glass-card rounded-[2rem] p-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-black uppercase tracking-widest">Alamat Utama</h3>
                        <button class="text-indigo-500 text-xs font-bold hover:underline">Ubah</button>
                    </div>
                    <div class="flex gap-4">
                        <i class="fa-solid fa-location-dot text-indigo-500 mt-1"></i>
                        <p class="text-sm text-gray-400 leading-relaxed">
                            Jl. Gatot Subroto No. 123, Medan Helvetia, Kota Medan, Sumatera Utara 20123
                        </p>
                    </div>
                </div> -->
            </div>