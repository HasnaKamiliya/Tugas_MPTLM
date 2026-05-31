<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>PetroManage | Analisis Sensitivitas</title>
    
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
        
        /* Layout CSS */
        .sidebar-collapsed { width: 5rem !important; }
        .sidebar-collapsed .sidebar-text { opacity: 0; display: none; }
        .content-expanded { margin-left: 16rem !important; }
        .content-collapsed { margin-left: 5rem !important; }

        input:focus, select:focus {
            border-color: #9B2226 !important;
            box-shadow: 0 0 0 4px rgba(155, 34, 38, 0.1) !important;
            background-color: #ffffff !important;
        }

        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 overflow-x-hidden">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main id="mainContent" class="pt-28 pb-12 px-8 transition-all duration-300 content-collapsed min-h-screen">
        
        <div class="mb-8 flex items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Analisis Sensitivitas</h1>
                <p class="text-sm text-gray-500 mt-1">Uji ketahanan kelayakan ekonomi (NPV) terhadap perubahan parameter utama.</p>
            </div>
        </div>

        <!-- GRID UTAMA: Menyandingkan Kontrol, Kurva, dan Tabel -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- 1. KONTROL SKENARIO (Kiri) -->
            <!-- Dibuat h-full agar otomatis mengimbangi dan meratakan baris Grid -->
            <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full z-20">
                <div class="px-6 py-5 border-b border-gray-50 flex items-center gap-3">
                    <h2 class="text-lg font-bold text-gray-800">Kontrol Skenario</h2>
                </div>
                
                <div class="p-6 space-y-5 flex-1 flex flex-col justify-between">
                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-600">Pilih Parameter Uji</label>
                        <div class="relative">
                            <select id="paramSelect" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 appearance-none transition-all text-sm font-medium">
                                <option value="Harga Minyak">Harga Minyak (USD/bbl)</option>
                                <option value="OPEX">OPEX Tahunan (USD)</option>
                                <option value="CAPEX">Investasi Awal / CAPEX (USD)</option>
                                <option value="Decline Rate">Decline Rate (%)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Batas Bawah</label>
                            <input id="inputBawah" type="number" placeholder="Contoh: 20" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-gray-600">Batas Atas</label>
                            <input id="inputAtas" type="number" placeholder="Contoh: 80" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-600">Rentang Langkah (Step)</label>
                        <input id="inputStep" type="number" placeholder="Contoh: 10" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl px-4 py-3 transition-all text-sm">
                    </div>

                    <div class="pt-4 mt-2 border-t border-gray-100">
                        <button id="btnJalankan" class="w-full bg-primary hover:bg-[#7a1a1e] text-white px-6 py-3.5 rounded-xl font-bold text-sm shadow-md shadow-primary/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">play_arrow</span>
                            Jalankan Simulasi
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. KURVA SENSITIVITAS NPV (Kanan Atas) -->
            <!-- Dibuat h-full dan dipindahkan sejajar kolom Kontrol Skenario -->
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-6 flex flex-col h-full relative">
                
                <!-- Overlay Khusus Kurva -->
                <div id="overlayKosong1" class="absolute inset-0 bg-gray-50/90 backdrop-blur-sm z-10 flex flex-col items-center justify-center transition-opacity duration-300">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center mb-4 text-gray-300">
                        <span class="material-symbols-outlined text-4xl">auto_graph</span>
                    </div>
                    <p class="text-gray-500 font-medium">Tentukan parameter di panel kiri dan klik</p>
                    <p class="text-gray-800 font-bold">"Jalankan Simulasi"</p>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Kurva Sensitivitas NPV</h2>
                        <p class="text-sm text-gray-500 mt-1">Pergerakan Net Present Value (@10%)</p>
                    </div>
                    <span id="labelParameter" class="bg-primary-light text-primary px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wide">
                        Harga Minyak
                    </span>
                </div>
                
                <!-- flex-1 agar grafiknya memuai mengisi ruang kosong yang ditinggalkan Kontrol Skenario -->
                <div class="flex-1 min-h-[250px] w-full relative">
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-40">
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-400 w-full h-0 border-dashed"></div> 
                        <div class="border-t border-gray-200 w-full h-0"></div>
                        <div class="border-t border-gray-200 w-full h-0"></div>
                    </div>
                    
                    <div class="absolute inset-0 px-4">
                        <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 800 200">
                            <path d="M0,180 L130,150 L260,110 L390,70 L520,30 L650,-10 L800,-50" fill="none" stroke="#9B2226" stroke-linecap="round" stroke-width="4"></path>
                            <circle cx="130" cy="150" fill="#ffffff" r="5" stroke="#9B2226" stroke-width="3"></circle>
                            <circle cx="260" cy="110" fill="#ffffff" r="5" stroke="#9B2226" stroke-width="3"></circle>
                            <circle cx="390" cy="70" fill="#ffffff" r="5" stroke="#9B2226" stroke-width="3"></circle>
                            <circle cx="520" cy="30" fill="#ffffff" r="5" stroke="#9B2226" stroke-width="3"></circle>
                            <circle cx="650" cy="-10" fill="#ffffff" r="5" stroke="#9B2226" stroke-width="3"></circle>
                        </svg>
                    </div>
                    
                    <div class="absolute left-[360px] top-[20px] bg-gray-800 text-white p-3 rounded-xl shadow-lg text-xs pointer-events-none">
                        <p class="font-bold text-gray-300 mb-0.5">Parameter: 50</p>
                        <p class="text-white text-sm font-bold">NPV: $12.4M</p>
                    </div>
                </div>
            </div>

            <!-- 3. TABEL RINGKASAN (Kanan Bawah) -->
            <!-- Dibuat col-start-2 agar posisinya otomatis di bawah Kurva dan meratakan ruang kosong Kiri -->
            <div class="lg:col-span-2 lg:col-start-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden relative">
                
                <!-- Overlay Khusus Tabel -->
                <div id="overlayKosong2" class="absolute inset-0 bg-gray-50/90 backdrop-blur-sm z-10 transition-opacity duration-300"></div>

                <div class="overflow-x-auto custom-scrollbar max-h-64">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 z-0 shadow-sm">
                            <tr>
                                <th class="p-4 border-b border-gray-100">Nilai Parameter Uji</th>
                                <th class="p-4 border-b border-gray-100 text-right">NPV (@10%)</th>
                                <th class="p-4 border-b border-gray-100 text-center">Status Kelayakan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-50">
                            <tr class="hover:bg-primary-light/10 transition-colors">
                                <td class="p-4">20.00</td>
                                <td class="p-4 text-right text-red-600">-$5,230,000</td>
                                <td class="p-4 text-center"><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">Tidak Layak</span></td>
                            </tr>
                            <tr class="hover:bg-primary-light/10 transition-colors">
                                <td class="p-4">30.00</td>
                                <td class="p-4 text-right text-gray-800">-$1,100,000</td>
                                <td class="p-4 text-center"><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">Tidak Layak</span></td>
                            </tr>
                            <tr class="bg-primary-light/20 border-l-4 border-primary">
                                <td class="p-4 font-bold text-primary flex items-center gap-2">40.00 <span class="text-[10px] bg-primary text-white px-2 py-0.5 rounded">Base Case</span></td>
                                <td class="p-4 text-right text-green-600 font-bold">+$8,450,000</td>
                                <td class="p-4 text-center"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Layak</span></td>
                            </tr>
                            <tr class="hover:bg-primary-light/10 transition-colors">
                                <td class="p-4">50.00</td>
                                <td class="p-4 text-right text-green-600">+$12,400,000</td>
                                <td class="p-4 text-center"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Layak</span></td>
                            </tr>
                            <tr class="hover:bg-primary-light/10 transition-colors">
                                <td class="p-4">60.00</td>
                                <td class="p-4 text-right text-green-600">+$18,920,000</td>
                                <td class="p-4 text-center"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Layak</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <script>
        // Logika Sidebar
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

        // Logika Interaksi Panel Sensitivitas
        const btnJalankan = document.getElementById('btnJalankan');
        const overlayKosong1 = document.getElementById('overlayKosong1');
        const overlayKosong2 = document.getElementById('overlayKosong2');
        const paramSelect = document.getElementById('paramSelect');
        const labelParameter = document.getElementById('labelParameter');

        btnJalankan.addEventListener('click', () => {
            // Ubah tombol jadi loading
            const originalText = btnJalankan.innerHTML;
            btnJalankan.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">sync</span> Memproses...';
            btnJalankan.classList.add('opacity-80');

            // Simulasi proses komputasi 1 detik
            setTimeout(() => {
                // Hapus efek blur/overlay dari grafik dan tabel
                overlayKosong1.style.opacity = '0';
                overlayKosong2.style.opacity = '0';
                setTimeout(() => {
                    overlayKosong1.classList.add('hidden');
                    overlayKosong2.classList.add('hidden');
                }, 300);

                // Kembalikan tombol
                btnJalankan.innerHTML = originalText;
                btnJalankan.classList.remove('opacity-80');

                // Update label grafik sesuai dropdown
                labelParameter.innerText = paramSelect.value;
            }, 1000);
        });
    </script>
</body>
</html>