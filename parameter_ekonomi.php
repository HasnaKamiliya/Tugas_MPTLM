<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PetroManage | Parameter Ekonomi</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: "#9D0208",       
              "primary-light": "#FFF0F0", 
              surface: "#F9FAFB",       
            },
            fontFamily: {
              sans: ['Inter', 'sans-serif'],
            }
          }
        }
      }
    </script>

    <style>
        body { background-color: #F9FAFB; }
        .material-symbols-outlined { vertical-align: middle; }
        
        /* Sidebar CSS */
        .sidebar-collapsed { width: 5rem !important; }
        .sidebar-collapsed .sidebar-text { opacity: 0; display: none; }
        
        /* Main Content CSS */
        .content-expanded { margin-left: 16rem !important; }
        .content-collapsed { margin-left: 5rem !important; }

        /* Kustomisasi Input Focus Maroon */
        input:focus, select:focus {
            border-color: #9B2226 !important;
            box-shadow: 0 0 0 4px rgba(155, 34, 38, 0.1) !important;
            background-color: #ffffff !important;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 overflow-x-hidden">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="mainContent" class="pt-28 pb-12 px-8 transition-all duration-300 content-collapsed min-h-screen">
        
        <div class="mb-8 flex items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Parameter Ekonomi</h1>
                <p class="text-sm text-gray-500 mt-1">Atur besaran investasi awal dan variabel makro ekonomi lapangan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-gray-50 flex items-center gap-3">
                    <span class="material-symbols-outlined text-gray-400">account_balance</span>
                    <h2 class="text-lg font-bold text-gray-800">Data Investasi Awal</h2>
                </div>
                
                <div class="p-8 space-y-6 flex-1">
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-600">Investasi Capital / CAPEX</label>
                        <input id="input-capex" type="number" placeholder="Contoh: 13000000" class="w-full bg-gray-50 border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 transition-all text-sm">
                        <p class="text-xs text-gray-400 mt-2">*Nilai CAPEX ini akan digunakan untuk perhitungan depresiasi.</p>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-600">Investasi Non-Capital</label>
                        <input id="input-non-capex" type="number" placeholder="Contoh: 8000000" class="w-full bg-gray-50 border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 transition-all text-sm">
                    </div>

                    <div class="pt-6 border-t border-dashed border-gray-200">
                        <label class="block mb-2 text-sm font-bold text-primary">Total Investasi Keseluruhan</label>
                        <div class="relative">
                            <!-- <span class="absolute left-4 top-3 text-gray-500 font-bold">$</span> -->
                            <input id="input-total" type="text" placeholder="0" readonly class="w-full bg-primary-light/30 border-transparent text-primary font-bold rounded-xl pl-5 py-3 text-lg cursor-not-allowed outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-gray-50 flex items-center gap-3">
                    <span class="material-symbols-outlined text-gray-400">analytics</span>
                    <h2 class="text-lg font-bold text-gray-800">Parameter Ekonomi</h2>
                </div>
                
                <div class="p-8 space-y-6 flex-1">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Metode Depresiasi</label>
                            <select class="w-full bg-gray-50 border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 transition-all text-sm appearance-none">
                                <option>Garis Lurus (Straight Line)</option>
                                <option>Saldo Menurun (Declining)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Umur Proyek</label>
                            <div class="relative">
                                <input type="number" placeholder="30" class="w-full bg-gray-50 border-gray-200 placeholder-gray-400 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                                <span class="absolute right-4 top-3 text-sm text-gray-400">Tahun</span>
                            </div>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Laju Decline Produksi</label>
                            <div class="relative">
                                <input type="number" placeholder="0" class="w-full bg-gray-50 border-gray-200 placeholder-gray-400 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                                <span class="absolute right-4 top-3 text-sm text-gray-400">%/Tahun</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">OPEX Tahunan Base</label>
                            <div class="relative">
                                <input type="number" placeholder="380000" class="w-full bg-gray-50 border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 transition-all text-sm">
                                <span class="absolute right-4 top-3 text-sm text-gray-400">USD</span>
                            </div>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Tarif Pajak Kontraktor</label>
                            <div class="relative">
                                <input type="number" placeholder="25" class="w-full bg-gray-50 border-gray-200 text-gray-500 placeholder-gray-400 rounded-xl px-4 py-3 transition-all text-sm">
                                <span class="absolute right-4 top-3 text-sm text-gray-400">%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex justify-end gap-4 mt-8">
            <button class="bg-gray-200 px-6 py-3 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-300 transition-colors">
                Reset Parameter
            </button>
            <button id="btnSimpan" class="bg-primary hover:bg-[#7a1a1e] text-white px-8 py-3 rounded-xl font-bold text-sm shadow-md shadow-primary/20 transition-all active:scale-95 flex items-center gap-2">
                Simpan Parameter
            </button>
        </div>

    </main>

    <script>
        // Logika Sidebar Buka-Tutup
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleIcon = toggleBtn.querySelector('span');

        let isCollapsed = true;

        toggleBtn.addEventListener('click', () => {
            isCollapsed = !isCollapsed;
            if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.remove('content-expanded');
                mainContent.classList.add('content-collapsed');
                toggleIcon.innerText = 'menu';
            } else {
                sidebar.classList.remove('sidebar-collapsed');
                mainContent.classList.remove('content-collapsed');
                mainContent.classList.add('content-expanded');
                toggleIcon.innerText = 'menu_open';
            }
        });

        // Logika UI Frontend: Kalkulasi Total Investasi Real-time
        const capexInput = document.getElementById('input-capex');
        const nonCapexInput = document.getElementById('input-non-capex');
        const totalInput = document.getElementById('input-total');

        function hitungTotal() {
            const capex = parseFloat(capexInput.value) || 0;
            const nonCapex = parseFloat(nonCapexInput.value) || 0;
            const total = capex + nonCapex;
            
            // Format angka dengan koma (ribu/juta)
            totalInput.value = total > 0 ? total.toLocaleString('en-US') : '';
        }

        capexInput.addEventListener('input', hitungTotal);
        nonCapexInput.addEventListener('input', hitungTotal);

        // Efek UI saat klik tombol Simpan
        const btnSimpan = document.getElementById('btnSimpan');
        btnSimpan.addEventListener('click', () => {
            const originalText = btnSimpan.innerHTML;
            btnSimpan.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">sync</span> Menyimpan...';
            btnSimpan.classList.add('opacity-80');
            
            // Simulasi proses nyimpen (frontend aja)
            setTimeout(() => {
                btnSimpan.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span> Tersimpan!';
                btnSimpan.classList.remove('bg-primary', 'hover:bg-[#7a1a1e]');
                btnSimpan.classList.add('bg-green-600', 'hover:bg-green-700');
                
                setTimeout(() => {
                    btnSimpan.innerHTML = originalText;
                    btnSimpan.classList.remove('bg-green-600', 'hover:bg-green-700');
                    btnSimpan.classList.add('bg-primary', 'hover:bg-[#7a1a1e]');
                    btnSimpan.classList.remove('opacity-80');
                }, 2000);
            }, 800);
        });
    </script>
</body>
</html>